<?php

namespace App\Http\Controllers;

use App\Models\CuentasPorCobrar;
use App\Models\Cliente;
use Illuminate\Http\Request;

class CuentasPorCobrarController extends Controller
{
    public function index()
    {
        $cuentasPorCobrar = CuentasPorCobrar::all();
        return view('cuentas_por_cobrar.index', compact('cuentasPorCobrar'));
    }

    public function create()
    {
        $clientes = Cliente::all();
        return view('cuentas_por_cobrar.create', compact('clientes'));
    }

    public function store(Request $request)
    {
        CuentasPorCobrar::create($request->all());
        return redirect()->route('cuentas_por_cobrar.index');
    }

    public function edit(CuentasPorCobrar $cuentaPorCobrar)
    {
        $clientes = Cliente::all();
        return view('cuentas_por_cobrar.edit', compact('cuentaPorCobrar', 'clientes'));
    }

    public function update(Request $request, CuentasPorCobrar $cuentaPorCobrar)
    {
        $cuentaPorCobrar->update($request->all());
        return redirect()->route('cuentas_por_cobrar.index');
    }

    public function destroy(CuentasPorCobrar $cuentaPorCobrar)
    {
        $cuentaPorCobrar->delete();
        return redirect()->route('cuentas_por_cobrar.index');
    }
}