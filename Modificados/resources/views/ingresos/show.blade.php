@extends('template')

@section('title', 'Detalle de Venta No.'.$venta->id)

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Detalle de Venta No. {{ $venta->id }}</h1>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-info-circle me-1"></i>
                Información de la Venta
            </div>
            <div class="card-body">
                <p><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($venta->fecha_hora)->format('d/m/Y H:i') }}</p>
                <p><strong>Cliente:</strong> {{ $venta->cliente->persona->razon_social ?? 'Sin cliente' }}</p>
                <p><strong>Tienda:</strong> {{ $venta->tienda->nombre }}</p>
                <p><strong>Tipo de Pago:</strong> {{ ucfirst($venta->tipo_pago) }}</p>
                <p><strong>Número de Comprobante:</strong> {{ $venta->numero_comprobante }}</p>
                <p><strong>Comprobante:</strong> {{ $venta->comprobante->nombre ?? 'Sin comprobante' }}</p>
                <p><strong>Total:</strong> {{ number_format($venta->total, 2) }}</p>
                <p><strong>Monto Pagado:</strong> {{ number_format($venta->monto_pagado, 2) }}</p>
                <p><strong>Pendiente por Pagar:</strong> {{ number_format($venta->total - $venta->monto_pagado, 2) }}</p>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-boxes me-1"></i>
                Productos Vendidos
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Precio Venta</th>
                            <th>Impuesto</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($venta->productos as $producto)
                            <tr>
                                <td>{{ $producto->nombre }}</td>
                                <td>{{ $producto->pivot->cantidad }}</td>
                                <td>{{ number_format($producto->pivot->precio_venta, 2) }}</td>
                                <td>{{ number_format($producto->pivot->impuesto, 2) }}</td>
                                <td>{{ number_format(($producto->pivot->cantidad * $producto->pivot->precio_venta) + $producto->pivot->impuesto, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No hay productos asociados a esta venta.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <a href="{{ route('ventas.index') }}" class="btn btn-secondary">Volver</a>
    </div>
@endsection