@extends('layouts.app')

@section('title', 'Registrar Especialidad')

@section('content')
<div class="mb-6">
    <a href="{{ route('specialties.index') }}" class="text-sm font-medium text-red-700 hover:underline">
        ← Volver a especialidades
    </a>

    <h1 class="mt-3 text-2xl font-bold text-slate-900">Registrar especialidad</h1>
    <p class="text-sm text-slate-500">
        Registra una nueva especialidad odontológica.
    </p>
</div>

<div class="max-w-2xl rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
    <form action="{{ route('specialties.store') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label for="name" class="mb-1 block text-sm font-medium text-slate-700">
                Nombre de la especialidad *
            </label>
            <input id="name" name="name" type="text"
                   value="{{ old('name') }}" required maxlength="80"
                   placeholder="Ej. Ortodoncia"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-red-600 focus:outline-none focus:ring-2 focus:ring-red-100">
            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="description" class="mb-1 block text-sm font-medium text-slate-700">
                Descripción
            </label>
            <textarea id="description" name="description" rows="4" maxlength="255"
                      placeholder="Describe brevemente esta especialidad..."
                      class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-red-600 focus:outline-none focus:ring-2 focus:ring-red-100">{{ old('description') }}</textarea>
            @error('description')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">
            <a href="{{ route('specialties.index') }}"
               class="rounded-lg border border-slate-300 px-4 py-2 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Cancelar
            </a>

            <button type="submit"
                    class="rounded-lg bg-red-700 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">
                Guardar especialidad
            </button>
        </div>
    </form>
</div>
@endsection
