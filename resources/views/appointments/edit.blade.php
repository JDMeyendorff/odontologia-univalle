@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Reprogramar cita</h1>
                <p class="mt-1 text-sm text-gray-600">
                    Modifica la fecha y el horario de la cita.
                </p>
            </div>

            <a href="{{ route('appointments.index', ['date' => $appointment->starts_at->toDateString()]) }}"
               class="text-sm font-medium text-gray-600 hover:text-gray-900">
                Volver a la agenda
            </a>
        </div>

        @if ($errors->any())
            <div class="rounded-md border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="font-semibold">No fue posible reprogramar la cita:</p>
                <ul class="mt-2 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-gray-900">Información de la cita</h2>

            <dl class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Paciente</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        {{ $appointment->patient->full_name }}
                    </dd>
                    <dd class="text-xs text-gray-500">
                        Documento: {{ $appointment->patient->document_number }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Odontólogo</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        {{ $appointment->dentist->first_name }}
                        {{ $appointment->dentist->last_name }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Consultorio</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        {{ $appointment->office->number }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Motivo</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        {{ $appointment->reason ?: 'No especificado' }}
                    </dd>
                </div>
            </dl>
        </section>

        <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <form action="{{ route('appointments.reschedule', $appointment) }}"
                  method="POST"
                  class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="starts_at" class="block text-sm font-medium text-gray-700">
                        Nueva fecha y hora de inicio
                    </label>
                    <input
                        type="datetime-local"
                        name="starts_at"
                        id="starts_at"
                        value="{{ old('starts_at', $appointment->starts_at->format('Y-m-d\TH:i')) }}"
                        required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                    @error('starts_at')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="ends_at" class="block text-sm font-medium text-gray-700">
                        Nueva fecha y hora de finalización
                    </label>
                    <input
                        type="datetime-local"
                        name="ends_at"
                        id="ends_at"
                        value="{{ old('ends_at', $appointment->ends_at->format('Y-m-d\TH:i')) }}"
                        required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                    @error('ends_at')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-gray-200 pt-5">
                    <a href="{{ route('appointments.index', ['date' => $appointment->starts_at->toDateString()]) }}"
                       class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                        Guardar reprogramación
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection