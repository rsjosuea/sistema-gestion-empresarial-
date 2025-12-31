<?php

namespace App\Http\Controllers;

use App\Models\CuentasPorPagar;
use App\Models\Proveedor;
use App\Models\Compra;

use Illuminate\Http\Request;

class CuentasPorPagarController extends Controller
{
    public function index(Request $request)
    {
        $query = CuentasPorPagar::with(['compra.proveedor.persona', 'abonos'])
            ->where('saldo_pendiente', '>', 0); // Solo cuentas con saldo pendiente

        // Filtro por fecha de la compra
        if ($request->filled('fecha_inicio')) {
            $query->whereHas('compra', function ($q) use ($request) {
                $q->whereDate('fecha_hora', '>=', $request->fecha_inicio);
            });
        }
        if ($request->filled('fecha_fin')) {
            $query->whereHas('compra', function ($q) use ($request) {
                $q->whereDate('fecha_hora', '<=', $request->fecha_fin);
            });
        }

        // Filtro por proveedor
        if ($request->filled('proveedor_id')) {
            $query->where('proveedor_id', $request->proveedor_id);
        }

        $cuentas = $query->get();
        $proveedores = Proveedor::all();
        $totalPendiente = $cuentas->sum('saldo_pendiente');

        return view('cuentaspp.index', compact('cuentas', 'proveedores', 'totalPendiente'));
    }

public function create() // agregar el parametro compra_id
{
    $proveedores = Proveedor::all();
    $compra = Compra::with('CuentasPorPagar')->findOrFail($compra_id); //agregar esta linea
    return view('abonoscpp.create', compact('proveedores','compra')); //modificar esta linea.
}

    public function store(Request $request)
    {
        CuentasPorPagar::create($request->all());
        return redirect()->route('abonoscpp.index');
    }

    public function edit(CuentasPorPagar $cuentasPorPagar)
    {
        $proveedores = Proveedor::all();
        return view('abonoscpp.edit', compact('cuentasPorPagar', 'proveedores'));
    }

    public function update(Request $request, CuentasPorPagar $cuentasPorPagar)
    {
        $cuentasPorPagar->update($request->all());
        return redirect()->route('abonoscpp.index');
    }

    public function destroy(CuentasPorPagar $cuentasPorPagar)
    {
        $cuentasPorPagar->delete();
        return redirect()->route('abonoscpp.index');
    }

    public function show($id)
{
    $cuenta = CuentasPorPagar::findOrFail($id);
    return view('cuentas_por_pagar.show', compact('cuenta'));
}

}