@extends('template')

@section('title', 'Editar Venta No.'.$venta->id)

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Editar Venta No. {{ $venta->id }}</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('ventas.update', $venta->id) }}" method="POST" onsubmit="updateTotal(); return true;">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="cliente_id">Cliente</label>
                        <select name="cliente_id" id="cliente_id" class="form-control">
                            <option value="" {{ old('cliente_id', $venta->cliente_id) === null ? 'selected' : '' }}>Seleccione un cliente</option>
                            @foreach ($clientes as $cliente)
                                <option value="{{ $cliente->id }}" {{ old('cliente_id', $venta->cliente_id) == $cliente->id ? 'selected' : '' }}>
                                    {{ $cliente->persona->razon_social }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Fecha</label>
                        <input type="datetime-local" name="fecha_hora" class="form-control" value="{{ $venta->fecha_hora->toDateTimeLocalString() }}" required>
                    </div>
                    <div class="form-group">
                        <label>Número de Comprobante</label>
                        <input type="text" name="numero_comprobante" class="form-control" value="{{ old('numero_comprobante', $venta->numero_comprobante) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Comprobante</label>
                        <select name="comprobante_id" class="form-control">
                            <option value="" {{ old('comprobante_id', $venta->comprobante_id) === null ? 'selected' : '' }}>Sin comprobante</option>
                            @foreach ($comprobantes as $comprobante)
                                <option value="{{ $comprobante->id }}" {{ old('comprobante_id', $venta->comprobante_id) == $comprobante->id ? 'selected' : '' }}>
                                    {{ $comprobante->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Tipo de Pago</label>
                        <select name="tipo_pago" class="form-control" required>
                            <option value="contado" {{ old('tipo_pago', $venta->tipo_pago) == 'contado' ? 'selected' : '' }}>Contado</option>
                            <option value="credito" {{ old('tipo_pago', $venta->tipo_pago) == 'credito' ? 'selected' : '' }}>Crédito</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tienda</label>
                        <select name="tienda_id" id="tienda_id" class="form-control" required>
                            @foreach ($tiendas as $tienda)
                                <option value="{{ $tienda->id }}" {{ old('tienda_id', $venta->tienda_id) == $tienda->id ? 'selected' : '' }}>
                                    {{ $tienda->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <h3>Productos</h3>
            <div id="productos">
                @foreach ($venta->productos as $index => $producto)
                    <div class="row producto-row mt-2">
                        <div class="col-md-3">
                            <label>Producto</label>
                            <select name="productos[{{ $index }}][producto_id]" class="form-control producto-select" required>
                                @foreach ($productos as $p)
                                    <option value="{{ $p->id }}" {{ $producto->id == $p->id ? 'selected' : '' }} data-precios='{{ json_encode($stocks[$p->id] ?? []) }}'>
                                        {{ $p->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>Cantidad</label>
                            <input type="number" name="productos[{{ $index }}][cantidad]" class="form-control cantidad" min="1" value="{{ $producto->pivot->cantidad }}" required>
                        </div>
                        <div class="col-md-2">
                            <label>Precio Venta</label>
                            <input type="number" name="productos[{{ $index }}][precio_venta]" class="form-control precio-venta" step="0.01" value="{{ $producto->pivot->precio_venta }}" required>
                        </div>
                        <div class="col-md-2">
                            <label>Impuesto (16%)</label>
                            <input type="number" name="productos[{{ $index }}][impuesto]" class="form-control impuesto" step="0.01" value="{{ $producto->pivot->impuesto }}" readonly>
                        </div>
                        <div class="col-md-2">
                            <label>Descuento</label>
                            <input type="number" name="productos[{{ $index }}][descuento]" class="form-control descuento" step="0.01" value="{{ $producto->pivot->descuento }}">
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-danger mt-4" onclick="this.parentElement.parentElement.remove(); updateTotal()">X</button>
                        </div>
                    </div>
                @endforeach
            </div>
            <button type="button" class="btn btn-secondary mt-2" onclick="addProducto()">Añadir Producto</button>

            <input type="hidden" name="impuesto" id="impuesto-total" value="{{ $venta->impuesto }}">

            <div class="form-group mt-3">
                <label>Total</label>
                <input type="number" name="total" id="total" class="form-control" step="0.01" value="{{ $venta->total }}" required readonly>
            </div>
            <div class="form-group">
                <label>Monto Pagado</label>
                <input type="number" name="monto_pagado" class="form-control" step="0.01" value="{{ $venta->monto_pagado }}">
            </div>

            <button type="submit" class="btn btn-primary mt-3">Actualizar Venta</button>
            <a href="{{ route('ventas.index') }}" class="btn btn-secondary mt-3">Cancelar</a>
        </form>
    </div>
@endsection

@push('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        const TAX_RATE = 0.16;
        let productoIndex = {{ $venta->productos->count() }};

        function addProducto() {
            const div = document.createElement('div');
            div.className = 'row producto-row mt-2';
            div.innerHTML = `
                <div class="col-md-3">
                    <label>Producto</label>
                    <select name="productos[${productoIndex}][producto_id]" class="form-control producto-select" required>
                        @foreach ($productos as $producto)
                            <option value="{{ $producto->id }}" data-precios='{{ json_encode($stocks[$producto->id] ?? []) }}'>
                                {{ $producto->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label>Cantidad</label>
                    <input type="number" name="productos[${productoIndex}][cantidad]" class="form-control cantidad" min="1" required>
                </div>
                <div class="col-md-2">
                    <label>Precio Venta</label>
                    <input type="number" name="productos[${productoIndex}][precio_venta]" class="form-control precio-venta" step="0.01" required>
                </div>
                <div class="col-md-2">
                    <label>Impuesto (16%)</label>
                    <input type="number" name="productos[${productoIndex}][impuesto]" class="form-control impuesto" step="0.01" value="0" readonly>
                </div>
                <div class="col-md-2">
                    <label>Descuento</label>
                    <input type="number" name="productos[${productoIndex}][descuento]" class="form-control descuento" step="0.01" value="0">
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger mt-4" onclick="this.parentElement.parentElement.remove(); updateTotal()">X</button>
                </div>
            `;
            document.getElementById('productos').appendChild(div);
            productoIndex++;
            updatePrecios();
            updateTotal();
        }

        function updatePrecios() {
            const tiendaId = document.getElementById('tienda_id').value;
            if (!tiendaId) return;

            document.querySelectorAll('.producto-select').forEach(select => {
                const precios = JSON.parse(select.options[select.selectedIndex].getAttribute('data-precios'));
                const precioVentaInput = select.closest('.producto-row').querySelector('.precio-venta');
                
                const precioVenta = precios[tiendaId] !== undefined && precios[tiendaId] !== null ? parseFloat(precios[tiendaId]) : 0;
                if (precioVenta > 0 && !precioVentaInput.value) precioVentaInput.value = precioVenta.toFixed(2);
            });
            updateTotal();
        }

        function updateTotal() {
            let total = 0;
            let impuestoTotal = 0;

            document.querySelectorAll('.producto-row').forEach(row => {
                const cantidad = parseFloat(row.querySelector('.cantidad').value) || 0;
                const precio = parseFloat(row.querySelector('.precio-venta').value) || 0;
                const impuestoInput = row.querySelector('.impuesto');
                const descuento = parseFloat(row.querySelector('.descuento').value) || 0;

                const subtotalSinImpuesto = cantidad * precio;
                const impuesto = subtotalSinImpuesto * TAX_RATE;
                impuestoInput.value = impuesto.toFixed(2);
                impuestoTotal += impuesto;

                const subtotalConImpuesto = subtotalSinImpuesto + impuesto;
                total += subtotalConImpuesto - descuento;
            });

            document.getElementById('impuesto-total').value = impuestoTotal.toFixed(2);
            document.getElementById('total').value = total.toFixed(2);
        }

        document.getElementById('tienda_id').addEventListener('change', () => {
            updatePrecios();
            updateTotal();
        });
        document.addEventListener('change', (e) => {
            if (e.target.classList.contains('producto-select')) updatePrecios();
        });
        document.addEventListener('input', (e) => {
            if (e.target.classList.contains('cantidad') || e.target.classList.contains('precio-venta') || e.target.classList.contains('descuento')) {
                updateTotal();
            }
        });
        document.addEventListener('DOMContentLoaded', () => {
            updatePrecios();
            updateTotal();
        });
    </script>
@endpush