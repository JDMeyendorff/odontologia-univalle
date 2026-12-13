<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Cita</title>
</head>
<body>
    <h1>Crear Cita</h1>
    <a href="{{ route('citas.index') }}">Volver al listado</a>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('citas.store') }}" method="POST">
        @csrf

        

        <div>
            <label for="id_paciente">Paciente (escribe ID o nombre para buscar)</label>
            <input
                type="number"
                list="lista-pacientes"
                name="id_paciente"
                id="id_paciente"
                value="{{ old('id_paciente') }}"
                placeholder="Ej. 101"
                required
            >
            <datalist id="lista-pacientes">
                @foreach ($pacientes as $paciente)
                    <option value="{{ $paciente->id_paciente }}" label="{{ $paciente->nombre }} (ID: {{ $paciente->id_paciente }})"></option>
                @endforeach
            </datalist>
        </div>

        <div>
            <label for="fecha">Fecha</label>
            <input type="date" name="fecha" id="fecha" value="{{ old('fecha') }}" required>
        </div>

        <div>
            <label for="hora">Hora</label>
            <input type="time" name="hora" id="hora" value="{{ old('hora') }}" required>
        </div>

        <div>
            <label for="id_odontologo">Odontólogo</label>
            <select name="id_odontologo" id="id_odontologo" required>
                <option value="">Seleccione...</option>
                @foreach ($odontologos as $odontologo)
                    <option value="{{ $odontologo->id_odontologo }}" @selected(old('id_odontologo') == $odontologo->id_odontologo)>
                        {{ $odontologo->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="numero_consultorio">Consultorio</label>
            <select name="numero_consultorio" id="numero_consultorio" required>
                <option value="">Seleccione...</option>
                @foreach ($consultorios as $consultorio)
                    <option value="{{ $consultorio->numero }}" @selected(old('numero_consultorio') == $consultorio->numero)>
                        Consultorio {{ $consultorio->numero }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="id_estado">Estado</label>
            <select name="id_estado" id="id_estado" required>
                <option value="">Seleccione...</option>
                @foreach ($estados as $estado)
                    <option value="{{ $estado->id_estado }}" @selected(old('id_estado') == $estado->id_estado)>
                        {{ $estado->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="costo_total">Costo total (opcional si se calcula por tratamientos)</label>
            <input type="number" step="0.01" name="costo_total" id="costo_total" value="{{ old('costo_total') }}">
        </div>

        <button type="submit">Guardar cita</button>
    </form>
</body>
</html>