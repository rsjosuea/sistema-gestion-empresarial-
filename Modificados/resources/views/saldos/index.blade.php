@extends('template') <!-- Ajusta según tu layout -->

@section('content')
    <div class="container mt-4">
        <h1>Dashboard Financiero</h1>
        <div class="row">
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">Ingresos Totales</div>
                    <div class="card-body">
                        <h3>${{ number_format($totalIngresos, 2) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-danger text-white">Egresos Totales</div>
                    <div class="card-body">
                        <h3>${{ number_format($totalEgresos, 2) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">Saldo Total</div>
                    <div class="card-body">
                        <h3>${{ number_format($saldoTotal, 2) }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-warning text-dark">Total por Cobrar</div>
                    <div class="card-body">
                        <h3>${{ number_format($totalPorCobrar, 2) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">Total por Pagar</div>
                    <div class="card-body">
                        <h3>${{ number_format($totalPorPagar, 2) }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection