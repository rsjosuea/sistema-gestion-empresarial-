@extends('template')

@section('title', 'Ingresos por Ventas')

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Ingresos por Ventas</h1>

        <div class="alert alert-success mb-4 text-center">
            <h4><strong>Total de Ingresos:</strong> {{ number_format($totalIngresos, 2) }}</h4>
            <h4><strong>Total Por Cobrar:</strong> {{ isset($totalPorCobrar) ? number_format($totalPorCobrar, 2) : '0.00' }}</h4>
        </div>

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div><i class="fas fa-dollar-sign me-1"></i> Lista de Ingresos</div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>ID Venta</th>
                                <th>Fecha</th>
                                <th>Cliente</th>
                                <th>Tienda</th>
                                <th>Tipo de Pago</th>
                                <th>Total Venta</th>
                                <th>Monto Pagado</th>
                                <th>Por Cobrar</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ventas as $venta)
                                <tr>
                                    <td>{{ $venta->id }}</td>
                                    <td>{{ \Carbon\Carbon::parse($venta->fecha_hora)->format('d/m/Y H:i') }}</td>
                                    <td>{{ $venta->cliente->persona->razon_social ?? 'Sin cliente' }}</td>
                                    <td>{{ $venta->tienda->nombre }}</td>
                                    <td>{{ ucfirst($venta->tipo_pago) }}</td>
                                    <td>{{ number_format($venta->total, 2) }}</td>
                                    <td>{{ number_format($venta->monto_pagado, 2) }}</td>
                                    <td>{{ number_format($venta->total - $venta->monto_pagado, 2) }}</td>
                                    <td>
                                        <a href="{{ route('ingresos.show', $venta->id) }}" class="btn btn-info btn-sm">Ver Detalle</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-center mt-3">
                    {{ $ventas->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
@endsection