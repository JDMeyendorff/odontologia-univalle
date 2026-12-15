@extends('layouts.app')

@section('title', 'Detalle del Paciente')

@section('content')
@php
    $types = ['student' => 'Estudiante', 'teacher' => 'Docente', 'external' => 'Externo'];
@endphp

<div class="max-w-3xl mx-auto space-y-6">
    <div class="bg-white p-6 rounded-lg shadow-sm border border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-xl font-bold text-slate-900">{{ $patient->full_name }}</h1>
            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $patient->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                {{ $patient->is_active ? 'Activo' : 'Inactivo' }}
            </span>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <dt class="text-slate-500">Documento</dt>
                <dd class="font-medium text-slate-900">{{ $patient->document_type }} {{ $patient->document_number }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Tipo de Paciente</dt>
                <dd class="font-medium text-slate-900">{{ $types[$patient->patient_type] ?? $patient->patient_type }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Género</dt>
                <dd class="font-medium text-slate-900">{{ $patient->gender ?: 'No especifica' }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Fecha de Nacimiento</dt>
                <dd class="font-medium text-slate-900">{{ optional($patient->birth_date)->format('Y-m-d') ?: 'No registrada' }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Teléfono</dt>
                <dd class="font-medium text-slate-900">{{ $patient->phone ?: 'No registrado' }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Correo Electrónico</dt>
                <dd class="font-medium text-slate-900">{{ $patient->email ?: 'No registrado' }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-slate-500">Dirección</dt>
                <dd class="font-medium text-slate-900">{{ $patient->address ?: 'No registrada' }}</dd>
            </div>
        </dl>

        <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-slate-200">
            <a href="{{ route('patients.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-700 hover:bg-slate-100">
                Volver
            </a>
            @if (auth()->user()->hasRole('admin', 'reception'))
                <a href="{{ route('patients.edit', $patient) }}" class="rounded-lg bg-amber-600 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-700">
                    Editar
                </a>
            @endif
        </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-sm border border-slate-200">
        <h2 class="text-lg font-bold text-slate-900 mb-3">Historial de Citas ({{ $patient->appointments->count() }})</h2>
        @if ($patient->appointments->isEmpty())
            <p class="text-sm text-slate-500">Este paciente aún no tiene citas registradas.</p>
        @else
            <ul class="divide-y divide-slate-200 text-sm">
                @foreach ($patient->appointments as $appointment)
                    <li class="py-3 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <span class="font-medium">
                                Cita #{{ $appointment->id }} —
                                {{ $appointment->starts_at->format('d/m/Y H:i') }}
                            </span>
                            <span class="ml-2 text-slate-500">
                                {{ $appointment->status->name ?? 'Sin estado' }}
                            </span>
                        </div>

                        @if (auth()->user()->hasRole('dentist'))
                            <a href="{{ route('appointments.clinical-care.show', $appointment) }}"
                                class="font-medium text-red-700 hover:underline">
                                {{ $appointment->clinicalRecord || $appointment->status->code === 'cancelled'
                                    ? 'Ver historial'
                                    : 'Registrar atención' }}
                            </a>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
@endsection