@extends('template')

@section('title', 'Registro de Empleados')

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Registro de Empleados</h1>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Lista de Empleados
                <a href="{{ route('empleados.create') }}" class="btn btn-primary float-end">Nuevo Empleado</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Cédula</th>
                            <th>Cargo</th>
                            <th>Salario Base</th>
                            <th>Tienda</th>
                            <th>Fecha Contratación</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($empleados as $empleado)
                            <tr>
                                <td>{{ $empleado->id }}</td>
                                <td>{{ $empleado->nombre }}</td>
                                <td>{{ $empleado->cedula }}</td>
                                <td>{{ $empleado->cargo }}</td>
                                <td>{{ number_format($empleado->salario_base, 2) }}</td>
                                <td>{{ $empleado->tienda->nombre }}</td>
                                <td>{{ $empleado->fecha_contratacion->format('d/m/Y') }}</td>
                                <td>{{ $empleado->estado }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">No hay empleados registrados</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@endpush