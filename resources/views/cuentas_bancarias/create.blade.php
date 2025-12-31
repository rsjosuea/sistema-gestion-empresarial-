@extends('template')

@section('title', 'Crear Cuenta Bancaria')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Nueva Cuenta Bancaria</h1>

    <form action="{{ route('cuentas_bancarias.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nombre_banco" class="form-label">Banco</label>
            <input type="text" name="nombre_banco" id="nombre_banco" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="numero_cuenta" class="form-label">Número de Cuenta</label>
            <input type="text" name="numero_cuenta" id="numero_cuenta" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="tipo_cuenta" class="form-label">Tipo de Cuenta</label>
            <select name="tipo_cuenta" id="tipo_cuenta" class="form-control" required>
                <option value="Corriente">Corriente</option>
                <option value="Ahorro">Ahorro</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="saldo_actual" class="form-label">Saldo Inicial</label>
            <input type="number" step="0.01" name="saldo_actual" id="saldo_actual" class="form-control" required>
        </div>

        <button class="btn btn-primary" type="submit">Guardar</button>
        <a href="{{ route('cuentas_bancarias.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
