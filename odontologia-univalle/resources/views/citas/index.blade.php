<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Citas Odontológicas</title>
</head>
<body>
    <h1>Citas</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <a href="{{ route('citas.create') }}">Nueva cita</a>

    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th>Código</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Paciente</th>
                <th>Odontólogo</th>
                <th>Consultorio</th>
                <th>Estado</th>
                <th>Costo total</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($citas as $cita)
                <tr>
                    <td>{{ $cita->codigo_cita }}</td>
                    <td>{{ $cita->fecha->format('Y-m-d') }}</td>
                    <td>{{ $cita->hora }}</td>
                    <td>{{ $cita->paciente->nombre ?? $cita->id_paciente }}</td>
                    <td>{{ $cita->odontologo->nombre ?? $cita->id_odontologo }}</td>
                    <td>{{ $cita->numero_consultorio }}</td>
                    <td>{{ $cita->estado->nombre ?? $cita->id_estado }}</td>
                    <td>{{ $cita->costo_total }}</td>
                    <td>
                        <a href="{{ route('citas.edit-reprogramar', $cita->codigo_cita) }}">Reprogramar</a>

                        <form action="{{ route('citas.cancelar', $cita->codigo_cita) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" onclick="return confirm('¿Cancelar esta cita?')">Cancelar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">No hay citas registradas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>