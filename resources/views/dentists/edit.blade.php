<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Odontólogo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-6">Editar Odontólogo</h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('dentists.update', $dentist) }}" method="POST">
            @csrf
            @method('PATCH')
            
            <div class="grid grid-cols-2 gap-4">
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Nombres:</label>
                    <input type="text" name="first_name" value="{{ old('first_name', $dentist->first_name) }}" class="w-full p-2 border rounded" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Apellidos:</label>
                    <input type="text" name="last_name" value="{{ old('last_name', $dentist->last_name) }}" class="w-full p-2 border rounded" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Registro Profesional / Licencia:</label>
                <input type="text" name="professional_license" value="{{ old('professional_license', $dentist->professional_license) }}" class="w-full p-2 border rounded" required>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Teléfono:</label>
                    <input type="text" name="phone" value="{{ old('phone', $dentist->phone) }}" class="w-full p-2 border rounded">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Email:</label>
                    <input type="email" name="email" value="{{ old('email', $dentist->email) }}" class="w-full p-2 border rounded">
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Fecha de Ingreso:</label>
                <input type="date" name="hire_date" value="{{ old('hire_date', $dentist->hire_date ? $dentist->hire_date->format('Y-m-d') : '') }}" class="w-full p-2 border rounded">
            </div>

            <div class="mb-4">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="is_active" value="1" class="form-checkbox h-5 w-5 text-green-600" {{ $dentist->is_active ? 'checked' : '' }}>
                    <span class="ml-2 text-gray-700 font-bold">Odontólogo Activo</span>
                </label>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Especialidades:</label>
                <div class="grid grid-cols-2 gap-2">
                    @foreach($specialties as $specialty)
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="specialties[]" value="{{ $specialty->id }}" 
                                class="form-checkbox h-5 w-5 text-blue-600"
                                {{ in_array($specialty->id, $dentistSpecialties) ? 'checked' : '' }}>
                            <span class="ml-2 text-gray-700">{{ $specialty->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end">
                <a href="{{ route('dentists.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded mr-2">Cancelar</a>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Actualizar Odontólogo</button>
            </div>
        </form>
    </div>
</body>
</html>