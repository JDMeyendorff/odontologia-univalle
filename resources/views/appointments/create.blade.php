@extends('layouts.app')

@section('title', 'Nueva Cita')

@section('content')
<div class="mb-6">
    <a href="{{ route('appointments.index') }}"
       class="text-sm font-medium text-teal-700 hover:underline">
        ← Volver a la agenda
    </a>

    <h1 class="mt-3 text-2xl font-bold text-slate-900">Programar nueva cita</h1>
    <p class="text-sm text-slate-500">
        Registra los datos y el horario de la cita odontológica.
    </p>
</div>

@if ($errors->any())
    <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
        <p class="mb-2 font-semibold">No fue posible programar la cita:</p>
        <ul class="list-inside list-disc space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST"
      action="{{ route('appointments.store') }}"
      class="max-w-3xl rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
    @csrf

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label for="patient_id" class="mb-1 block text-sm font-medium text-slate-700">
                Paciente <span class="text-red-600">*</span>
            </label>

            <select id="patient_id"
                    name="patient_id"
                    required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-600">
                <option value="">Selecciona un paciente</option>
                @foreach ($patients as $patient)
                    <option value="{{ $patient->id }}"
                        @selected(old('patient_id') == $patient->id)>
                        {{ $patient->full_name }} — {{ $patient->document_number }}
                    </option>
                @endforeach
            </select>

            @error('patient_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror

            @if ($patients->isEmpty())
                <p class="mt-1 text-sm text-amber-700">
                    No hay pacientes activos disponibles para programar citas.
                </p>
            @endif
        </div>

        <div>
            <label for="dentist_id" class="mb-1 block text-sm font-medium text-slate-700">
                Odontólogo <span class="text-red-600">*</span>
            </label>

            <select id="dentist_id"
                    name="dentist_id"
                    required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-600">
                <option value="">Selecciona un odontólogo</option>
                @foreach ($dentists as $dentist)
                    <option value="{{ $dentist->id }}"
                        @selected(old('dentist_id') == $dentist->id)>
                        {{ $dentist->first_name }} {{ $dentist->last_name }}
                    </option>
                @endforeach
            </select>

            @error('dentist_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror

            @if ($dentists->isEmpty())
                <p class="mt-1 text-sm text-amber-700">
                    No hay odontólogos activos disponibles.
                </p>
            @endif
        </div>

        <div>
            <label for="office_id" class="mb-1 block text-sm font-medium text-slate-700">
                Consultorio <span class="text-red-600">*</span>
            </label>

            <select id="office_id"
                    name="office_id"
                    required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-600">
                <option value="">Selecciona un consultorio</option>
                @foreach ($offices as $office)
                    <option value="{{ $office->id }}"
                        @selected(old('office_id') == $office->id)>
                        Consultorio {{ $office->number }}
                    </option>
                @endforeach
            </select>

            @error('office_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror

            @if ($offices->isEmpty())
                <p class="mt-1 text-sm text-amber-700">
                    No hay consultorios activos disponibles.
                </p>
            @endif
        </div>

        <div>
            <label for="starts_at" class="mb-1 block text-sm font-medium text-slate-700">
                Fecha y hora de inicio <span class="text-red-600">*</span>
            </label>

            <input type="datetime-local"
                   id="starts_at"
                   name="starts_at"
                   value="{{ old('starts_at') }}"
                   required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-600">

            @error('starts_at')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="ends_at" class="mb-1 block text-sm font-medium text-slate-700">
                Fecha y hora de finalización <span class="text-red-600">*</span>
            </label>

            <input type="datetime-local"
                   id="ends_at"
                   name="ends_at"
                   value="{{ old('ends_at') }}"
                   required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-600">

            @error('ends_at')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="reason" class="mb-1 block text-sm font-medium text-slate-700">
                Motivo de la cita
            </label>

            <textarea id="reason"
                      name="reason"
                      rows="3"
                      maxlength="1000"
                      class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-600"
                      placeholder="Describe brevemente el motivo de la consulta...">{{ old('reason') }}</textarea>

            @error('reason')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="mt-6 flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">
        <a href="{{ route('appointments.index') }}"
           class="rounded-lg border border-slate-300 px-5 py-2 text-center text-sm font-medium text-slate-700 hover:bg-slate-100">
            Cancelar
        </a>

        <button type="submit"
                @disabled($patients->isEmpty() || $dentists->isEmpty() || $offices->isEmpty())
                class="rounded-lg bg-teal-700 px-5 py-2 text-sm font-semibold text-white hover:bg-teal-800 disabled:cursor-not-allowed disabled:opacity-50">
            Programar cita
        </button>
    </div>
</form>
@endsection
