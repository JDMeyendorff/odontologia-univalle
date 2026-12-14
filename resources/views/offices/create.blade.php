@extends('layouts.app')

@section('title', 'Registrar Consultorio')

@section('content')
<div class="mb-6">
    <a href="{{ route('offices.index') }}" class="text-sm font-medium text-red-700 hover:underline">
        ← Volver a consultorios
    </a>

    <h1 class="mt-3 text-2xl font-bold text-slate-900">Registrar consultorio</h1>
    <p class="text-sm text-slate-500">
        Registra un nuevo consultorio odontológico.
    </p>
</div>

<div class="max-w-2xl rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
    <form action="{{ route('offices.store') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label for="number" class="mb-1 block text-sm font-medium text-slate-700">
                Número o identificador *
            </label>
            <input id="number" name="number" type="text"
                   value="{{ old('number') }}" required maxlength="20"
                   placeholder="Ej. Consultorio 01"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-red-600 focus:outline-none focus:ring-2 focus:ring-red-100">
            @error('number')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="location" class="mb-1 block text-sm font-medium text-slate-700">
                Ubicación
            </label>
            <input id="location" name="location" type="text"
                   value="{{ old('location') }}" maxlength="120"
                   placeholder="Ej. Bloque A, segundo piso"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-red-600 focus:outline-none focus:ring-2 focus:ring-red-100">
            @error('location')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">
            <a href="{{ route('offices.index') }}"
               class="rounded-lg border border-slate-300 px-4 py-2 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Cancelar
            </a>

            <button type="submit"
                    class="rounded-lg bg-red-700 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">
                Guardar consultorio
            </button>
        </div>
    </form>
</div>
@endsection
