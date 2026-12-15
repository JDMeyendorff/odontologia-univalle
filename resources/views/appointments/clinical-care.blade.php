@extends('layouts.app')

@section('title', 'Registro de atención')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Registro de atención</h1>
            <p class="text-sm text-slate-500">
                Cita #{{ $appointment->id }} —
                {{ $appointment->patient->full_name }}
            </p>
        </div>

        <a href="{{ route('appointments.index', ['date' => $appointment->starts_at->toDateString()]) }}"
           class="rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-700 hover:bg-slate-100">
            Volver a agenda
        </a>
    </div>

    @if (session('success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <p class="font-semibold">Revisa los siguientes datos:</p>
            <ul class="mt-1 list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $cancelled = $appointment->status->code === 'cancelled';
    @endphp

    <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="mb-4 text-lg font-bold text-slate-900">Información de la cita</h2>

        <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <dt class="text-slate-500">Paciente</dt>
                <dd class="font-medium text-slate-900">{{ $appointment->patient->full_name }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Odontólogo</dt>
                <dd class="font-medium text-slate-900">
                    {{ $appointment->dentist->first_name }} {{ $appointment->dentist->last_name }}
                </dd>
            </div>
            <div>
                <dt class="text-slate-500">Fecha y hora</dt>
                <dd class="font-medium text-slate-900">
                    {{ $appointment->starts_at->format('d/m/Y H:i') }}
                </dd>
            </div>
            <div>
                <dt class="text-slate-500">Consultorio</dt>
                <dd class="font-medium text-slate-900">{{ $appointment->office->number }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Estado</dt>
                <dd class="font-medium text-slate-900">{{ $appointment->status->name }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Motivo</dt>
                <dd class="font-medium text-slate-900">{{ $appointment->reason }}</dd>
            </div>
        </dl>

        @if ($cancelled)
            <div class="mt-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                Esta cita está cancelada. El historial existente se puede consultar,
                pero no se permite registrar ni modificar la atención.
            </div>
        @endif
    </section>

    <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="mb-4 text-lg font-bold text-slate-900">Diagnóstico y notas clínicas</h2>

        @if ($appointment->clinicalRecord)
            <div class="mb-5 rounded-lg bg-slate-50 p-4 text-sm">
                <p class="font-semibold text-slate-700">Último registro</p>
                <p class="mt-1 text-xs text-slate-500">
                    {{ $appointment->clinicalRecord->recorded_at->format('d/m/Y H:i') }}
                </p>
            </div>
        @endif

        <form method="POST"
              action="{{ route('appointments.clinical-care.record.save', $appointment) }}"
              class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="diagnosis" class="mb-1 block text-sm font-medium text-slate-700">
                    Diagnóstico
                </label>
                <textarea id="diagnosis"
                          name="diagnosis"
                          rows="3"
                          {{ $cancelled ? 'disabled' : '' }}
                          class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-600">{{ old('diagnosis', $appointment->clinicalRecord?->diagnosis) }}</textarea>
            </div>

            <div>
                <label for="clinical_notes" class="mb-1 block text-sm font-medium text-slate-700">
                    Notas clínicas
                </label>
                <textarea id="clinical_notes"
                          name="clinical_notes"
                          rows="5"
                          {{ $cancelled ? 'disabled' : '' }}
                          class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-600">{{ old('clinical_notes', $appointment->clinicalRecord?->clinical_notes) }}</textarea>
            </div>

            @unless ($cancelled)
                <button type="submit"
                        class="rounded-lg bg-red-700 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">
                    Guardar registro clínico
                </button>
            @endunless
        </form>
    </section>

    <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="mb-4 text-lg font-bold text-slate-900">Tratamientos realizados</h2>

        @if ($appointment->treatments->isNotEmpty())
            <div class="mb-5 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-100 text-left text-xs font-semibold uppercase text-slate-600">
                        <tr>
                            <th class="px-3 py-3">Tratamiento</th>
                            <th class="px-3 py-3">Cantidad</th>
                            <th class="px-3 py-3">Precio unitario</th>
                            <th class="px-3 py-3">Subtotal</th>
                            <th class="px-3 py-3">Observaciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach ($appointment->treatments as $detail)
                            <tr>
                                <td class="px-3 py-3 font-medium text-slate-900">
                                    {{ $detail->treatment->name }}
                                </td>
                                <td class="px-3 py-3">{{ $detail->quantity }}</td>
                                <td class="px-3 py-3">
                                    ${{ number_format((float) $detail->unit_price_charged, 2, ',', '.') }}
                                </td>
                                <td class="px-3 py-3">
                                    ${{ number_format((float) $detail->quantity * (float) $detail->unit_price_charged, 2, ',', '.') }}
                                </td>
                                <td class="px-3 py-3">{{ $detail->observations ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-slate-50">
                            <td colspan="3" class="px-3 py-3 text-right font-bold text-slate-900">
                                Total de la atención
                            </td>
                            <td colspan="2" class="px-3 py-3 font-bold text-slate-900">
                                ${{ number_format((float) $total, 2, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @else
            <p class="mb-5 text-sm text-slate-500">
                Aún no se han registrado tratamientos para esta cita.
            </p>
        @endif

        @unless ($cancelled)
            <form method="POST"
                  action="{{ route('appointments.clinical-care.treatments.store', $appointment) }}"
                  class="grid grid-cols-1 gap-4 border-t border-slate-200 pt-5 sm:grid-cols-2">
                @csrf

                <div class="sm:col-span-2">
                    <h3 class="font-semibold text-slate-800">Añadir tratamiento</h3>
                </div>

                <div>
                    <label for="treatment_id" class="mb-1 block text-sm font-medium text-slate-700">
                        Tratamiento
                    </label>
                    <select id="treatment_id"
                            name="treatment_id"
                            required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="">Selecciona un tratamiento</option>
                        @foreach ($availableTreatments as $treatment)
                            <option value="{{ $treatment->id }}"
                                @selected(old('treatment_id') == $treatment->id)>
                                {{ $treatment->name }} — ${{ number_format((float) $treatment->base_price, 2, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="quantity" class="mb-1 block text-sm font-medium text-slate-700">
                        Cantidad
                    </label>
                    <input id="quantity"
                           name="quantity"
                           type="number"
                           min="0.01"
                           max="999999.99"
                           step="0.01"
                           value="{{ old('quantity', '1.00') }}"
                           required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>

                <div class="sm:col-span-2">
                    <label for="observations" class="mb-1 block text-sm font-medium text-slate-700">
                        Observaciones
                    </label>
                    <textarea id="observations"
                              name="observations"
                              rows="2"
                              class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('observations') }}</textarea>
                </div>

                <div class="sm:col-span-2">
                    <button type="submit"
                            @disabled($availableTreatments->isEmpty())
                            class="rounded-lg bg-red-700 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800 disabled:cursor-not-allowed disabled:opacity-50">
                        Añadir tratamiento
                    </button>
                    @if ($availableTreatments->isEmpty())
                        <p class="mt-2 text-xs text-amber-700">
                            No hay tratamientos activos en el catálogo.
                        </p>
                    @endif
                </div>
            </form>
        @endunless
    </section>
</div>
@endsection
