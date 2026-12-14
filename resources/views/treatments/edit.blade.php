@extends('layouts.app')

@section('title', 'Editar Tratamiento')

@section('content')
<div class="mb-6">
    <a href="{{ route('treatments.index') }}" class="text-sm font-medium text-red-700 hover:underline">
        ← Volver a tratamientos
    </a>

    <h1 class="mt-3 text-2xl font-bold text-slate-900">Editar tratamiento</h1>
    <p class="text-sm text-slate-500">
        Actualiza la información, el precio y el estado del tratamiento.
    </p>
</div>

<div class="max-w-2xl rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
    <form action="{{ route('treatments.update', $treatment) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="mb-1 block text-sm font-medium text-slate-700">
                Nombre del tratamiento *
            </label>
            <input id="name" name="name" type="text"
                   value="{{ old('name', $treatment->name) }}" required maxlength="100"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-red-600 focus:outline-none focus:ring-2 focus:ring-red-100">
            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="description" class="mb-1 block text-sm font-medium text-slate-700">
                Descripción
            </label>
            <textarea id="description" name="description" rows="4"
                      class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-red-600 focus:outline-none focus:ring-2 focus:ring-red-100">{{ old('description', $treatment->description) }}</textarea>
            @error('description')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="base_price" class="mb-1 block text-sm font-medium text-slate-700">
                Precio base (COP) *
            </label>
            <input id="base_price" name="base_price" type="number"
                   value="{{ old('base_price', $treatment->base_price) }}" required
                   min="0" max="9999999999.99" step="0.01"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-red-600 focus:outline-none focus:ring-2 focus:ring-red-100">
            @error('base_price')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="estimated_duration_minutes" class="mb-1 block text-sm font-medium text-slate-700">
                Duración estimada (minutos)
            </label>
            <input id="estimated_duration_minutes" name="estimated_duration_minutes" type="number"
                   value="{{ old('estimated_duration_minutes', $treatment->estimated_duration_minutes) }}"
                   min="1" max="65535" step="1"
                   placeholder="Ej. 30"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-red-600 focus:outline-none focus:ring-2 focus:ring-red-100">
            @error('estimated_duration_minutes')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="border-t border-slate-200 pt-5">
            <label class="flex items-center gap-3 text-sm font-medium text-slate-700">
                <input type="checkbox" name="is_active" value="1"
                       @checked(old('is_active', $treatment->is_active))
                       class="h-4 w-4 rounded border-slate-300 text-red-700 focus:ring-red-600">
                Tratamiento activo
            </label>
            @error('is_active')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">
            <a href="{{ route('treatments.index') }}"
               class="rounded-lg border border-slate-300 px-4 py-2 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Cancelar
            </a>

            <button type="submit"
                    class="rounded-lg bg-red-700 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">
                Actualizar tratamiento
            </button>
        </div>
    </form>
</div>
@endsection
