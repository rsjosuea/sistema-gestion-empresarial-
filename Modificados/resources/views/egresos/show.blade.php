@extends('template')

@section('title', 'Detalles del Egreso')

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Detalles del Egreso #{{ $egreso->id }}</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ route('egresos.index') }}">Egresos</a></li>
            <li class="breadcrumb-item active">Detalles</li>
        </ol>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Información del Egreso</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>ID:</strong> {{ $egreso->id }}</p>
                        <p><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($egreso->fecha)->format('d-m-Y') }}</p>
                        <p><strong>Tipo:</strong> {{ ucfirst($egreso->tipo) }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Concepto:</strong> {{ $egreso->concepto }}</p>
                        <p><strong>Monto:</strong> {{ number_format($egreso->monto, 2) }}</p>
                        <p><strong>Compra Asociada:</strong> 
                            @if ($egreso->compra)
                                <a href="{{ route('compras.show', $egreso->compra->id) }}">
                                    Compra #{{ $egreso->compra->id }}
                                </a>
                            @else
                                No asociada
                            @endif
                        </p>
                    </div>
                </div>

                <div class="mt-3">
                    <a href="{{ route('egresos.index') }}" class="btn btn-secondary">Volver</a>
                </div>
            </div>
        </div>
    </div>
@endsection