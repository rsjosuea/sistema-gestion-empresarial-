<?php

namespace App\Http\Controllers;

use App\Models\CuentasPorPagar;
use App\Models\Proveedor;
use Illuminate\Http\Request;

class CuentasPorPagarController extends Controller
{
    public function index()
    {
        $cuentasPorPagar = CuentasPorPagar::all();
        return view('cuentas_por_pagar.index', compact('cuentasPorPagar'));
    }

    public function create()
    {
        $proveedores = Proveedor::all();
        return view('cuentas_por_pagar.create', compact('proveedores'));
    }

    public function store(Request $request)
    {
        CuentasPorPagar::create($request->all());
        return redirect()->route('cuentas_por_pagar.index');
    }

    public function edit(CuentasPorPagar $cuentaPorPagar)
    {
        $proveedores = Proveedor::all();
        return view('cuentas_por_pagar.edit', compact('cuentaPorPagar', 'proveedores'));
    }

    public function update(Request $request, CuentasPorPagar $cuentaPorPagar)
    {
        $cuentaPorPagar->update($request->all());
        return redirect()->route('cuentas_por_pagar.index');
    }

    public function destroy(CuentasPorPagar $cuentaPorPagar)
    {
        $cuentaPorPagar->delete();
        return redirect()->route('cuentas_por_pagar.index');
    }
}