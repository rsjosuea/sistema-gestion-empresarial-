<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Cliente;
use App\Models\Tienda;
use App\Models\Producto;
use App\Models\Comprobante;
use App\Models\Ingreso;
use App\Models\CuentasPorCobrar;
use App\Models\AbonosCxc;
use App\Models\DetalleVenta;
use App\Models\DetalleVentaTienda;
use App\Models\Stock;
use App\Models\StockMovimiento;
use App\Models\CuentaBancaria;
use App\Models\MovimientoBancario;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Services\TaxService;
use Spatie\Permission\Middleware\PermissionMiddleware;
use App\Models\Egreso;


class VentaController extends Controller
{
    public function __construct()
    {
        $this->middleware(PermissionMiddleware::class . ':ver-ventas')->only('index');
        $this->middleware(PermissionMiddleware::class . ':crear-venta')->only(['create', 'store']);
        $this->middleware(PermissionMiddleware::class . ':editar-venta')->only(['edit', 'update']);
        $this->middleware(PermissionMiddleware::class . ':eliminar-venta')->only('destroy');
        $this->middleware(PermissionMiddleware::class . ':ver-venta')->only('show');
        $this->middleware(PermissionMiddleware::class . ':generar-pdf-venta')->only('pdf');
    }

    public function index(Request $request)
    {
        $query = Venta::query();

        if ($request->filled('fecha_inicio')) {
            $query->whereDate('fecha_hora', '>=', $request->fecha_inicio);
        }
        if ($request->filled('fecha_fin')) {
            $query->whereDate('fecha_hora', '<=', $request->fecha_fin);
        }
        if ($request->filled('cliente_id')) {
            $query->where('cliente_id', $request->cliente_id);
        }

        $ventas = $query->with(['cliente.persona', 'tienda'])->paginate(10);
        $totalVentas = $query->sum('total');
        $clientes = Cliente::all();

        return view('ventas.index', compact('ventas', 'totalVentas', 'clientes'));
    }

    public function create()
    {
        $clientes = Cliente::all();
        $tiendas = Tienda::all();
        $comprobantes = Comprobante::all();

        $productos = Producto::whereHas('stocks', function($query) {
            $query->where('cantidad', '>', 0);
        })->with('stocks')->get();

        $stocks = [];
        foreach ($productos as $producto) {
            $stocks[$producto->id] = [];
            foreach ($tiendas as $tienda) {
                $stock = $producto->stocks->where('tienda_id', $tienda->id)->first();
                if ($stock && $stock->cantidad > 0) {
                    $stocks[$producto->id][$tienda->id] = [
                        'precio_venta' => floatval($stock->precio_venta),
                        'cantidad' => intval($stock->cantidad),
                    ];
                }
            }
        }

        Log::info('Stocks generados en create:', ['stocks' => $stocks]);

        $taxRate = TaxService::getTaxRate();

        return view('ventas.create', compact('clientes', 'tiendas', 'productos', 'comprobantes', 'stocks', 'taxRate'));
    }

