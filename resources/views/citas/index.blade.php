<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Taller</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Citas del Taller</h2>
            <a href="{{ route('citas.create') }}" class="btn btn-success">+ Nueva Cita</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card shadow">
            <div class="card-body">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Fecha</th>
                            <th>Cliente</th>
                            <th>Vehículo</th>
                            <th>Falla</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($citas as $cita)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($cita->fecha_cita)->format('d/m/Y h:i A') }}</td>
                            <td>{{ $cita->nombre_cliente }} <br><small>{{ $cita->telefono }}</small></td>
                            <td>{{ $cita->vehiculo }}</td>
                            <td>{{ $cita->falla_descripcion }}</td>
                            <td><span class="badge bg-warning text-dark">{{ $cita->estado }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>