<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Especialidades</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Especialidades</h1>
            <a href="{{ route('specialties.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                + Nueva Especialidad
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-200 text-gray-700">
                    <th class="p-3 border-b">ID</th>
                    <th class="p-3 border-b">Nombre</th>
                    <th class="p-3 border-b">Descripción</th>
                    <th class="p-3 border-b">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($specialties as $specialty)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3">{{ $specialty->id }}</td>
                        <td class="p-3">{{ $specialty->name }}</td>
                        <td class="p-3">{{ $specialty->description ?? 'Sin descripción' }}</td>
                        <td class="p-3">
                            <a href="{{ route('specialties.edit', $specialty) }}" class="text-blue-500 hover:underline">Editar</a>
                            <form action="{{ route('specialties.destroy', $specialty) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline ml-2" onclick="return confirm('¿Seguro que deseas eliminar?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-3 text-center text-gray-500">No hay especialidades registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>