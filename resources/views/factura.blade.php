<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura</title>
    <link href="/lib/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Factura</h1>
        <form action="/factura" method="POST">
            @csrf
            <div class="mb-3">
                <label for="cliente" class="form-label">Nombre del Cliente</label>
                <input type="text" class="form-control" id="cliente" name="cliente" required>
            </div>
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio Unitario ($)</th>
                        <th>% IVA</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><input type="text" class="form-control" name="producto" required></td>
                        <td><input type="number" class="form-control" name="cantidad" min="1" required></td>
                        <td><input type="number" class="form-control" name="precio" step="0.01" min="0" required></td>
                        <td><input type="number" class="form-control" name="iva" step="0.01" min="0" max="100"></td>
                    </tr>
                </tbody>
            </table>
            <button type="submit" class="btn btn-primary">Calcular Total</button>
        </form>
    </div>
</body>
</html>
