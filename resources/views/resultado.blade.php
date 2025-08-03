<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resumen de Factura</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Resumen de la Factura</h3>
        </div>
        <div class="card-body">
            <p><strong>Cliente:</strong> {{ $cliente }}</p>
            <p><strong>Producto:</strong> {{ $producto }}</p>
            <p><strong>Cantidad:</strong> {{ $cantidad }}</p>
            <p><strong>Precio unitario:</strong> ${{ number_format($precio, 2) }}</p>
            <p><strong>Subtotal:</strong> ${{ number_format($subtotal, 2) }}</p>
            <p><strong>IVA ({{ $iva }}%):</strong> ${{ number_format($monto_iva, 2) }}</p>
            <p><strong>Total a pagar:</strong> ${{ number_format($total, 2) }}</p>

            <a href="{{ url('/facturas') }}" class="btn btn-outline-primary mt-3">Ver listado de facturas</a>
        </div>
    </div>
</div>

<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>