@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Crear Tratamiento</h1>
    
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('treatments.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nombre del Tratamiento:</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>
        <div class="mb-3">
            <label>Descripción (Opcional):</label>
            <textarea name="description" class="form-control">{{ old('description') }}</textarea>
        </div>
        <div class="mb-3">
            <label>Costo Base:</label>
            <input type="number" step="0.01" name="base_price" class="form-control" value="{{ old('base_price') }}" required>
        </div>
        <div class="mb-3">
            <label>Duración Estimada (minutos):</label>
            <input type="number" name="estimated_duration_minutes" class="form-control" value="{{ old('estimated_duration_minutes') }}">
        </div>
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="{{ route('treatments.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection