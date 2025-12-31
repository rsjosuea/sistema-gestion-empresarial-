@extends('template')

@section('title', 'Registrar Pago Adicional')

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Registrar Pago Adicional</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('ingresos.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Venta</label>
                        <select name="venta_id" class="form-control" required>
                            <option value="">Seleccione una venta</option>
                            @foreach ($ventas as $venta)
                                @if ($venta->tipo_pago == 'credito' && $venta->monto_pagado < $venta->total)
                                    <option value="{{ $venta->id }}">
                                        Venta #{{ $venta->id }} - {{ $venta->cliente->persona->razon_social ?? 'Sin cliente' }} (Pendiente: {{ number_format($venta->total - $venta->monto_pagado, 2) }})
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Fecha del Pago</label>
                        <input type="datetime-local" name="fecha_pago" class="form-control" value="{{ now()->toDateTimeLocalString() }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Monto del Pago</label>
                        <input type="number" name="monto_pago" class="form-control" step="0.01" min="0" required>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-3">Registrar Pago</button>
            <a href="{{ route('ingresos.index') }}" class="btn btn-secondary mt-3">Cancelar</a>
        </form>
    </div>
@endsection