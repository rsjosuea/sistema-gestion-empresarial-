<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\CuentasPorPagar;
use App\Models\AbonosCpp;
use App\Models\Egreso;
use App\Models\CuentaBancaria;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\PermissionMiddleware;

class AbonosCppController extends Controller
{
    public function __construct()
    {
        $this->middleware(PermissionMiddleware::class . ':ver-abonos-cpp|crear-abonos-cpp|ver-detalle-abono-cpp')->only('index');
        $this->middleware(PermissionMiddleware::class . ':crear-abonos-cpp')->only(['create', 'store']);
        $this->middleware(PermissionMiddleware::class . ':ver-detalle-abono-cpp')->only('show');
    }

    public function index()
    {
        $cuentas = CuentasPorPagar::with('compra.proveedor.persona', 'compra.egresos', 'abonos')
            ->where('saldo_pendiente', '>', 0)
            ->get();

        $totalAbonos = AbonosCpp::sum('monto');

        \Log::info('Cuentas cargadas', [
            'cuentas' => $cuentas->map(function ($cuenta) {
                return [
                    'id' => $cuenta->id,
                    'compra_id' => $cuenta->compra_id,
                    'monto_abonos' => $cuenta->abonos->sum('monto'),
                ];
            })->toArray(),
        ]);

        return view('abonoscpp.index', compact('cuentas', 'totalAbonos'));
    }

    public function create($compra_id)
    {
        $compra = Compra::with('cuentasPorPagar')->findOrFail($compra_id);
    
        if (!$compra->cuentasPorPagar) {
            return redirect()->route('compras.edit', $compra_id)
                ->with('error', 'Esta compra no tiene una cuenta por pagar asociada.');
        }
    
        $cuenta = $compra->cuentasPorPagar;
        $cuentas = CuentaBancaria::all();
    
        return view('abonoscpp.create', compact('compra', 'cuenta', 'cuentas'));
    }

    public function store(Request $request)
{
    $request->validate([
        'compra_id' => 'required|exists:compras,id',
        'monto' => 'required|numeric|min:0.01',
        'fecha' => 'required|date',
        'metodo_pago' => 'required|in:efectivo,transferencia,yapy,ach,deposito_efectivo,cheque,tarjeta',
        'notas' => 'nullable|string',
        'cuenta_bancaria_id' => 'nullable|exists:cuentas_bancarias,id',
    ]);

    $compra = Compra::with('egresos', 'cuentasPorPagar')->findOrFail($request->compra_id);

    // Crear cuenta por pagar si no existe
    $cuenta = $compra->cuentasPorPagar;
    if (!$cuenta) {
        $cuenta = CuentasPorPagar::create([
            'compra_id' => $compra->id,
            'proveedor_id' => $compra->proveedor_id,
            'monto_total' => $compra->total,
            'saldo_pendiente' => $compra->total,
        ]);
    }

    // Registrar el abono
    $abono = AbonosCpp::create([
        'cuenta_por_pagar_id' => $cuenta->id,
        'monto' => $request->monto,
        'fecha' => $request->fecha,
        'metodo_pago' => $request->metodo_pago,
        'notas' => $request->notas ?? null,
        'cuenta_bancaria_id' => $request->cuenta_bancaria_id ?? null,
    ]);

    // Registrar egreso asociado
    $egreso = Egreso::create([
        'fecha' => $request->fecha,
        'tipo' => 'abono',
        'concepto' => "Abono a cuenta por pagar para compra #{$compra->id}",
        'monto' => $request->monto,
        'compra_id' => $request->compra_id,
    ]);

    // Recalcular saldo pendiente de la cuenta por pagar
    $totalPagos = $compra->egresos()->sum('monto');
    $nuevoSaldo = max($compra->total - $totalPagos, 0);
    $cuenta->update(['saldo_pendiente' => $nuevoSaldo]);

    // --- ACTUALIZAR SALDO DE LA CUENTA BANCARIA ---
    if ($request->cuenta_bancaria_id) {
        $cuentaBancaria = CuentaBancaria::find($request->cuenta_bancaria_id);
        if ($cuentaBancaria) {
            switch ($request->metodo_pago) {
                case 'efectivo':
                case 'deposito_efectivo':
                    $cuentaBancaria->saldo_efectivo -= $request->monto;
                    break;
                case 'ach':
                    $cuentaBancaria->saldo_ach -= $request->monto;
                    break;
                case 'yapy':
                    $cuentaBancaria->saldo_yappy -= $request->monto;
                    break;
                default: // cheque, tarjeta, transferencia
                    $cuentaBancaria->saldo_actual -= $request->monto;
                    break;
            }

            // Evitar saldo negativo por seguridad
            $cuentaBancaria->saldo_efectivo = max($cuentaBancaria->saldo_efectivo, 0);
            $cuentaBancaria->saldo_ach = max($cuentaBancaria->saldo_ach, 0);
            $cuentaBancaria->saldo_yappy = max($cuentaBancaria->saldo_yappy, 0);
            $cuentaBancaria->saldo_actual = max(
                $cuentaBancaria->saldo_efectivo + $cuentaBancaria->saldo_ach + $cuentaBancaria->saldo_yappy,
                0
            );

            $cuentaBancaria->save();
        }
    }

    \Log::info('Abono registrado y saldo actualizado', [
        'compra_id' => $compra->id,
        'total_compra' => $compra->total,
        'total_pagos' => $totalPagos,
        'nuevo_saldo' => $nuevoSaldo,
    ]);

    return redirect()->route('abonoscpp.show', $cuenta->id)->with('success', 'Abono registrado exitosamente');
}


    public function show($id)
    {
        $cuenta = CuentasPorPagar::with('compra.proveedor.persona', 'compra.egresos', 'abonos')->findOrFail($id);
        $abonos = $cuenta->abonos;
        $totalAbonos = $abonos->sum('monto');
        $totalEgresos = $cuenta->compra ? $cuenta->compra->egresos()->sum('monto') : 0;
        $totalPagado = $totalEgresos;
        $pagoInicial = $cuenta->compra && $cuenta->compra->egresos ? $cuenta->compra->egresos()->first() : null;

        \Log::info('Detalles de cuenta por pagar', [
            'cuenta_id' => $cuenta->id,
            'compra_id' => $cuenta->compra_id,
            'total_abonos_registrados' => $totalAbonos,
            'total_pagado_por_egresos' => $totalEgresos,
        ]);

        return view('abonoscpp.show', compact('cuenta', 'abonos', 'totalAbonos', 'totalPagado', 'pagoInicial'));
    }
}
