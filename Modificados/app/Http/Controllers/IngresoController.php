<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\CuentasPorCobrar;
use Illuminate\Http\Request;

class IngresoController extends Controller
{
    public function index()
    {
        $ventas = Venta::with(['cliente.persona', 'tienda'])->paginate(10);
        $totalIngresos = Venta::sum('monto_pagado'); // Suma total de monto_pagado

        $totalPorCobrar = CuentasPorCobrar::sum('saldo_pendiente');

        return view('ingresos.index', compact('ventas', 'totalIngresos', 'totalPorCobrar'));

    }

    public function show($id)
    {
        $venta = Venta::with(['cliente.persona', 'tienda', 'comprobante', 'productos'])->findOrFail($id);
        return view('ingresos.show', compact('venta'));
    }

    public function create()
    {
        $ventas = Venta::with(['cliente.persona'])->where('tipo_pago', 'credito')->get();
        return view('ingresos.create', compact('ventas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'venta_id' => 'required|exists:ventas,id',
            'fecha_pago' => 'required|date',
            'monto_pago' => 'required|numeric|min:0',
        ]);

        $venta = Venta::findOrFail($request->venta_id);
        $nuevoMontoPagado = $venta->monto_pagado + $request->monto_pago;

        if ($nuevoMontoPagado > $venta->total) {
            return back()->withErrors(['monto_pago' => 'El monto pagado no puede exceder el total de la venta']);
        }

        $venta->update(['monto_pagado' => $nuevoMontoPagado]);

        return redirect()->route('ingresos.index')->with('success', 'Pago registrado correctamente');
    }
}