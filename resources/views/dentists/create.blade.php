@extends('layouts.app')

@section('title', 'Registrar Odontólogo')

@section('content')
<div class="mb-6">
    <a href="{{ route('dentists.index') }}" class="text-sm font-medium text-red-700 hover:underline">
        ← Volver a odontólogos
    </a>

    <h1 class="mt-3 text-2xl font-bold text-slate-900">Registrar odontólogo</h1>
    <p class="text-sm text-slate-500">Completa los datos personales y profesionales.</p>
</div>

<div class="max-w-3xl rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
    <form action="{{ route('dentists.store') }}" method="POST" class="space-y-5">
        @csrf

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label for="first_name" class="mb-1 block text-sm font-medium text-slate-700">
                    Nombres *
                </label>
                <input id="first_name" name="first_name" type="text"
                       value="{{ old('first_name') }}" required maxlength="80"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-red-600 focus:outline-none focus:ring-2 focus:ring-red-100">
                @error('first_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="last_name" class="mb-1 block text-sm font-medium text-slate-700">
                    Apellidos *
                </label>
                <input id="last_name" name="last_name" type="text"
                       value="{{ old('last_name') }}" required maxlength="80"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-red-600 focus:outline-none focus:ring-2 focus:ring-red-100">
                @error('last_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="professional_license" class="mb-1 block text-sm font-medium text-slate-700">
                    Licencia profesional *
                </label>
                <input id="professional_license" name="professional_license" type="text"
                       value="{{ old('professional_license') }}" required maxlength="60"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-red-600 focus:outline-none focus:ring-2 focus:ring-red-100">
                @error('professional_license')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone" class="mb-1 block text-sm font-medium text-slate-700">
                    Teléfono
                </label>
                <input id="phone" name="phone" type="text"
                       value="{{ old('phone') }}" maxlength="30"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-red-600 focus:outline-none focus:ring-2 focus:ring-red-100">
                @error('phone')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="mb-1 block text-sm font-medium text-slate-700">
                    Correo electrónico
                </label>
                <input id="email" name="email" type="email"
                       value="{{ old('email') }}" maxlength="150"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-red-600 focus:outline-none focus:ring-2 focus:ring-red-100">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="hire_date" class="mb-1 block text-sm font-medium text-slate-700">
                    Fecha de contratación
                </label>
                <input id="hire_date" name="hire_date" type="date"
                       value="{{ old('hire_date') }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-red-600 focus:outline-none focus:ring-2 focus:ring-red-100">
                @error('hire_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="specialties" class="mb-1 block text-sm font-medium text-slate-700">
                Especialidades
            </label>
            <select id="specialties" name="specialties[]" multiple
                    class="min-h-32 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-red-600 focus:outline-none focus:ring-2 focus:ring-red-100">
                @foreach ($specialties as $specialty)
                    <option value="{{ $specialty->id }}"
                        @selected(in_array($specialty->id, old('specialties', [])))>
                        {{ $specialty->name }}
                    </option>
                @endforeach
            </select>
            <p class="mt-1 text-xs text-slate-500">
                Puedes seleccionar varias especialidades manteniendo presionada la tecla Ctrl (Windows/Linux) o Cmd (Mac).
            </p>
            @error('specialties')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
            @error('specialties.*')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        @if ($specialties->isEmpty())
            <p class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                Todavía no hay especialidades registradas. Puedes registrar el odontólogo y asignarlas posteriormente.
            </p>
        @endif

        <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">
            <a href="{{ route('dentists.index') }}"
               class="rounded-lg border border-slate-300 px-4 py-2 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Cancelar
            </a>

            <button type="submit"
                    class="rounded-lg bg-red-700 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">
                Guardar odontólogo
            </button>
        </div>
    </form>
</div>
@endsection
