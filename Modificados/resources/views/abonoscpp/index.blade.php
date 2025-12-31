@extends('template')

@section('title', 'Abono Cuentas Por Pagar')

@push('css')
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" type="text/css">
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Abono Cuentas Por Pagar</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item active">Abono Cuentas Por Pagar</li>
        </ol>

        <div class="container mt-4">
            <h1>Cuentas por Pagar</h1>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Proveedor</th>
                        <th>Fecha de Compra</th>
                        <th>Número de Comprobante</th>
                        <th>Total Original</th>
                        <th>Monto Pagado</th>
                        <th>Saldo Pendiente</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cuentas as $cuenta)
                        <tr>
                            <td>{{ $cuenta->id }}</td>
                            <td>
                                @if($cuenta->compra && $cuenta->compra->proveedor)
                                    {{ $cuenta->compra->proveedor->persona ? $cuenta->compra->proveedor->persona->razon_social : 'Sin razón social' }}
                                @elseif($cuenta->proveedor)
                                    {{ $cuenta->proveedor->persona ? $cuenta->proveedor->persona->razon_social : 'Sin razón social' }}
                                @else
                                    No asignado
                                @endif
                            </td>
                            <td>{{ $cuenta->compra ? $cuenta->compra->fecha_hora->format('d-m-Y') : 'Sin fecha' }}</td>
                            <td>{{ $cuenta->compra ? $cuenta->compra->numero_comprobante : 'Sin comprobante' }}</td>
                            <td>{{ $cuenta->compra ? number_format($cuenta->compra->total, 2) : 'No disponible' }}</td>
                            <td>{{ $cuenta->abonos->sum('monto') > 0 ? number_format($cuenta->abonos->sum('monto'), 2) : '0.00' }}</td>
                            <td>{{ number_format($cuenta->saldo_pendiente, 2) }}</td>
                            <td>
                                @if ($cuenta->compra)
                                    <a href="{{ route('abonoscpp.create', $cuenta->compra->id) }}" class="btn btn-primary">Registrar Abono</a>
                                @else
                                    <span class="text-muted">Sin compra asociada</span>
                                @endif
                                <a href="{{ route('abonoscpp.show', $cuenta->id) }}" class="btn btn-info">Ver Detalles</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">No hay cuentas por pagar registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <p><strong>Total de Abonos Realizados (Global):</strong> {{ number_format($totalAbonos, 2) }}</p>
        </div>
    </div>
@endsection

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.4.24/dist/sweetalert2.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" type="text/javascript"></script>
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>
@endpush