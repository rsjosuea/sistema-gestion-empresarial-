<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\CuentasPorPagar;
use App\Models\AbonosCpp;
use App\Models\Egreso;
use Illuminate\Http\Request;

class AbonosCppController extends Controller
{
    public function index()
    {
        $cuentas = CuentasPorPagar::with('compra.proveedor', 'proveedor')->get();
        $totalAbonos = AbonosCpp::sum('monto');
        return view('abonoscpp.index', compact('cuentas', 'totalAbonos'));
    }

    public function create($compra_id)
{
    $compra = Compra::with('cuentasPorPagar')->findOrFail($compra_id);
    
    if ($compra->cuentasPorPagar->isEmpty()) {
        return redirect()->route('compras.edit', $compra_id)
            ->with('error', 'Esta compra no tiene una cuenta por pagar asociada.');
    }

    // Por ahora, asumimos la primera cuenta por pagar como predeterminada
    $cuenta = $compra->cuentasPorPagar->first();
    
    return view('abonoscpp.create', compact('compra', 'cuenta'));
}

public function store(Request $request)
    {
        $request->validate([
            'compra_id' => 'required|exists:compras,id',
            'monto' => 'required|numeric|min:0',
            'fecha' => 'required|date',
            'metodo_pago' => 'required|in:efectivo,transferencia',
            'notas' => 'nullable|string',
        ]);

        $compra = Compra::findOrFail($request->compra_id);
        $cuenta = $compra->cuentasPorPagar()->first();

        // Si no hay cuenta por pagar, crearla con el saldo inicial
        if (!$cuenta) {
            $cuenta = $compra->cuentasPorPagar()->create([
                'proveedor_id' => $compra->proveedor_id,
                'saldo_pendiente' => $compra->total,
            ]);
        }

        // Registrar el abono
        $abono = AbonosCpp::create([
            'cuenta_por_pagar_id' => $cuenta->id,
            'monto' => $request->monto,
            'fecha' => $request->fecha,
            'metodo_pago' => $request->metodo_pago,
            'notas' => $request->notas,
        ]);

        // Actualizar el saldo pendiente
        $totalPagado = $compra->egreso ? $compra->egreso->monto : 0;
        $totalAbonos = $compra->cuentasPorPagar()->with('abonos')->get()->flatMap->abonos->sum('monto');
        $saldoPendiente = $compra->total - ($totalPagado + $totalAbonos);

        $cuenta->update(['saldo_pendiente' => $saldoPendiente]);

        return redirect()->back()->with('success', 'Abono registrado exitosamente');
    }

    public function show($id)
{
    $cuenta = CuentasPorPagar::with('compra.proveedor.persona', 'abonos')->findOrFail($id);
    $abonos = $cuenta->abonos; // Usa la relación cargada
    $totalAbonos = $abonos->sum('monto');
    return view('abonoscpp.show', compact('cuenta', 'abonos', 'totalAbonos'));
}


}