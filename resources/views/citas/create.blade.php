<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agendar Cita - Mecánica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2>Agendar Cita en el Taller</h2>
        <div class="card shadow p-4 mt-3">
            <form action="{{ route('citas.store') }}" method="POST">
                @csrf <div class="mb-3">
                    <label>Nombre del Cliente</label>
                    <input type="text" name="nombre_cliente" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Teléfono</label>
                    <input type="text" name="telefono" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Vehículo (Marca, Modelo y Año)</label>
                    <input type="text" name="vehiculo" class="form-control" placeholder="Ej. Nissan Frontier 2015" required>
                </div>
                <div class="mb-3">
                    <label>Fecha y Hora de Recepción</label>
                    <input type="datetime-local" name="fecha_cita" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Descripción del Problema</label>
                    <textarea name="falla_descripcion" class="form-control" rows="3" required></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Agendar Vehículo</button>
                <a href="{{ route('citas.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</body>
</html>