    public function store(Request $request)
{
    DB::beginTransaction();
    try {
        // Crear la venta
        $venta = Venta::create([
            'cliente_id' => $request->cliente_id,
            'fecha_hora' => now(),
            'tipo_pago' => $request->tipo_pago,
            'total' => $request->total,
            'impuesto' => $request->impuesto ?? 0,
            'estado' => 1,
            'tienda_id' => $request->tienda_id,
            'numero_comprobante' => $this->generarNumeroComprobante(),
        ]);

        // Guardar detalles de productos y movimientos de stock
        foreach ($request->productos as $item) {
            $cantidadTotal = array_sum(array_map('floatval', $item['cantidades']));
            $detalle = DetalleVenta::create([
                'venta_id' => $venta->id,
                'producto_id' => $item['producto_id'],
                'cantidad' => $cantidadTotal,
                'precio_venta' => floatval($item['precio_venta']),
                'impuesto' => TaxService::calculateProductTax(floatval($item['precio_venta']), $cantidadTotal)['tax'],
                'descuento' => floatval($item['descuento'] ?? 0),
            ]);

            foreach ($item['cantidades'] as $tiendaId => $cantidad) {
                $cantidad = floatval($cantidad);
                if ($cantidad <= 0) continue;

                $stock = Stock::where('producto_id', $item['producto_id'])
                    ->where('tienda_id', $tiendaId)
                    ->first();

                if (!$stock || $stock->cantidad < $cantidad) {
                    throw new \Exception("No hay suficiente stock para el producto ID {$item['producto_id']} en la tienda ID {$tiendaId}");
                }

                $stock->decrement('cantidad', $cantidad);

                DetalleVentaTienda::create([
                    'detalle_venta_id' => $detalle->id,
                    'tienda_id' => $tiendaId,
                    'cantidad' => $cantidad,
                ]);

                StockMovimiento::create([
                    'producto_id' => $item['producto_id'],
                    'tienda_id' => $tiendaId,
                    'tipo' => 'salida',
                    'cantidad' => $cantidad,
                    'detalle' => 'Venta #' . $venta->id,
                ]);
            }
        }

        $montoPagado = floatval($request->monto_pagado ?? 0);
        $cuenta = CuentaBancaria::where('metodo_pago', $request->metodo_pago)->first();

        // VENTA CONTADO
        if ($request->tipo_pago === 'contado' && $montoPagado > 0) {
            // Registrar ingreso
            $ingreso = Ingreso::create([
                'fecha' => now(),
                'monto' => $montoPagado,
                'concepto' => 'Venta #' . $venta->id,
                'venta_id' => $venta->id,
                'tipo' => 'venta',
            ]);

            // Registrar egreso asociado
            Egreso::create([
                'fecha' => now(),
                'monto' => $montoPagado,
                'concepto' => 'Egreso por Venta #' . $venta->id,
                'venta_id' => $venta->id,
                'tipo' => 'venta',
            ]);

            // Registrar movimiento bancario
            if ($cuenta) {
                MovimientoBancario::create([
                    'cuenta_bancaria_id' => $cuenta->id,
                    'fecha' => now(),
                    'tipo' => 'ingreso',
                    'monto' => $montoPagado,
                    'detalle' => 'Venta #' . $venta->id,
                    'ingreso_id' => $ingreso->id,
                ]);

                $campoSaldo = match (strtolower($request->metodo_pago)) {
                    'efectivo' => 'saldo_efectivo',
                    'ach' => 'saldo_ach',
                    'yappy' => 'saldo_yappy',
                    default => 'saldo_actual',
                };
                $cuenta->increment($campoSaldo, $montoPagado);
                $cuenta->increment('saldo_actual', $montoPagado);
            }
        }

        // VENTA CRÉDITO
        elseif ($request->tipo_pago === 'credito') {
            // Crear cuenta por cobrar
            $cxc = CuentasPorCobrar::create([
                'venta_id' => $venta->id,
                'monto' => $venta->total,
                'saldo_pendiente' => $venta->total,
            ]);

            // Registrar abono inicial si lo hay
            if ($montoPagado > 0) {
                $abono = AbonosCxc::create([
                    'cuenta_por_cobrar_id' => $cxc->id,
                    'monto' => $montoPagado,
                    'fecha' => now(),
                ]);

                $cxc->decrement('saldo_pendiente', $montoPagado);

                $ingreso = Ingreso::create([
                    'fecha' => now(),
                    'monto' => $montoPagado,
                    'concepto' => 'Abono inicial Venta #' . $venta->id,
                    'venta_id' => $venta->id,
                    'tipo' => 'abono',
                ]);

                if ($cuenta) {
                    MovimientoBancario::create([
                        'cuenta_bancaria_id' => $cuenta->id,
                        'fecha' => now(),
                        'tipo' => 'ingreso',
                        'monto' => $montoPagado,
                        'detalle' => 'Abono inicial Venta #' . $venta->id,
                        'ingreso_id' => $ingreso->id,
                    ]);

                    $campoSaldo = match (strtolower($request->metodo_pago)) {
                        'efectivo' => 'saldo_efectivo',
                        'ach' => 'saldo_ach',
                        'yappy' => 'saldo_yappy',
                        default => 'saldo_actual',
                    };
                    $cuenta->increment($campoSaldo, $montoPagado);
                    $cuenta->increment('saldo_actual', $montoPagado);
                }
            }
        }

        DB::commit();
        return redirect()->route('ventas.index')->with('success', 'Venta registrada correctamente');

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error al guardar venta: ' . $e->getMessage());
        return back()->with('error', 'Hubo un problema al registrar la venta: ' . $e->getMessage());
    }
}




    public function show($id)
    {
        $venta = Venta::with(['cliente.persona', 'tienda', 'comprobante', 'productos', 'ingresos'])->findOrFail($id);
        return view('ventas.show', compact('venta'));
    }

    public function edit($id)
    {
        $venta = Venta::with('detalles.tiendas')->findOrFail($id);
        $clientes = Cliente::all();
        $tiendas = Tienda::all();
        $productos = Producto::with('stocks')->get();
        $comprobantes = Comprobante::all();

        $stocks = [];
        foreach ($productos as $producto) {
            $stocks[$producto->id] = [];
            foreach ($tiendas as $tienda) {
                $stock = $producto->stocks->where('tienda_id', $tienda->id)->first();
                if ($stock && $stock->cantidad > 0) {
                    $stocks[$producto->id][$tienda->id] = [
                        'precio_venta' => floatval($stock->precio_venta),
                        'cantidad' => intval($stock->cantidad),
                    ];
                }
            }
        }

        $taxRate = TaxService::getTaxRate();

        return view('ventas.edit', compact('venta', 'clientes', 'tiendas', 'productos', 'comprobantes', 'stocks', 'taxRate'));
    }

    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $venta = Venta::findOrFail($id);

