<!DOCTYPE html>
<html>
<head>
    <title>Listado de Facturas</title>
</head>
<body>
    <h1>Listado de Facturas</h1>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio</th>
                <th>IVA</th>
                <th>Subtotal</th>
                <th>Monto IVA</th>
                <th>Total</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($facturas as $factura)
                <tr>
                    <td>{{ $factura->id }}</td>
                    <td>{{ $factura->cliente }}</td>
                    <td>{{ $factura->producto }}</td>
                    <td>{{ $factura->cantidad }}</td>
                    <td>${{ number_format($factura->precio, 2) }}</td>
                    <td>{{ $factura->iva }}%</td>
                    <td>${{ number_format($factura->subtotal, 2) }}</td>
                    <td>${{ number_format($factura->monto_iva, 2) }}</td>
                    <td><strong>${{ number_format($factura->total, 2) }}</strong></td>
                    <td>{{ $factura->created_at }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10">No hay facturas registradas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br>
    <a href="/factura">← Volver al formulario</a>
</body>
</html>