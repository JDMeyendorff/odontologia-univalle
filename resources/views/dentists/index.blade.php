<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Odontólogos</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-6xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Odontólogos</h1>
            <a href="{{ route('dentists.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                + Nuevo Odontólogo
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-200 text-gray-700">
                    <th class="p-3 border-b">Nombre</th>
                    <th class="p-3 border-b">Licencia</th>
                    <th class="p-3 border-b">Especialidades</th>
                    <th class="p-3 border-b">Teléfono</th>
                    <th class="p-3 border-b">Estado</th>
                    <th class="p-3 border-b">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dentists as $dentist)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3">{{ $dentist->first_name }} {{ $dentist->last_name }}</td>
                        <td class="p-3">{{ $dentist->professional_license }}</td>
                        <td class="p-3">
                            @forelse($dentist->specialties as $specialty)
                                <span class="bg-blue-100 text-blue-800 text-xs font-semibold mr-2 px-2.5 py-0.5 rounded">{{ $specialty->name }}</span>
                            @empty
                                <span class="text-gray-400 text-sm">Sin especialidad</span>
                            @endforelse
                        </td>
                        <td class="p-3">{{ $dentist->phone ?? '-' }}</td>
                        <td class="p-3">
                            @if($dentist->is_active)
                                <span class="text-green-600 font-bold">Activo</span>
                            @else
                                <span class="text-red-600 font-bold">Inactivo</span>
                            @endif
                        </td>
                        <td class="p-3">
                            <a href="{{ route('dentists.edit', $dentist) }}" class="text-blue-500 hover:underline">Editar</a>
                            @if($dentist->is_active)
                                <form action="{{ route('dentists.destroy', $dentist) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:underline ml-2" onclick="return confirm('¿Desactivar este odontólogo?')">Desactivar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-3 text-center text-gray-500">No hay odontólogos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>