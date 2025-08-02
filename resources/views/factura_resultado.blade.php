<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resumen de Factura</title>
    <link href="/lib/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Resumen de Factura</h2>
        <ul class="list-group">
            <li class="list-group-item"><strong>Cliente:</strong> {{ $cliente }}</li>
            <li class="list-group-item"><strong>Producto:</strong> {{ $producto }}</li>
            <li class="list-group-item"><strong>Cantidad:</strong> {{ $cantidad }}</li>
            <li class="list-group-item"><strong>Precio Unitario:</strong> $ {{ number_format($precio, 2) }}</li>
            <li class="list-group-item"><strong>Subtotal:</strong> $ {{ number_format($subtotal, 2) }}</li>
            <li class="list-group-item"><strong>IVA ({{ $iva }}%):</strong> $ {{ number_format($valor_iva, 2) }}</li>
            <li class="list-group-item"><strong>Total a pagar:</strong> $ {{ number_format($total, 2) }}</li>
        </ul>
    </div>
</body>
</html>
