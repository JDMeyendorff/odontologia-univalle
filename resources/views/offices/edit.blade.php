<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Consultorio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h1>Editar Consultorio</h1>
        
        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('offices.update', $office) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label>Número de Consultorio:</label>
                <input type="text" name="number" class="form-control" value="{{ $office->number }}" required>
            </div>
            <div class="mb-3">
                <label>Ubicación:</label>
                <input type="text" name="location" class="form-control" value="{{ $office->location }}">
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" name="is_active" class="form-check-input" value="1" {{ $office->is_active ? 'checked' : '' }}>
                <label class="form-check-label">Consultorio Activo</label>
            </div>
            <button type="submit" class="btn btn-success">Actualizar</button>
            <a href="{{ route('offices.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</body>
</html>