@extends('template')

@section('title', 'Ver Compra')

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Ver Compra No.{{ $compra->id }}</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ route('compras.index') }}">Compras</a></li>
            <li class="breadcrumb-item active">Ver</li>
        </ol>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Detalles de la Compra</h6>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success" id="success-message">
                        {!! session('success') !!}
                    </div>
                @endif

                <h3>Datos Básicos</h3>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Proveedor:</strong> {{ $compra->proveedor ? $compra->proveedor->persona->razon_social : 'No asignado' }}</p>
                        <p><strong>Fecha:</strong> {{ $compra->fecha_hora->format('d-m-Y') }}</p>
                        <p><strong>Número de Comprobante:</strong> {{ $compra->numero_comprobante }}</p>
                        <p><strong>Tipo de Pago:</strong> {{ $compra->tipo_pago }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Tienda:</strong> {{ $compra->tienda ? $compra->tienda->nombre : 'No asignada' }}</p>
                        <p><strong>Impuesto:</strong> {{ $compra->impuesto }}</p>
                        <p><strong>Total:</strong> {{ $compra->total }}</p>
                        <p><strong>Monto Pagado:</strong> {{ $montoPagado > 0 ? number_format($montoPagado, 2) : 'No hay pagos registrados' }}</p>
                        <p><strong>Saldo Pendiente:</strong> 
    {{ $saldoPendienteTotal > 0 ? number_format($saldoPendienteTotal, 2) : 'No hay saldo pendiente' }}
</p>
                    </div>
                </div>

                <h3>Productos Comprados</h3>
                @if ($compra->detalles->isEmpty())
                    <p>No hay productos registrados para esta compra.</p>
                @else
                    @php
                        // Calcular el total de los subtotales
                        $totalSubtotales = $compra->detalles->sum(function($detalle) {
                            return $detalle->cantidad * $detalle->precio;
                        });

                        // Calcular el impuesto (suponiendo que el impuesto es un porcentaje del total de los subtotales)
                        $impuesto = $compra->impuesto; // Asegúrate de que este valor esté disponible y sea el porcentaje o monto de impuesto

                        // Calcular el total (subtotal + impuesto)
                        $totalCompra = $totalSubtotales + $impuesto;
                    @endphp
                    <div class="table-responsive">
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
                                @foreach ($compra->detalles as $detalle)
                                    <tr>
                                        <td>{{ $detalle->producto ? $detalle->producto->nombre : 'Producto no encontrado' }}</td>
                                        <td>{{ $detalle->cantidad }}</td>
                                        <td>{{ $detalle->precio }}</td>
                                        <td>{{ $detalle->cantidad * $detalle->precio }}</td>
                                    </tr>
                                @endforeach
                                <!-- Fila para el total del subtotal -->
                                <tr>
                                    <td colspan="3" class="text-right"><strong>Total Subtotal</strong></td>
                                    <td><strong>{{ number_format($totalSubtotales, 2) }}</strong></td>
                                </tr>
                                <!-- Fila para el impuesto -->
                                <tr>
                                    <td colspan="3" class="text-right"><strong>Impuesto</strong></td>
                                    <td><strong>{{ number_format($impuesto, 2) }}</strong></td>
                                </tr>
                                <!-- Fila para el total -->
                                <tr>
                                    <td colspan="3" class="text-right"><strong>Total</strong></td>
                                    <td><strong>{{ number_format($totalCompra, 2) }}</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                @endif



                <div class="mt-3">
                    <a href="{{ route('compras.index') }}" class="btn btn-secondary">Volver</a>
                    <a href="{{ route('compras.pdf', $compra) }}" class="btn btn-success ml-2" id="generate-pdf">
                        <i class="fas fa-file-pdf"></i> Guardar y Ver PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Si hay un mensaje de éxito al cargar la página, abrir el PDF automáticamente
            const successMessage = document.getElementById('success-message');
            if (successMessage) {
                const link = successMessage.querySelector('a');
                if (link) {
                    window.open(link.href, '_blank');
                }
            }
        });
    </script>
@endpush