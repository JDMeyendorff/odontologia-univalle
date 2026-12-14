@extends('layouts.app')

@section('title', 'Gestión de Pacientes')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Pacientes</h1>
        <p class="text-sm text-slate-500">Registro, consulta, edición y control de estado de pacientes.</p>
    </div>
    @auth
        @if (auth()->user()->hasRole('admin', 'reception'))
            <a href="{{ route('patients.create') }}"
            class="inline-flex items-center justify-center rounded-lg bg-red-700 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">
                + Nuevo Paciente
            </a>
        @endif
    @endauth
</div>

<form method="GET" action="{{ route('patients.index') }}" class="bg-white p-4 rounded-lg shadow-sm border border-slate-200 mb-6 flex flex-col sm:flex-row gap-3">
    <input type="text"
           name="search"
           value="{{ $search }}"
           placeholder="Buscar por documento o nombre..."
           class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-600">

    <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-600">
        <option value="all" @selected($status === 'all')>Todos los estados</option>
        <option value="active" @selected($status === 'active')>Activos</option>
        <option value="inactive" @selected($status === 'inactive')>Inactivos</option>
    </select>

    <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">
        Buscar
    </button>

    @if ($search !== '' || $status !== 'all')
        <a href="{{ route('patients.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-600 hover:bg-slate-100 text-center">
            Limpiar
        </a>
    @endif
</form>

<div class="bg-white rounded-lg shadow-sm border border-slate-200 overflow-x-auto">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-100 text-left text-xs font-semibold uppercase text-slate-600">
            <tr>
                <th class="px-4 py-3">Documento</th>
                <th class="px-4 py-3">Nombre Completo</th>
                <th class="px-4 py-3">Tipo</th>
                <th class="px-4 py-3">Contacto</th>
                <th class="px-4 py-3">Estado</th>
                <th class="px-4 py-3 text-right">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @php
                $types = ['student' => 'Estudiante', 'teacher' => 'Docente', 'external' => 'Externo'];
            @endphp

            @forelse ($patients as $patient)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-medium text-slate-900">
                        {{ $patient->document_type }} {{ $patient->document_number }}
                    </td>
                    <td class="px-4 py-3">{{ $patient->full_name }}</td>
                    <td class="px-4 py-3">{{ $types[$patient->patient_type] ?? $patient->patient_type }}</td>
                    <td class="px-4 py-3 text-slate-600">
                        <div>{{ $patient->phone ?: 'Sin teléfono' }}</div>
                        <div class="text-xs text-slate-400">{{ $patient->email ?: 'Sin correo' }}</div>
                    </td>
                    <td class="px-4 py-3">
                        @if ($patient->is_active)
                            <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">
                                Activo
                            </span>
                        @else
                            <span class="inline-flex rounded-full bg-slate-200 px-2.5 py-0.5 text-xs font-semibold text-slate-700">
                                Inactivo
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                        {{-- Consulta disponible para todos los roles autorizados --}}
                        <a href="{{ route('patients.show', $patient) }}"
                            class="text-sky-700 hover:underline font-medium">
                            Ver
                        </a>

                        {{-- Acciones de administración --}}
                        @if (auth()->user()->hasRole('admin', 'reception'))
                            <a href="{{ route('patients.edit', $patient) }}"
                                class="text-amber-700 hover:underline font-medium">
                                Editar
                            </a>

                            <form method="POST"
                                action="{{ route('patients.toggle-active', $patient) }}"
                                class="inline">
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="text-slate-700 hover:underline font-medium">
                                    {{ $patient->is_active ? 'Desactivar' : 'Activar' }}
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-slate-500">
                        No se encontraron pacientes registrados.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $patients->links() }}
</div>
@endsection