@extends('template')

@section('title', 'Cuentas Bancarias')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Cuentas Bancarias</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="mb-3 text-end">
        <a href="{{ route('cuentas_bancarias.create') }}" class="btn btn-primary">Nueva Cuenta</a>
    </div>

    <div class="card mb-4">
        <div class="card-body table-responsive">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Banco</th>
                        <th>Número de Cuenta</th>
                        <th>Tipo</th>
                        <th>Saldo Actual</th>
                        <th>Moneda</th>
                        <th>Acciones</th>
                        <th>Saldo</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($cuentas as $cuenta)
                        <tr>
                            <td>{{ $cuenta->id }}</td>
                            <td>{{ $cuenta->nombre_banco }}</td>
                            <td>{{ $cuenta->numero_cuenta }}</td>
                            <td>{{ ucfirst($cuenta->tipo_cuenta) }}</td>
                            <td>${{ number_format($cuenta->saldo_actual, 2) }}</td>
                            <td>{{ $cuenta->moneda }}</td>
                            <td>
                                <a href="{{ route('cuentas_bancarias.edit', $cuenta) }}" class="btn btn-sm btn-warning">Editar</a>
                                <form action="{{ route('cuentas_bancarias.destroy', $cuenta) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Deseas eliminar esta cuenta?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Eliminar</button>
                                </form>
                            </td>
                            <td>${{ number_format($cuenta->saldo_actual, 2) }}</td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No hay cuentas bancarias registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
