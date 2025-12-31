@extends('template')

@section('title', 'Venta #'.$venta->id)

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Venta #{{ $venta->id }}</h1>

        <div class="card mb-4">
            <div class="card-header">Detalles de la Venta</div>
            <div class="card-body">
                <p><strong>Cliente:</strong> {{ $venta->cliente->persona->razon_social ?? 'Sin cliente' }}</p>
                <p><strong>Tienda:</strong> {{ $venta->tienda->nombre ?? 'Sin tienda' }}</p>
                <p><strong>Fecha:</strong> {{ $venta->fecha_hora->format('d/m/Y H:i') }}</p>
                <p><strong>Número de Comprobante:</strong> {{ $venta->numero_comprobante }}</p>
                <p><strong>Comprobante:</strong> {{ $venta->comprobante->nombre ?? 'Sin comprobante' }}</p>
                <p><strong>Tipo de Pago:</strong> {{ ucfirst($venta->tipo_pago) }}</p>
                <p><strong>Impuesto:</strong> ${{ $venta->impuesto }}</p>
                <p><strong>Total:</strong> ${{ $venta->total }}</p>
                <p><strong>Monto Pagado:</strong> ${{ $venta->monto_pagado }}</p>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">Productos</div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Precio Venta</th>
                            <th>Impuesto</th>
                            <th>Descuento</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($venta->productos as $producto)
                            <tr>
                                <td>{{ $producto->nombre }}</td>
                                <td>{{ $producto->pivot->cantidad }}</td>
                                <td>${{ $producto->pivot->precio_venta }}</td>
                                <td>${{ $producto->pivot->impuesto }}</td>
                                <td>${{ $producto->pivot->descuento }}</td>
                                <td>${{ ($producto->pivot->cantidad * $producto->pivot->precio_venta) + $producto->pivot->impuesto - $producto->pivot->descuento }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <a href="{{ route('ventas.index') }}" class="btn btn-secondary">Volver</a>
    </div>
@endsection