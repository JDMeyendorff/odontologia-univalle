<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Tratamiento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h1>Editar Tratamiento</h1>
        
        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('treatments.update', $treatment) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label>Nombre del Tratamiento:</label>
                <input type="text" name="name" class="form-control" value="{{ $treatment->name }}" required>
            </div>
            <div class="mb-3">
                <label>Descripción:</label>
                <textarea name="description" class="form-control">{{ $treatment->description }}</textarea>
            </div>
            <div class="mb-3">
                <label>Costo Base:</label>
                <input type="number" step="0.01" name="base_price" class="form-control" value="{{ $treatment->base_price }}" required>
            </div>
            <div class="mb-3">
                <label>Duración Estimada (minutos):</label>
                <input type="number" name="estimated_duration_minutes" class="form-control" value="{{ $treatment->estimated_duration_minutes }}">
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" name="is_active" class="form-check-input" value="1" {{ $treatment->is_active ? 'checked' : '' }}>
                <label class="form-check-label">Tratamiento Activo</label>
            </div>
            <button type="submit" class="btn btn-success">Actualizar</button>
            <a href="{{ route('treatments.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</body>
</html>