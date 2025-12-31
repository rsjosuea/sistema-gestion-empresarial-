<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\Proveedor;
use App\Models\Producto;
use App\Models\Tienda;
use App\Models\Comprobante;
use App\Models\Stock;
use App\Models\StockMovimiento;
use App\Models\Egreso;
use App\Models\CuentasPorPagar;
use App\Models\AbonosCpp;
use App\Models\DetalleCompra;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class CompraController extends Controller
{
    public function index(Request $request)
{
    $query = Compra::query();

    if ($request->filled('fecha_inicio')) {
        $query->whereDate('fecha_hora', '>=', $request->fecha_inicio);
    }

    if ($request->filled('fecha_fin')) {
        $query->whereDate('fecha_hora', '<=', $request->fecha_fin);
    }

    if ($request->filled('proveedor_id')) {
        $query->where('proveedor_id', $request->proveedor_id);
    }

    if ($request->filled('producto_id')) {
        $query->join('detalle_compras', 'compras.id', '=', 'detalle_compras.compra_id')
              ->where('detalle_compras.producto_id', $request->producto_id);
    }

    $compras = $query->with(['proveedor.persona', 'detalles.producto'])->get();
    $proveedores = Proveedor::all();
    $productos = Producto::all();

    // Calcular el total de las compras
    $totalCompras = $compras->sum('total');

    return view('compras.index', compact('compras', 'proveedores', 'productos', 'totalCompras'));
}

    public function create()
    {
        $proveedores = Proveedor::with('persona')->get();
        $comprobantes = Comprobante::all();
        $tiendas = Tienda::all();
        $productos = Producto::all();

        return view('compras.create', compact('proveedores', 'comprobantes', 'tiendas', 'productos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'proveedor_id' => 'required|exists:proveedores,id',
            'fecha_hora' => 'required|date',
            'numero_comprobante' => 'required|string|max:255',
            'tipo_pago' => 'required|in:efectivo,credito',
            'tienda_id' => 'required|exists:tiendas,id',
            'impuesto' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'monto_pagado' => 'nullable|numeric|min:0|max:'.$request->total,
            'productos' => 'required|array',
            'productos.*.producto_id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|numeric|min:1',
            'productos.*.precio' => 'required|numeric|min:0',
        ]);

        $compra = Compra::create([
            'proveedor_id' => $request->proveedor_id,
            'fecha_hora' => $request->fecha_hora,
            'numero_comprobante' => $request->numero_comprobante,
            'tipo_pago' => $request->tipo_pago,
            'comprobante_id' => $request->comprobante_id,
            'tienda_id' => $request->tienda_id,
            'impuesto' => $request->impuesto,
            'total' => $request->total,
        ]);

        foreach ($request->productos as $productoData) {
            $productoId = $productoData['producto_id'];
            $cantidad = $productoData['cantidad'];
            $precio = $productoData['precio'];
            $tiendaId = $request->tienda_id;

            DetalleCompra::create([
                'compra_id' => $compra->id,
                'producto_id' => $productoId,
                'cantidad' => $cantidad,
                'precio' => $precio,
            ]);

            $stockExistente = Stock::where('producto_id', $productoId)
                ->where('tienda_id', $tiendaId)
                ->first();

            if ($stockExistente) {
                $stockExistente->cantidad += $cantidad;
                $stockExistente->precio_venta = $precio * 1.9; // Costo + 90%
                $stockExistente->save();
            } else {
                Stock::create([
                    'producto_id' => $productoId,
                    'tienda_id' => $tiendaId,
                    'cantidad' => $cantidad,
                    'precio_venta' => $precio * 1.9, // Costo + 90%
                ]);
            }

            StockMovimiento::create([
                'producto_id' => $productoId,
                'tienda_id' => $tiendaId,
                'cantidad' => $cantidad,
                'tipo' => 'entrada',
                'descripcion' => 'Compra #' . $compra->id,
                'fecha_movimiento' => now(),
            ]);
        }

        $montoPagado = $request->monto_pagado ?? 0;
        $totalCompra = $request->total;
        $saldoPendiente = $totalCompra - $montoPagado;

        $cuenta = $compra->cuentasPorPagar()->create([
            'compra_id' => $compra->id,
            'proveedor_id' => $request->proveedor_id,
            'saldo_pendiente' => $saldoPendiente,
        ]);

        if ($montoPagado > 0) {
            $egreso = Egreso::create([
                'fecha' => $request->fecha_hora,
                'tipo' => 'pago_compra',
                'concepto' => 'Pago en efectivo por Compra #' . $compra->id,
                'monto' => $montoPagado,
                'compra_id' => $compra->id,
            ]);
            $compra->update(['egreso_id' => $egreso->id]);

            AbonosCpp::create([
                'cuenta_por_pagar_id' => $cuenta->id,
                'monto' => $montoPagado,
                'fecha' => $request->fecha_hora,
                'metodo_pago' => 'efectivo',
                'notas' => 'Pago inicial al crear compra'
            ]);
        }

        return redirect()->route('compras.index')->with('success', 'Compra registrada exitosamente');
    }

    public function edit(Compra $compra)
    {
        $proveedores = Proveedor::with('persona')->get();
        $comprobantes = Comprobante::all();
        $tiendas = Tienda::all();
        $productos = Producto::all();
        
        $compra->load('proveedor.persona', 'tienda', 'egreso', 'cuentasPorPagar', 'detalles.producto');

        return view('compras.edit', compact('compra', 'proveedores', 'comprobantes', 'tiendas', 'productos'));
    }

    public function update(Request $request, Compra $compra)
{
    $request->validate([
        'proveedor_id' => 'required|exists:proveedores,id',
        'fecha_hora' => 'required|date',
        'numero_comprobante' => 'required|string|max:255',
        'tipo_pago' => 'required|in:efectivo,credito',
        'tienda_id' => 'required|exists:tiendas,id',
        'impuesto' => 'required|numeric|min:0',
        'total' => 'required|numeric|min:0',
        'monto_pagado' => 'nullable|numeric|min:0',
        'productos' => 'required|array',
        'productos.*.producto_id' => 'required|exists:productos,id',
        'productos.*.cantidad' => 'required|numeric|min:1',
        'productos.*.precio' => 'required|numeric|min:0',
    ]);

    \Log::info('Datos enviados para actualización de compra #' . $compra->id, $request->all());

    $compra->update([
        'proveedor_id' => $request->proveedor_id,
        'fecha_hora' => $request->fecha_hora,
        'numero_comprobante' => $request->numero_comprobante,
        'tipo_pago' => $request->tipo_pago,
        'comprobante_id' => $request->comprobante_id ?? null,
        'tienda_id' => $request->tienda_id,
        'impuesto' => $request->impuesto,
        'total' => $request->total,
    ]);

    $nuevosProductos = collect($request->productos);
    $detallesActuales = $compra->detalles()->get();

    $detallesActuales->each(function ($detalle) use ($nuevosProductos) {
        if (!$nuevosProductos->contains('producto_id', $detalle->producto_id)) {
            \Log::info('Revirtiendo stock para detalle #' . $detalle->id, ['producto_id' => $detalle->producto_id]);
            $this->revertirStock($detalle);
            $detalle->delete();
        }
    });

    foreach ($nuevosProductos as $productoData) {
        $productoId = $productoData['producto_id'];
        $cantidad = (float) $productoData['cantidad'];
        $precio = (float) $productoData['precio'];

        $detalleExistente = $detallesActuales->firstWhere('producto_id', $productoId);

        if ($detalleExistente) {
            $diferenciaCantidad = $cantidad - $detalleExistente->cantidad;
            if ($diferenciaCantidad != 0) {
                \Log::info('Actualizando stock para producto #' . $productoId, [
                    'diferencia' => $diferenciaCantidad,
                    'precio' => $precio,
                ]);
                $this->actualizarStock($compra, $productoId, $diferenciaCantidad, $precio);
            }
            $detalleExistente->update([
                'cantidad' => $cantidad,
                'precio' => $precio,
            ]);
        } else {
            \Log::info('Creando nuevo detalle y stock para producto #' . $productoId, [
                'cantidad' => $cantidad,
                'precio' => $precio,
            ]);
            DetalleCompra::create([
                'compra_id' => $compra->id,
                'producto_id' => $productoId,
                'cantidad' => $cantidad,
                'precio' => $precio,
            ]);
            $this->actualizarStock($compra, $productoId, $cantidad, $precio);
        }
    }

    $montoPagado = $request->monto_pagado ?? 0;
    $totalCompra = $request->total;

    $montoEgreso = $compra->egreso ? $compra->egreso->monto : 0;
    $montoAbonos = $compra->cuentasPorPagar()->with('abonos')->get()->flatMap->abonos->sum('monto');
    $montoPagadoTotal = $montoEgreso + $montoAbonos + $montoPagado;
    $saldoPendiente = $totalCompra - $montoPagadoTotal;

    if ($montoPagado > 0) {
        if ($compra->egreso) {
            $montoAnterior = $compra->egreso->monto;
            $compra->egreso->update([
                'fecha' => $request->fecha_hora,
                'monto' => $montoPagado,
            ]);
            // No crear abono en abonoscpp si ya está en egresos
        } else {
            $egreso = Egreso::create([
                'fecha' => $request->fecha_hora,
                'tipo' => 'pago_compra',
                'concepto' => 'Pago en efectivo por Compra #' . $compra->id,
                'monto' => $montoPagado,
                'compra_id' => $compra->id,
            ]);
            $compra->update(['egreso_id' => $egreso->id]);
            // No crear abono en abonoscpp aquí
        }
    } elseif ($compra->egreso) {
        $compra->egreso->delete();
        $compra->update(['egreso_id' => null]);
    }

    if ($saldoPendiente > 0) {
        $cuentaExistente = $compra->cuentasPorPagar()->first();
        if ($cuentaExistente) {
            $cuentaExistente->update(['saldo_pendiente' => $saldoPendiente]);
        } else {
            $compra->cuentasPorPagar()->create([
                'proveedor_id' => $request->proveedor_id,
                'saldo_pendiente' => $saldoPendiente,
            ]);
        }
    } else {
        if ($compra->cuentasPorPagar()->exists()) {
            $compra->cuentasPorPagar()->delete();
        }
    }

    return redirect()->route('compras.index')->with('success', 'Compra actualizada exitosamente');
}

    private function actualizarStock(Compra $compra, $productoId, $cantidad, $precio = null)
    {
        $stock = Stock::where('producto_id', $productoId)
            ->where('tienda_id', $compra->tienda_id)
            ->first();

        if ($stock) {
            $stock->cantidad += $cantidad;
            if ($precio !== null) {
                $stock->precio_venta = $precio * 1.9; // Actualizar precio_venta si hay nuevo precio
            }
            $stock->save();
        } else {
            Stock::create([
                'producto_id' => $productoId,
                'tienda_id' => $compra->tienda_id,
                'cantidad' => $cantidad,
                'precio_venta' => $precio * 1.9, // Costo + 30%
            ]);
        }

        StockMovimiento::create([
            'producto_id' => $productoId,
            'tienda_id' => $compra->tienda_id,
            'cantidad' => abs($cantidad),
            'tipo' => $cantidad > 0 ? 'entrada' : 'salida',
            'descripcion' => 'Ajuste por edición de Compra #' . $compra->id,
            'fecha_movimiento' => now(),
        ]);
    }

    private function revertirStock(DetalleCompra $detalle)
    {
        $stock = Stock::where('producto_id', $detalle->producto_id)
            ->where('tienda_id', $detalle->compra->tienda_id)
            ->first();

        if ($stock) {
            $stock->cantidad -= $detalle->cantidad;
            // No actualizamos precio_venta aquí; se mantiene el último valor
            $stock->save();

            StockMovimiento::create([
                'producto_id' => $detalle->producto_id,
                'tienda_id' => $detalle->compra->tienda_id,
                'cantidad' => $detalle->cantidad,
                'tipo' => 'salida',
                'descripcion' => 'Eliminación de producto por edición de Compra #' . $detalle->compra_id,
                'fecha_movimiento' => now(),
            ]);
        }
    }

    public function show(Compra $compra)
{
    $compra->load('proveedor.persona', 'tienda', 'egreso', 'cuentasPorPagar.abonos', 'detalles.producto');

    // Calcular monto pagado
    $montoEgreso = $compra->egreso ? $compra->egreso->monto : 0;
    $montoAbonos = $compra->cuentasPorPagar->flatMap->abonos->sum('monto');
    $montoPagado = $montoAbonos; // Sumar egreso y abonos adicionales
    $saldoPendienteTotal = $compra->total - $montoPagado;

    \Log::info('Cálculo de monto pagado para compra #' . $compra->id, [
        'montoEgreso' => $montoEgreso,
        'montoAbonos' => $montoAbonos,
        'montoPagado' => $montoPagado,
        'saldoPendienteTotal' => $saldoPendienteTotal,
    ]);

    return view('compras.show', compact('compra', 'montoPagado', 'saldoPendienteTotal'));
}

public function pdf(Compra $compra)
{
    $compra->load('proveedor.persona', 'tienda', 'egreso', 'cuentasPorPagar.abonos', 'detalles.producto');

    $montoEgreso = $compra->egreso ? $compra->egreso->monto : 0;
    $montoAbonos = $compra->cuentasPorPagar->flatMap->abonos->sum('monto');
    $montoPagado = $montoAbonos; // Tu lógica actual
    $saldoPendienteTotal = $compra->total - $montoPagado;

    $pdf = PDF::loadView('compras.pdf', compact('compra', 'montoPagado', 'saldoPendienteTotal'));
    return $pdf->download('compra_' . $compra->id . '.pdf');
}
}