<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura 001</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS local -->
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(to right, #eef2f3, #ffffff);
        }
        .card {
            border: none;
            border-radius: 1rem;
        }
        .btn-primary {
            background-color: #0d6efd;
            border: none;
        }
        .btn-primary:hover {
            background-color: #0b5ed7;
        }
        h2 {
            font-weight: 600;
        }
    </style>
</head>
<body>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow-lg p-4">
                    <h2 class="text-center mb-4">Factura 001</h2>

                    <form action="/factura" method="POST">
                        @csrf

                        <div class="form-group mb-3">
                            <label for="cliente">Cliente:</label>
                            <input type="text" id="cliente" name="cliente" class="form-control" placeholder="Nombre del cliente" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="producto">Producto:</label>
                            <input type="text" id="producto" name="producto" class="form-control" placeholder="Nombre del producto" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="cantidad">Cantidad:</label>
                            <input type="number" id="cantidad" name="cantidad" class="form-control" min="1" placeholder="Ej: 5" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="precio">Precio unitario:</label>
                            <input type="number" step="0.01" id="precio" name="precio" class="form-control" placeholder="Ej: 12.99" required>
                        </div>

                        <div class="form-group mb-4">
                            <label for="iva">IVA (% opcional):</label>
                            <input type="number" step="0.01" id="iva" name="iva" class="form-control" placeholder="Ej: 12">
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">Calcular</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>
</html>