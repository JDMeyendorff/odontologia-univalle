@extends('layouts.app')

@section('title', 'Gestión de Odontólogos')

@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Odontólogos</h1>
        <p class="text-sm text-slate-500">
            Consulta y administración del personal odontológico.
        </p>
    </div>

    @if (auth()->user()->hasRole('admin', 'reception'))
        <a href="{{ route('dentists.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-red-700 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">
            + Nuevo Odontólogo
        </a>
    @endif
</div>

@if (session('success'))
    <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
        {{ session('error') }}
    </div>
@endif

<div class="overflow-x-auto rounded-lg border border-slate-200 bg-white shadow-sm">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-100 text-left text-xs font-semibold uppercase text-slate-600">
            <tr>
                <th class="px-4 py-3">Nombre completo</th>
                <th class="px-4 py-3">Licencia profesional</th>
                <th class="px-4 py-3">Especialidades</th>
                <th class="px-4 py-3">Teléfono</th>
                <th class="px-4 py-3">Estado</th>
                @if (auth()->user()->hasRole('admin', 'reception'))
                    <th class="px-4 py-3 text-right">Acciones</th>
                @endif
            </tr>
        </thead>

        <tbody class="divide-y divide-slate-200">
            @forelse ($dentists as $dentist)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-medium text-slate-900">
                        {{ $dentist->first_name }} {{ $dentist->last_name }}
                    </td>

                    <td class="px-4 py-3 text-slate-600">
                        {{ $dentist->professional_license }}
                    </td>

                    <td class="px-4 py-3">
                        <div class="flex flex-wrap gap-1">
                            @forelse ($dentist->specialties as $specialty)
                                <span class="inline-flex rounded-full bg-sky-100 px-2.5 py-0.5 text-xs font-semibold text-sky-800">
                                    {{ $specialty->name }}
                                </span>
                            @empty
                                <span class="text-xs text-slate-400">Sin especialidad</span>
                            @endforelse
                        </div>
                    </td>

                    <td class="px-4 py-3 text-slate-600">
                        {{ $dentist->phone ?: 'Sin teléfono' }}
                    </td>

                    <td class="px-4 py-3">
                        @if ($dentist->is_active)
                            <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">
                                Activo
                            </span>
                        @else
                            <span class="inline-flex rounded-full bg-slate-200 px-2.5 py-0.5 text-xs font-semibold text-slate-700">
                                Inactivo
                            </span>
                        @endif
                    </td>

                    @if (auth()->user()->hasRole('admin', 'reception'))
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route('dentists.edit', $dentist) }}"
                               class="font-medium text-amber-700 hover:underline">
                                Editar
                            </a>

                            @if ($dentist->is_active)
                                <form action="{{ route('dentists.destroy', $dentist) }}"
                                      method="POST"
                                      class="ml-2 inline"
                                      onsubmit="return confirm('¿Deseas desactivar este odontólogo? El historial se conservará.')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="font-medium text-red-700 hover:underline">
                                        Desactivar
                                    </button>
                                </form>
                            @endif
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->hasRole('admin', 'reception') ? 6 : 5 }}"
                        class="px-4 py-8 text-center text-slate-500">
                        No hay odontólogos registrados.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4 text-sm text-slate-500">
    Total de odontólogos: {{ $dentists->count() }}
</div>
@endsection
