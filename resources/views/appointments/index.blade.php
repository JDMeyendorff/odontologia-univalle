@extends('layouts.app')

@section('title', 'Agenda de Citas')

@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Agenda de citas</h1>
        <p class="text-sm text-slate-500">
            Consulta y administración de las citas odontológicas.
        </p>
    </div>

    @if (auth()->user()->hasRole('admin', 'reception'))
        <a href="{{ route('appointments.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-red-700 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">
            + Nueva cita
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

<form method="GET"
      action="{{ route('appointments.index') }}"
      class="mb-6 rounded-lg border border-slate-200 bg-white p-4 shadow-sm">

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div>
            <label for="date" class="mb-1 block text-sm font-medium text-slate-700">
                Fecha
            </label>
            <input type="date"
                   id="date"
                   name="date"
                   value="{{ $date }}"
                   required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-600">
        </div>

        <div>
            <label for="dentist_id" class="mb-1 block text-sm font-medium text-slate-700">
                Odontólogo
            </label>
            <select id="dentist_id"
                    name="dentist_id"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-600">
                <option value="">Todos los odontólogos</option>
                @foreach ($dentists as $dentist)
                    <option value="{{ $dentist->id }}"
                        @selected((string) request('dentist_id') === (string) $dentist->id)>
                        {{ $dentist->first_name }} {{ $dentist->last_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="office_id" class="mb-1 block text-sm font-medium text-slate-700">
                Consultorio
            </label>
            <select id="office_id"
                    name="office_id"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-600">
                <option value="">Todos los consultorios</option>
                @foreach ($offices as $office)
                    <option value="{{ $office->id }}"
                        @selected((string) request('office_id') === (string) $office->id)>
                        Consultorio {{ $office->number }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="status_id" class="mb-1 block text-sm font-medium text-slate-700">
                Estado
            </label>
            <select id="status_id"
                    name="status_id"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-600">
                <option value="">Todos los estados</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->id }}"
                        @selected((string) request('status_id') === (string) $status->id)>
                        {{ $status->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="mt-4 flex flex-wrap gap-2">
        <button type="submit"
                class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">
            Aplicar filtros
        </button>

        <a href="{{ route('appointments.index') }}"
           class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100">
            Limpiar filtros
        </a>
    </div>
</form>

<div class="mb-3 flex items-center justify-between">
    <h2 class="text-lg font-semibold text-slate-800">
        Citas del {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}
    </h2>

    <span class="text-sm text-slate-500">
        {{ $appointments->total() }} resultado(s)
    </span>
</div>

<div class="overflow-x-auto rounded-lg border border-slate-200 bg-white shadow-sm">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-100 text-left text-xs font-semibold uppercase text-slate-600">
            <tr>
                <th class="px-4 py-3">Horario</th>
                <th class="px-4 py-3">Paciente</th>
                <th class="px-4 py-3">Odontólogo</th>
                <th class="px-4 py-3">Consultorio</th>
                <th class="px-4 py-3">Estado</th>
                @if (auth()->user()->hasRole('admin', 'reception', 'dentist'))
                    <th class="px-4 py-3 text-right">Acciones</th>
                @endif
            </tr>
        </thead>

        <tbody class="divide-y divide-slate-200">
            @forelse ($appointments as $appointment)
                <tr class="hover:bg-slate-50">
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-slate-900">
                        {{ $appointment->starts_at->format('H:i') }}
                        –
                        {{ $appointment->ends_at->format('H:i') }}
                    </td>

                    <td class="px-4 py-3">
                        <div class="font-medium text-slate-900">
                            {{ $appointment->patient->full_name }}
                        </div>
                        <div class="text-xs text-slate-500">
                            {{ $appointment->patient->document_number }}
                        </div>
                    </td>

                    <td class="px-4 py-3">
                        {{ $appointment->dentist->first_name }}
                        {{ $appointment->dentist->last_name }}
                    </td>

                    <td class="px-4 py-3">
                        Consultorio {{ $appointment->office->number }}
                    </td>

                    <td class="px-4 py-3">
                        @if ($appointment->status->code === 'scheduled')
                            <span class="inline-flex rounded-full bg-sky-100 px-2.5 py-0.5 text-xs font-semibold text-sky-800">
                                {{ $appointment->status->name }}
                            </span>
                        @elseif ($appointment->status->code === 'completed')
                            <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">
                                {{ $appointment->status->name }}
                            </span>
                        @elseif ($appointment->status->code === 'cancelled')
                            <span class="inline-flex rounded-full bg-slate-200 px-2.5 py-0.5 text-xs font-semibold text-slate-700">
                                {{ $appointment->status->name }}
                            </span>
                        @else
                            <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">
                                {{ $appointment->status->name }}
                            </span>
                        @endif
                    </td>
                    @if (auth()->user()->hasRole('admin', 'reception', 'dentist'))
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            @if (auth()->user()->hasRole('dentist') && $appointment->status->code !== 'cancelled')
                                <a href="{{ route('appointments.clinical-care.show', $appointment) }}"
                                    class="font-medium text-red-700 hover:underline">
                                    Registrar atención
                                </a>
                            @elseif (auth()->user()->hasRole('dentist'))
                                <a href="{{ route('appointments.clinical-care.show', $appointment) }}"
                                    class="font-medium text-slate-600 hover:underline">
                                    Ver historial
                                </a>
                            @elseif ($appointment->status->code === 'scheduled')
                                <a href="{{ route('appointments.edit', $appointment) }}"
                                    class="font-medium text-amber-700 hover:underline">
                                    Reprogramar
                                </a>

                                <form method="POST"
                                    action="{{ route('appointments.cancel', $appointment) }}"
                                    class="ml-2 inline"
                                    onsubmit="return confirm('¿Deseas cancelar esta cita? El registro histórico se conservará.')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="font-medium text-red-700 hover:underline">
                                        Cancelar
                                    </button>
                                </form>
                            @else
                                <span class="text-xs text-slate-400">Sin acciones disponibles</span>
                            @endif
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->hasRole('admin', 'reception', 'dentist') ? 6 : 5 }}"
                        class="px-4 py-8 text-center text-slate-500">
                        No hay citas para los filtros seleccionados.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $appointments->links() }}
</div>
@endsection
