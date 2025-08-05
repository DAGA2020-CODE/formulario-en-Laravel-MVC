<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Factura - Laravel</title>

    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    
    <style>
        body {
            background-color: #f5f7fa;
        }
        .logo {
            max-width: 150px;
            margin: 30px auto;
            display: block;
        }
        .form-container {
            background: white;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            max-width: 480px;
            margin: 40px auto;
        }
        .footer-text {
            text-align: center;
            margin-top: 50px;
            color: #666;
            font-size: 0.9rem;
        }
        .btn-custom {
            background-color: #0d6efd;
            border: none;
        }
        .btn-custom:hover {
            background-color: #084ed9;
        }
    </style>
</head>
<body>

    
    <!-- Formulario -->
    <div class="form-container">
        <h3 class="mb-4 text-center text-primary">Generar Factura</h3>

        <!-- Mostrar errores de validación -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ url('/factura') }}">
            @csrf

            <div class="mb-3">
                <label for="cliente" class="form-label">Nombre del Cliente</label>
                <input type="text" class="form-control" id="cliente" name="cliente" value="{{ old('cliente') }}" placeholder="Ej. Juan Pérez" required />
            </div>

            <div class="mb-3">
                <label for="producto" class="form-label">Nombre del Producto</label>
                <input type="text" class="form-control" id="producto" name="producto" value="{{ old('producto') }}" placeholder="Ej. Laptop" required />
            </div>

            <div class="mb-3">
                <label for="cantidad" class="form-label">Cantidad</label>
                <input type="number" class="form-control" id="cantidad" name="cantidad" value="{{ old('cantidad') }}" min="1" required />
            </div>

            <div class="mb-3">
                <label for="precio" class="form-label">Precio Unitario ($)</label>
                <input type="number" step="0.01" class="form-control" id="precio" name="precio" value="{{ old('precio') }}" min="0" required />
            </div>

            <div class="mb-3">
                <label for="iva" class="form-label">Porcentaje de IVA (%)</label>
                <input type="number" step="0.01" class="form-control" id="iva" name="iva" value="{{ old('iva', 12) }}" min="0" />
                <small class="form-text text-muted">Si no ingresa, se usará 12%</small>
            </div>

            <button type="submit" class="btn btn-custom w-100">Calcular Total</button>
        </form>
    </div>

    <!-- Pie de página -->
    <footer class="footer-text">
        &copy; {{ date('Y') }} . Hecho por Darwin Ganán
    </footer>

    <!-- Bootstrap JS CDN (opcional para interactividad) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
