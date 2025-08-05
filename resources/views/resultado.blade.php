<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado de Factura</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f0f4f8;
        }
        .logo {
            max-width: 140px;
            margin: 30px auto 10px;
            display: block;
        }
        .card {
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .footer-text {
            text-align: center;
            margin-top: 50px;
            color: #666;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

    <!-- Logo -->
    <div class="text-center mb-4">
    <img src="{{ asset('imagenes/logo_empresa.jpg') }}" alt="Logo de la empresa" width="250">
</div>

    <!-- Contenedor principal -->
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card border-primary">
                    <div class="card-header bg-primary text-white text-center">
                        <h4>Detalle de la Factura</h4>
                    </div>
                    <div class="card-body">
                        <p><strong>Cliente:</strong> {{ $cliente }}</p>
                        <p><strong>Producto:</strong> {{ $producto }}</p>
                        <p><strong>Cantidad:</strong> {{ $cantidad }}</p>
                        <p><strong>Precio Unitario:</strong> ${{ number_format($precio, 2) }}</p>
                        <p><strong>IVA ({{ $iva }}%):</strong> ${{ number_format($valorIva, 2) }}</p>
                        <hr>
                        <h5 class="text-success">Total a Pagar: ${{ number_format($total, 2) }}</h5>
                    </div>
                </div>

                <div class="mt-4 text-center">
                    <a href="{{ url('/') }}" class="btn btn-outline-primary">Volver al formulario</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Pie -->
    <footer class="footer-text">
        &copy; {{ date('Y') }} . Hecho por Darwin Ganán
    </footer>

    <!-- Bootstrap JS (opcional) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>