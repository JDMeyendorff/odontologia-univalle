<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tratamientos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h1>Listado de Tratamientos</h1>
        <a href="{{ route('treatments.create') }}" class="btn btn-primary mb-3">Crear Tratamiento</a>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Costo Base</th>
                    <th>Duración (min)</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($treatments as $treatment)
                <tr>
                    <td>{{ $treatment->name }}</td>
                    <td>${{ number_format($treatment->base_price, 2) }}</td>
                    <td>{{ $treatment->estimated_duration_minutes ?? 'N/A' }}</td>
                    <td>
                        @if($treatment->is_active)
                            <span class="text-success">Activo</span>
                        @else
                            <span class="text-danger">Inactivo</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('treatments.edit', $treatment) }}" class="btn btn-sm btn-warning">Editar</a>
                        <form action="{{ route('treatments.destroy', $treatment) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Desactivar tratamiento?')">Desactivar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>