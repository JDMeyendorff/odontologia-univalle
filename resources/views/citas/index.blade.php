<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recepción - Citas del Día</title>
</head>
<body>
    <h1>Citas del Día ({{ $fechaFiltro }})</h1>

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

    <div style="margin-bottom: 12px;">
        <a href="{{ route('citas.create') }}">Nueva cita</a>
    </div>

    <form action="{{ route('citas.index') }}" method="GET" style="margin-bottom: 16px;">
        <label for="fecha">Fecha:</label>
        <input type="date" name="fecha" id="fecha" value="{{ request('fecha', $fechaFiltro) }}">

        <label for="id_odontologo">Odontólogo:</label>
        <select name="id_odontologo" id="id_odontologo">
            <option value="">Todos</option>
            @foreach ($odontologos as $odontologo)
                <option value="{{ $odontologo->id_odontologo }}" @selected((string) request('id_odontologo') === (string) $odontologo->id_odontologo)>
                    {{ $odontologo->nombre }}
                </option>
            @endforeach
        </select>

        <label for="numero_consultorio">Consultorio:</label>
        <select name="numero_consultorio" id="numero_consultorio">
            <option value="">Todos</option>
            @foreach ($consultorios as $consultorio)
                <option value="{{ $consultorio->numero }}" @selected((string) request('numero_consultorio') === (string) $consultorio->numero)>
                    Consultorio {{ $consultorio->numero }}
                </option>
            @endforeach
        </select>

        <label for="id_estado">Estado:</label>
        <select name="id_estado" id="id_estado">
            <option value="">Todos</option>
            @foreach ($estados as $estado)
                <option value="{{ $estado->id_estado }}" @selected((string) request('id_estado') === (string) $estado->id_estado)>
                    {{ $estado->nombre }}
                </option>
            @endforeach
        </select>

        <button type="submit">Filtrar</button>
        <a href="{{ route('citas.index') }}">Hoy / Limpiar</a>
    </form>

    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th>Hora inicio / fin</th>
                <th>Paciente</th>
                <th>Odontólogo</th>
                <th>Consultorio</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($citas as $cita)
                @php
                    $esProgramada = str_contains(strtolower($cita->estado->nombre ?? ''), 'program');
                @endphp
                <tr>
                    <td>
                        {{ substr($cita->hora, 0, 5) }}
                        @if ($cita->hora_fin)
                            - {{ substr($cita->hora_fin, 0, 5) }}
                        @else
                            - <em>Sin hora fin</em>
                        @endif
                    </td>
                    <td>{{ $cita->paciente->nombre ?? $cita->id_paciente }}</td>
                    <td>{{ $cita->odontologo->nombre ?? $cita->id_odontologo }}</td>
                    <td>{{ $cita->numero_consultorio }}</td>
                    <td>{{ $cita->estado->nombre ?? $cita->id_estado }}</td>
                    <td>
                        @if ($esProgramada)
                            <a href="{{ route('citas.edit-reprogramar', $cita->codigo_cita) }}">Reprogramar</a>

                            <form action="{{ route('citas.cancelar', $cita->codigo_cita) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" onclick="return confirm('¿Cancelar esta cita?')">Cancelar</button>
                            </form>
                        @else
                            <span>—</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No hay citas para los filtros seleccionados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>