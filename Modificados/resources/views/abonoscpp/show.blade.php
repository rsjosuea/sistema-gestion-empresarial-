@extends('template')

@section('title', 'Detalles de Cuenta por Pagar')

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Detalles de Cuenta por Pagar show #{{ $cuenta->id }}</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ route('abonoscpp.index') }}">Cuentas por Pagar</a></li>
            <li class="breadcrumb-item active">Detalles</li>
        </ol>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Información de la Cuenta</h6>
            </div>
            <div class="card-body">
            <p><strong>Proveedor:</strong> {{ $cuenta->compra && $cuenta->compra->proveedor ? $cuenta->compra->proveedor->persona->razon_social : 'No asignado' }}</p>
<p><strong>Compra ID:</strong> {{ $cuenta->compra_id ?? 'Sin compra asociada' }}</p>
<p><strong>Fecha de Compra:</strong> {{ $cuenta->compra ? $cuenta->compra->fecha_hora->format('d-m-Y') : 'Sin fecha' }}</p>
<p><strong>Número de Comprobante:</strong> {{ $cuenta->compra ? $cuenta->compra->numero_comprobante : 'Sin comprobante' }}</p>
<p><strong>Total Original:</strong> {{ $cuenta->compra ? number_format($cuenta->compra->total, 2) : 'No disponible' }}</p>
                <p><strong>Saldo Pendiente:</strong> {{ number_format($cuenta->saldo_pendiente, 2) }}</p>

                <h3>Productos Comprados</h3>
                @if($cuenta->compra && !$cuenta->compra->detalles->isEmpty())
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Precio Unitario</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cuenta->compra->detalles as $detalle)
                                <tr>
                                    <td>{{ $detalle->producto ? $detalle->producto->nombre : 'Producto no encontrado' }}</td>
                                    <td>{{ $detalle->cantidad }}</td>
                                    <td>{{ number_format($detalle->precio, 2) }}</td>
                                    <td>{{ number_format($detalle->cantidad * $detalle->precio, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p>No hay productos registrados para esta compra.</p>
                @endif

                <h3>Abonos Realizados</h3>
@if($abonos->isEmpty())
    <p>No hay abonos registrados para esta cuenta.</p>
@else
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Monto</th>
                <th>Fecha</th>
                <th>Método de Pago</th>
                <th>Notas</th>
            </tr>
        </thead>
        <tbody>
            @foreach($abonos as $abono)
                <tr>
                    <td>{{ $abono->id }}</td>
                    <td>{{ number_format($abono->monto, 2) }}</td>
                    <td>{{ $abono->fecha }}</td>
                    <td>{{ $abono->metodo_pago }}</td>
                    <td>{{ $abono->notas ?? 'Sin notas' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <p><strong>Total Abonado:</strong> {{ number_format($totalAbonos, 2) }}</p>
@endif

                <div class="mt-3">
                    <a href="{{ route('abonoscpp.index') }}" class="btn btn-secondary">Volver</a>
                </div>
            </div>
        </div>
    </div>
@endsection