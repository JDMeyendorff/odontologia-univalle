<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Treatment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AppointmentClinicalCareController extends Controller
{
    public function show(Appointment $appointment): View
    {
        $appointment->load([
            'patient',
            'dentist',
            'office',
            'status',
            'clinicalRecord',
            'treatments.treatment',
        ]);

        $availableTreatments = Treatment::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $total = DB::table('appointment_treatments')
            ->where('appointment_id', $appointment->id)
            ->selectRaw('COALESCE(SUM(quantity * unit_price_charged), 0) as total')
            ->value('total');

        return view('appointments.clinical-care', compact(
            'appointment',
            'availableTreatments',
            'total'
        ));
    }

    public function saveRecord(
        Request $request,
        Appointment $appointment
    ): RedirectResponse {
        $this->ensureAppointmentIsNotCancelled($appointment);

        $validated = $request->validate([
        'diagnosis' => ['required_without:clinical_notes', 'nullable', 'string', 'max:10000'],
        'clinical_notes' => ['required_without:diagnosis', 'nullable', 'string'],
    ]);

    if (
        blank($validated['diagnosis'] ?? null) &&
        blank($validated['clinical_notes'] ?? null)
    ) {
        return back()
            ->withErrors(['diagnosis' => 'Debes registrar un diagnóstico o notas clínicas.'])
            ->withInput();
    }

        $appointment->clinicalRecord()->updateOrCreate(
            ['appointment_id' => $appointment->id],
            [
                ...$validated,
                'recorded_at' => now(),
            ]
        );

        return redirect()
            ->route('appointments.clinical-care.show', $appointment)
            ->with('success', 'Registro clínico guardado correctamente.');
    }

    public function addTreatment(
        Request $request,
        Appointment $appointment
    ): RedirectResponse {
        $this->ensureAppointmentIsNotCancelled($appointment);

        $validated = $request->validate([
            'treatment_id' => [
                'required',
                'integer',
                Rule::exists('treatments', 'id')
                    ->where(fn ($query) => $query->where('is_active', true)),
            ],
            'quantity' => ['required', 'numeric', 'gt:0', 'max:999999.99'],
            'observations' => ['nullable', 'string', 'max:5000'],
        ]);

        $treatment = Treatment::query()
            ->findOrFail($validated['treatment_id']);

        $appointment->treatments()->create([
            'treatment_id' => $treatment->id,
            'quantity' => $validated['quantity'],
            'unit_price_charged' => $treatment->base_price,
            'observations' => $validated['observations'] ?? null,
        ]);

        return redirect()
            ->route('appointments.clinical-care.show', $appointment)
            ->with('success', 'Tratamiento añadido correctamente.');
    }

    private function ensureAppointmentIsNotCancelled(
        Appointment $appointment
    ): void {
        abort_if(
            $appointment->status()->value('code') === 'cancelled',
            422,
            'No se puede registrar atención en una cita cancelada.'
        );
    }
}
