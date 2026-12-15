<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PatientController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $status = $request->query('status', 'all');
        if (! in_array($status, ['all', 'active', 'inactive'], true)) {
            $status = 'all';
        }
        $patients = Patient::query()
            ->withCount('appointments')
            ->search($search)
            ->when(
                $status === 'active',
                fn ($query) => $query->where('is_active', true)
            )
            ->when(
                $status === 'inactive',
                fn ($query) => $query->where('is_active', false)
            )
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(10)
            ->withQueryString();

        return view('patients.index', compact(
            'patients',
            'search',
            'status'
        ));
    }

    public function create(): View
    {
        return view('patients.create');
    }

    public function store(StorePatientRequest $request): RedirectResponse
    {
        Patient::query()->create(
            $request->validated() + ['is_active' => true]
        );

        return redirect()
            ->route('patients.index')
            ->with('success', 'Paciente registrado correctamente.');
    }

    public function show(Patient $patient): View
    {
        $patient->load([
            'appointments' => fn ($query) => $query
                ->with(['dentist', 'office', 'status', 'clinicalRecord'])
                ->orderByDesc('starts_at'),
        ]);

        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient): View
    {
        return view('patients.edit', compact('patient'));
    }

    public function update(
        UpdatePatientRequest $request,
        Patient $patient
    ): RedirectResponse {
        $patient->update($request->validated());

        return redirect()
            ->route('patients.index')
            ->with('success', 'Datos del paciente actualizados correctamente.');
    }

    public function toggleActive(Patient $patient): RedirectResponse
    {
        $patient->update([
            'is_active' => ! $patient->is_active,
        ]);

        $estado = $patient->is_active ? 'activado' : 'desactivado';

        return redirect()
            ->route('patients.index')
            ->with('success', "Paciente {$estado} correctamente.");
    }
}
