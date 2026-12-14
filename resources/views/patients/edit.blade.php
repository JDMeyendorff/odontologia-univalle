@extends('layouts.app')

@section('title', 'Editar Paciente')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-sm border border-slate-200">
    <h1 class="text-xl font-bold text-slate-900 mb-4">Editar Paciente: {{ $patient->full_name }}</h1>

    <form method="POST" action="{{ route('patients.update', $patient) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Tipo de Documento *</label>
                <select name="document_type" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @foreach (['CC' => 'Cédula de Ciudadanía (CC)', 'TI' => 'Tarjeta de Identidad (TI)', 'CE' => 'Cédula de Extranjería (CE)', 'PAS' => 'Pasaporte (PAS)'] as $code => $label)
                        <option value="{{ $code }}" @selected(old('document_type', $patient->document_type) === $code)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('document_type') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Número de Documento *</label>
                <input type="text" name="document_number" value="{{ old('document_number', $patient->document_number) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('document_number') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nombres *</label>
                <input type="text" name="first_name" value="{{ old('first_name', $patient->first_name) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('first_name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Apellidos *</label>
                <input type="text" name="last_name" value="{{ old('last_name', $patient->last_name) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('last_name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Tipo de Paciente *</label>
                <select name="patient_type" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="student" @selected(old('patient_type', $patient->patient_type) === 'student')>Estudiante</option>
                    <option value="teacher" @selected(old('patient_type', $patient->patient_type) === 'teacher')>Docente</option>
                    <option value="external" @selected(old('patient_type', $patient->patient_type) === 'external')>Externo</option>
                </select>
                @error('patient_type') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Género</label>
                <select name="gender" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">No especifica</option>
                    <option value="M" @selected(old('gender', $patient->gender) === 'M')>Masculino</option>
                    <option value="F" @selected(old('gender', $patient->gender) === 'F')>Femenino</option>
                    <option value="Otro" @selected(old('gender', $patient->gender) === 'Otro')>Otro</option>
                </select>
                @error('gender') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Fecha de Nacimiento</label>
                <input type="date" name="birth_date" value="{{ old('birth_date', optional($patient->birth_date)->format('Y-m-d')) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('birth_date') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Correo Electrónico</label>
                <input type="email" name="email" value="{{ old('email', $patient->email) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Teléfono</label>
                <input type="text" name="phone" value="{{ old('phone', $patient->phone) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('phone') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Dirección</label>
            <input type="text" name="address" value="{{ old('address', $patient->address) }}"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @error('address') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-slate-200">
            <a href="{{ route('patients.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-700 hover:bg-slate-100">
                Cancelar
            </a>
            <button type="submit" class="rounded-lg bg-red-700 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">
                Actualizar Paciente
            </button>
        </div>
    </form>
</div>
@endsection