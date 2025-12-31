<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Cliente;
use App\Models\Tienda;
use App\Models\Producto;
use App\Models\Comprobante;
use App\Models\Ingreso;
use App\Models\CuentasPorCobrar;
use App\Models\venta_productos;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\Request;

class VentaController extends Controller
{
    public function index()
    {
        $ventas = Venta::with(['cliente.persona', 'tienda'])->paginate(10);
        return view('ventas.index', compact('ventas'));
    }

    public function create()
    {
        $clientes = Cliente::all();
        $tiendas = Tienda::all();
        $productos = Producto::all();
        $comprobantes = Comprobante::all();

        // Obtener precios de productos por tienda
        $stocks = [];
        foreach ($productos as $producto) {
            $stocks[$producto->id] = $producto->stocks->pluck('precio_venta', 'tienda_id')->toArray();
        }

        return view('ventas.create', compact('clientes', 'tiendas', 'productos', 'comprobantes', 'stocks'));
    }

    public function store(Request $request)
{
    $request->validate([
        'fecha_hora' => 'required|date',
        'tipo_pago' => 'required|in:contado,credito',
        'tienda_id' => 'required|exists:tiendas,id',
        'cliente_id' => 'nullable|exists:clientes,id',
        'comprobante_id' => 'nullable|exists:comprobantes,id',
        'numero_comprobante' => 'required|string',
        'productos' => 'required|array',
        'productos.*.producto_id' => 'required|exists:productos,id',
        'productos.*.cantidad' => 'required|numeric|min:1',
        'productos.*.precio_venta' => 'required|numeric|min:0',
        'monto_pagado' => 'required|numeric|min:0',
    ]);

    DB::beginTransaction();

    try {
        $total = 0;
        $impuestoTotal = 0;
        $taxRate = 0.16;

        // Calcular totales antes de crear la venta
        foreach ($request->productos as $item) {
            $subtotal = $item['cantidad'] * $item['precio_venta'];
            $impuesto = $subtotal * $taxRate;
            $total += $subtotal + $impuesto;
            $impuestoTotal += $impuesto;
        }

        // Crear la venta con fecha_hora como Carbon
        $venta = Venta::create([
            'fecha_hora' => Carbon::parse($request->fecha_hora), // Convertir string a Carbon
            'tipo_pago' => $request->tipo_pago,
            'tienda_id' => $request->tienda_id,
            'cliente_id' => $request->cliente_id ?: null,
            'comprobante_id' => $request->comprobante_id ?: null,
            'numero_comprobante' => $request->numero_comprobante,
            'impuesto' => $impuestoTotal,
            'total' => $total,
            'monto_pagado' => $request->monto_pagado,
            'estado' => 1,
            'user_id' => auth()->id(),
        ]);

        // Procesar productos y actualizar stock
        foreach ($request->productos as $item) {
            $productoId = $item['producto_id'];
            $cantidadVendida = $item['cantidad'];
            $tiendaId = $request->tienda_id;

            $subtotal = $cantidadVendida * $item['precio_venta'];
            $impuesto = $subtotal * $taxRate;

            $venta->productos()->attach($productoId, [
                'cantidad' => $cantidadVendida,
                'precio_venta' => $item['precio_venta'],
                'impuesto' => $impuesto,
                'descuento' => $item['descuento'] ?? 0,
            ]);

            $stock = \App\Models\Stock::where('producto_id', $productoId)
                ->where('tienda_id', $tiendaId)
                ->first();

            if ($stock) {
                if ($stock->cantidad >= $cantidadVendida) {
                    $stock->cantidad -= $cantidadVendida;
                    $stock->save();
                } else {
                    DB::rollBack();
                    return back()->withErrors(['productos' => "No hay suficiente stock para el producto ID $productoId en la tienda seleccionada."]);
                }
            } else {
                DB::rollBack();
                return back()->withErrors(['productos' => "No se encontró stock para el producto ID $productoId en la tienda seleccionada."]);
            }
        }

        // Registrar el ingreso con fecha como Carbon
        Ingreso::create([
            'venta_id' => $venta->id,
            'monto' => $request->monto_pagado,
            'fecha' => Carbon::now(), // Usar Carbon explícitamente
            'metodo_pago' => $request->tipo_pago,
            'tipo' => 'tipo_de_ingreso',
        ]);

        // Si el tipo de pago es crédito, registrar en cuentas por cobrar
        if ($request->tipo_pago === 'credito') {
            CuentasPorCobrar::create([
                'venta_id' => $venta->id,
                'cliente_id' => $request->cliente_id,
                'fecha' => Carbon::now(), // Usar Carbon explícitamente
                'saldo_pendiente' => $venta->total - $request->monto_pagado,
            ]);
        }

        DB::commit();
        return redirect()->route('ventas.index')->with('success', 'Venta registrada correctamente');
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->withErrors(['error' => 'Hubo un problema al registrar la venta: ' . $e->getMessage()]);
    }
}

