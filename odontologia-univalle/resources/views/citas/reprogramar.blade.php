<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reprogramar Cita</title>
</head>
<body>
    <h1>Reprogramar Cita #{{ $cita->codigo_cita }}</h1>
    <a href="{{ route('citas.index') }}">Volver al listado</a>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('citas.reprogramar', $cita->codigo_cita) }}" method="POST">
        @csrf
        @method('PATCH')

        <div>
            <label for="fecha">Nueva fecha</label>
            <input type="date" name="fecha" id="fecha" value="{{ old('fecha', $cita->fecha->format('Y-m-d')) }}" required>
        </div>

        <div>
            <label for="hora">Nueva hora</label>
            <input type="text" name="hora" id="hora" maxlength="8" value="{{ old('hora', $cita->hora) }}" required>
        </div>

        <div>
            <label for="id_odontologo">Odontólogo</label>
            <select name="id_odontologo" id="id_odontologo">
                @foreach ($odontologos as $odontologo)
                    <option value="{{ $odontologo->id_odontologo }}" @selected(old('id_odontologo', $cita->id_odontologo) == $odontologo->id_odontologo)>
                        {{ $odontologo->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="numero_consultorio">Consultorio</label>
            <select name="numero_consultorio" id="numero_consultorio">
                @foreach ($consultorios as $consultorio)
                    <option value="{{ $consultorio->numero }}" @selected(old('numero_consultorio', $cita->numero_consultorio) == $consultorio->numero)>
                        Consultorio {{ $consultorio->numero }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="id_estado">Estado</label>
            <select name="id_estado" id="id_estado">
                @foreach ($estados as $estado)
                    <option value="{{ $estado->id_estado }}" @selected(old('id_estado', $cita->id_estado) == $estado->id_estado)>
                        {{ $estado->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit">Guardar reprogramación</button>
    </form>
</body>
</html>