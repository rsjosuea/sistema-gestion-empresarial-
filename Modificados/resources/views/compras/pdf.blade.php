<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Compra #{{ $compra->id }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h1 {
            text-align: center;
            color: #2c3e50;
        }
        h3 {
            color: #34495e;
            margin-top: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left; /* Por defecto todo alineado a la izquierda */
        }
        th {
            background-color: #f2f2f2;
        }
        /* Nueva clase para alinear los valores a la derecha */
        .text-right {
            text-align: right;
        }
        .row {
            display: flex;
            margin-bottom: 20px;
        }
        .col-md-6 {
            width: 50%;
        }
        p {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <h1>Compra No. {{ $compra->id }}</h1>

    <h3>Datos Básicos</h3>
    <div class="row">
        <div class="col-md-6">
            <p><strong>Proveedor:</strong> {{ $compra->proveedor ? $compra->proveedor->persona->razon_social : 'No asignado' }}</p>
            <p><strong>Fecha y Hora:</strong> {{ $compra->fecha_hora }}</p>
            <p><strong>Número de Comprobante:</strong> {{ $compra->numero_comprobante }}</p>
            <p><strong>Tipo de Pago:</strong> {{ $compra->tipo_pago }}</p>
        </div>
        <div class="col-md-6">
            <p><strong>Tienda:</strong> {{ $compra->tienda ? $compra->tienda->nombre : 'No asignada' }}</p>
            <p><strong>Impuesto:</strong> {{ $compra->impuesto }}</p>
            <p><strong>Total:</strong> {{ $compra->total }}</p>
            <p><strong>Monto Pagado:</strong> {{ $compra->egreso ? $compra->egreso->monto : 'No hay pago registrado' }}</p>
            <p>Saldo Pendiente: 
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
                            <td class="text-right">{{ $detalle->cantidad * $detalle->precio }}</td>
                        </tr>
                    @endforeach
                    <!-- Fila para el total del subtotal -->
                    <tr>
                        <td colspan="3" class="text-right"><strong>Total Subtotal</strong></td>
                        <td class="text-right"><strong>{{ number_format($totalSubtotales, 2) }}</strong></td>
                    </tr>
                    <!-- Fila para el impuesto -->
                    <tr>
                        <td colspan="3" class="text-right"><strong>Impuesto</strong></td>
                        <td class="text-right"><strong>{{ number_format($impuesto, 2) }}</strong></td>
                    </tr>
                    <!-- Fila para el total -->
                    <tr>
                        <td colspan="3" class="text-right"><strong>Total</strong></td>
                        <td class="text-right"><strong>{{ number_format($totalCompra, 2) }}</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    @endif
</body>
</html>