    public function show($id)
    {
        $venta = Venta::with(['cliente.persona', 'tienda', 'comprobante', 'productos'])->findOrFail($id);
        return view('ventas.show', compact('venta'));
    }

    public function edit($id)
    {
        $venta = Venta::findOrFail($id);

        $clientes = Cliente::all();
        $tiendas = Tienda::all();
        $productos = Producto::all();
        $comprobantes = Comprobante::all();

        // Obtener precios por tienda
        $stocks = [];
        foreach ($productos as $producto) {
            $stocks[$producto->id] = $producto->stocks->pluck('precio_venta', 'tienda_id')->toArray();
        }

        return view('ventas.edit', compact('venta', 'clientes', 'tiendas', 'productos', 'comprobantes', 'stocks'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'fecha_hora' => 'required|date',
            'tipo_pago' => 'required|in:contado,credito',
            'tienda_id' => 'required|exists:tiendas,id',
            'cliente_id' => 'nullable|exists:clientes,id',
            'comprobante_id' => 'nullable|exists:comprobantes,id',
            'numero_comprobante' => 'required|string',
            'productos' => 'required|array',
            'productos.*.producto_id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|numeric|min:1',
            'productos.*.precio_venta' => 'required|numeric|min:0',
        ]);

        // Usar transacción para la actualización
        DB::beginTransaction();

        try {
            $venta = Venta::findOrFail($id);

            // Actualizar datos básicos de la venta
            $venta->update([
                'fecha_hora' => $request->fecha_hora,
                'tipo_pago' => $request->tipo_pago,
                'tienda_id' => $request->tienda_id,
                'cliente_id' => $request->cliente_id ?: null,
                'comprobante_id' => $request->comprobante_id ?: null,
                'numero_comprobante' => $request->numero_comprobante,
                'impuesto' => 0, // Recalcularemos
                'total' => 0,    // Recalcularemos
                'monto_pagado' => $request->tipo_pago === 'contado' ? $request->total : $request->monto_pagado,
            ]);

            // Eliminar productos existentes y volver a asociarlos
            $venta->productos()->detach();

            $total = 0;
            $impuestoTotal = 0;
            $taxRate = 0.16;

            foreach ($request->productos as $item) {
                $subtotal = $item['cantidad'] * $item['precio_venta'];
                $impuesto = $subtotal * $taxRate;
                $descuento = $item['descuento'] ?? 0;
                $total += $subtotal + $impuesto - $descuento;
                $impuestoTotal += $impuesto;
            
                // Ahora aseguramos que también se guarde el precio de venta
                $venta->productos()->attach($item['producto_id'], [
                    'cantidad' => $item['cantidad'],
                    'precio_venta' => $item['precio_venta'],
                    'impuesto' => $impuesto,
                    'descuento' => $descuento,
                ]);
            }

            // Actualizar totales
            $venta->update([
                'impuesto' => $impuestoTotal,
                'total' => $total,
                'monto_pagado' => $request->tipo_pago === 'contado' ? $total : $request->monto_pagado,
            ]);

            DB::commit();
            return redirect()->route('ventas.index')->with('success', 'Venta actualizada correctamente');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Hubo un problema al actualizar la venta: ' . $e->getMessage()]);
        }
    }
}
