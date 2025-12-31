@extends('template')

@section('title', 'Ingresos')

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Ingresos</h1>
        <div class="text-center mb-4">
            <h3>Total de Ingresos: {{ number_format($totalIngresos, 2) }}</h3>
        </div>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item active">Ingresos</li>
        </ol>

        <div class="mb-4">
            <a href="{{ route('ingresos.create') }}">
                <button type="button" class="btn btn-warning">Añadir nuevo ingreso</button>
            </a>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Tabla Ingresos</h6>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if ($ingresos->isEmpty())
                    <p>No hay ingresos registrados.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Tipo</th>
                                    <th>Concepto</th>
                                    <th>Monto Cobrado</th>
                                    <th>Descripción</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($ingresos as $ingreso)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($ingreso->fecha)->format('d-m-Y') }}</td>
                                        <td>{{ ucfirst($ingreso->tipo) }}</td>
                                        <td>{{ $ingreso->concepto }}</td>
                                        <td class="text-center">{{ number_format($ingreso->monto, 2) }}</td>
                                        <td>
                                            @if ($ingreso->venta)
                                                {{ $ingreso->tipo == 'abono' ? 'Abono a' : 'Pago de' }} venta #{{ $ingreso->venta->id }}
                                            @else
                                                {{ ucfirst($ingreso->tipo) }}
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('ingresos.show', $ingreso->id) }}" class="btn btn-info btn-sm">
                                                <i class="fas fa-eye"></i> Ver
                                            </a>
                                            <a href="{{ route('ingresos.edit', $ingreso->id) }}" class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i> Editar
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-center mt-3">
                        {{ $ingresos->links('pagination::bootstrap-4') }}
                    </div>
                @endif

                <div class="mt-3">
                    <a href="{{ route('panel') }}" class="btn btn-secondary">Volver</a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script> 

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script> 

    <!-- Page level plugins -->
     <script src="vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
     <script src="{{ asset('js/demo/chart-area-demo.js') }}"></script>
    <script src="{{ asset('js/demo/chart-pie-demo.js') }}"></script>
@endpush