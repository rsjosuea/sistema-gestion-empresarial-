@extends('template')

@section('title', 'Registro de Horas Extras')

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Registro de Horas Extras</h1>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Lista de Horas Extras
                <a href="{{ route('horas_extras.create') }}" class="btn btn-primary float-end">Registrar Horas</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Empleado</th>
                            <th>Fecha</th>
                            <th>Horas</th>
                            <th>Tarifa/Hora</th>
                            <th>Monto</th>
                            <th>Registrado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($horas_extras as $hora)
                            <tr>
                                <td>{{ $hora->id }}</td>
                                <td>{{ $hora->empleado->nombre }}</td>
                                <td>{{ $hora->fecha->format('d/m/Y') }}</td>
                                <td>{{ number_format($hora->horas, 2) }}</td>
                                <td>{{ number_format($hora->tarifa_hora_extra, 2) }}</td>
                                <td>{{ number_format($hora->monto, 2) }}</td>
                                <td>{{ $hora->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No hay horas extras registradas</td>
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