            // Restaurar stock de venta anterior
            foreach ($venta->detalles as $detalle) {
                foreach ($detalle->tiendas as $tienda) {
                    $stock = Stock::where('producto_id', $detalle->producto_id)
                        ->where('tienda_id', $tienda->tienda_id)
                        ->first();
                    if ($stock) {
                        $stock->increment('cantidad', $tienda->cantidad);
                    }
                }
            }

            $venta->detalles()->delete();

            $total = 0;
            $impuestoTotal = 0;

            foreach ($request->productos as $item) {
                $productoId = $item['producto_id'];
                $precioVenta = floatval($item['precio_venta']);
                $cantidades = $item['cantidades'] ?? [];
                $descuento = floatval($item['descuento'] ?? 0);
                $cantidadTotal = array_sum(array_map('floatval', $cantidades));

                if ($cantidadTotal <= 0) {
                    DB::rollBack();
                    return back()->withErrors(["productos.$productoId.cantidades" => "La cantidad total debe ser mayor a 0."]);
                }

                $taxData = TaxService::calculateProductTax($precioVenta, $cantidadTotal);
                $subtotal = $taxData['subtotal'];
                $impuesto = $taxData['tax'];
                $total += $taxData['total'] - $descuento;
                $impuestoTotal += $impuesto;

                $detalle = DetalleVenta::create([
                    'venta_id' => $venta->id,
                    'producto_id' => $productoId,
                    'cantidad' => $cantidadTotal,
                    'precio_venta' => $precioVenta,
                    'impuesto' => $impuesto,
                    'descuento' => $descuento,
                ]);

                foreach ($cantidades as $tiendaId => $cantidad) {
                    $cantidad = floatval($cantidad);
                    if ($cantidad <= 0) continue;

                    $stock = Stock::where('producto_id', $productoId)
                        ->where('tienda_id', $tiendaId)
                        ->first();

                    if (!$stock || $stock->cantidad < $cantidad) {
                        DB::rollBack();
                        return back()->withErrors(["productos.$productoId.cantidades.$tiendaId" => "No hay suficiente stock para el producto ID $productoId en la tienda ID $tiendaId."]);
                    }

                    $stock->decrement('cantidad', $cantidad);

                    DetalleVentaTienda::create([
                        'detalle_venta_id' => $detalle->id,
                        'tienda_id' => $tiendaId,
                        'cantidad' => $cantidad,
                    ]);

                    StockMovimiento::create([
                        'producto_id' => $productoId,
                        'tienda_id' => $tiendaId,
                        'tipo' => 'salida',
                        'cantidad' => $cantidad,
                        'detalle' => 'Venta #' . $venta->id,
                    ]);
                }
            }

            $venta->update([
                'impuesto' => $impuestoTotal,
                'total' => $total,
                'monto_pagado' => $request->tipo_pago === 'contado' ? $total : $request->monto_pagado,
            ]);

            $saldoPendiente = round($total - $request->monto_pagado, 2);
            $cuenta = CuentasPorCobrar::where('venta_id', $venta->id)->first();

            if ($saldoPendiente > 0.01) {
                if (!$request->cliente_id) {
                    DB::rollBack();
                    return back()->withErrors(['cliente_id' => 'El cliente es obligatorio cuando hay un saldo pendiente (venta a crédito).']);
                }

                if ($cuenta) {
                    $cuenta->update([
                        'cliente_id' => $request->cliente_id,
                        'saldo_pendiente' => $saldoPendiente,
                    ]);
                } else {
                    CuentasPorCobrar::create([
                        'venta_id' => $venta->id,
                        'cliente_id' => $request->cliente_id,
                        'fecha' => now(),
                        'saldo_pendiente' => $saldoPendiente,
                    ]);
                }
            } elseif ($cuenta) {
                $cuenta->delete();
            }

            DB::commit();
            return redirect()->route('ventas.index')->with('success', 'Venta actualizada correctamente');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al actualizar venta: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Hubo un problema al actualizar la venta: ' . $e->getMessage()]);
        }
    }

    private function generarNumeroComprobante()
    {
        $ultimo = \App\Models\Venta::orderBy('id', 'desc')->first();

        if (!$ultimo || !$ultimo->numero_comprobante) {
            return '0001';
        }

        $ultimoNumero = (int) $ultimo->numero_comprobante;
        $nuevoNumero = $ultimoNumero + 1;

        return str_pad($nuevoNumero, 4, '0', STR_PAD_LEFT);
    }

    public function pdf($id)
    {
        $venta = Venta::with(['cliente.persona', 'tienda', 'comprobante', 'productos', 'ingresos'])->findOrFail($id);
        $pdf = Pdf::loadView('ventas.pdf', compact('venta'));
        return $pdf->download('venta_' . $venta->id . '.pdf');
    }
}
