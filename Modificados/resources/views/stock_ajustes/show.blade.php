@extends('template')

@section('title', 'Detalles del Ajuste de Stock')

@section('content')
    <h1>Detalles del Ajuste de Stock</h1>

    <p><strong>Producto:</strong> {{ $ajuste->producto->nombre }}</p>
    <p><strong>Tienda:</strong> {{ $ajuste->tienda->nombre }}</p>
    <p><strong>Cantidad Anterior:</strong> {{ $ajuste->cantidad_anterior }}</p>
    <p><strong>Cantidad Nueva:</strong> {{ $ajuste->cantidad_nueva }}</p>
    <p><strong>Descripción:</strong> {{ $ajuste->descripcion }}</p>
    <p><strong>Fecha:</strong> {{ $ajuste->created_at }}</p>

    <a href="{{ route('stock_ajustes.index') }}" class="btn btn-secondary">Volver</a>
@endsection