<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Egreso;
use App\Models\CuentasPorCobrar;
use App\Models\CuentasPorPagar;

class SaldoController extends Controller
{
    public function index()
    {
        $totalIngresos = Venta::sum('monto_pagado');
        $totalEgresos = Egreso::sum('monto');
        $saldoTotal = $totalIngresos - $totalEgresos;
        $totalPorCobrar = CuentasPorCobrar::sum('saldo_pendiente');
        $totalPorPagar = CuentasPorPagar::sum('saldo_pendiente');

        return view('saldos.index', compact('totalIngresos', 'totalEgresos', 'saldoTotal', 'totalPorCobrar', 'totalPorPagar'));
    }
}