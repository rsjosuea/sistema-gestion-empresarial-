<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AbonosCpc;
use App\Models\CuentasPorCobrar;
use App\Models\Venta;
use App\Models\Egreso; // Añadido
use DB;
use Illuminate\Routing\Controller;
use Spatie\Permission\Middleware\PermissionMiddleware;

class AbonosCpcController extends Controller
{
    public function __construct()
    {
        $this->middleware(PermissionMiddleware::class . ':ver-abonos|crear-abonos|ver-detalle-abono')->only('index');
        $this->middleware(PermissionMiddleware::class . ':crear-abonos')->only(['create', 'store']);
        $this->middleware(PermissionMiddleware::class . ':ver-detalle-abono')->only('show');
    }
    

    public function index()
    {
        $abonos = AbonosCpc::all();
        return view('abonoscpc.index', compact('abonos'));
    }

    public function create($venta_id)
    {
        $venta = Venta::findOrFail($venta_id);
        $cuentaPorCobrar = CuentasPorCobrar::where('venta_id', $venta_id)->firstOrFail();
        return view('abonoscpc.create', compact('venta', 'cuentaPorCobrar'));
    }

    public function store(Request $request)
{
    $request->validate([
        'venta_id' => 'required|exists:ventas,id',
        'cuenta_por_cobrar_id' => 'required|exists:cuentas_por_cobrar,id',
        'monto' => 'required|numeric|min:0.01',
        'fecha' => 'required|date',
        'metodo_pago' => 'required|in:efectivo,tarjeta,transferencia',
        'notas' => 'nullable|string|max:255',
    ]);

    DB::beginTransaction();
    try {
        $cuentaPorCobrar = CuentasPorCobrar::findOrFail($request->cuenta_por_cobrar_id);
        $monto = $request->monto;

        if ($monto > $cuentaPorCobrar->saldo_pendiente) {
            return back()->withErrors(['monto' => 'El monto del abono no puede exceder el saldo pendiente.']);
        }

        // Crear el abono
        $abono = AbonosCpc::create([
            'cuenta_por_cobrar_id' => $cuentaPorCobrar->id,
            'monto' => $monto,
            'fecha' => $request->fecha,
            'metodo_pago' => $request->metodo_pago,
            'notas' => $request->notas,
        ]);

        // Verificar que $abono se creó correctamente
        if (!$abono || !$abono->id) {
            throw new \Exception('No se pudo crear el abono.');
        }

        // Actualizar el saldo pendiente
        $cuentaPorCobrar->saldo_pendiente -= $monto;
        $cuentaPorCobrar->save();

        // Actualizar monto_pagado en la venta
        $venta = $cuentaPorCobrar->venta;
        $venta->monto_pagado += $monto;
        $venta->save();

        DB::commit();
        return redirect()->route('abonoscpc.show', $abono->id)->with('success', 'Abono registrado correctamente.');
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->withErrors(['error' => 'Error al registrar el abono: ' . $e->getMessage()]);
    }
}

    public function show($id)
{
    $abono = AbonosCpc::with('cuentaPorCobrar.venta.detalles.producto')->findOrFail($id);
    return view('abonoscpc.show', compact('abono'));
}
}