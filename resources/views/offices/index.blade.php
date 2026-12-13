@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Listado de Consultorios</h1>
    <a href="{{ route('offices.create') }}" class="btn btn-primary mb-3">Crear Consultorio</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Número</th>
                <th>Ubicación</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($offices as $office)
            <tr>
                <td>{{ $office->number }}</td>
                <td>{{ $office->location ?? 'N/A' }}</td>
                <td>
                    @if($office->is_active)
                        <span class="text-success">Activo</span>
                    @else
                        <span class="text-danger">Inactivo</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('offices.edit', $office) }}" class="btn btn-sm btn-warning">Editar</a>
                    <form action="{{ route('offices.destroy', $office) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Desactivar consultorio?')">Desactivar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection