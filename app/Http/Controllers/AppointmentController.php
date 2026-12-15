<?php

namespace App\Http\Controllers;

use App\Http\Requests\RescheduleAppointmentRequest;
use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Models\AppointmentStatus;
use App\Models\Dentist;
use App\Models\Office;
use App\Models\Patient;
use App\Services\AppointmentBookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
            'dentist_id' => ['nullable', 'integer', 'exists:dentists,id'],
            'office_id' => ['nullable', 'integer', 'exists:offices,id'],
            'status_id' => ['nullable', 'integer', 'exists:appointment_statuses,id'],
        ]);

        $date = $filters['date'] ?? now()->toDateString();

        $appointments = Appointment::query()
            ->with(['patient', 'dentist', 'office', 'status'])
            ->whereDate('starts_at', $date)
            ->when(
                ! empty($filters['dentist_id']),
                fn ($query) => $query->where('dentist_id', $filters['dentist_id'])
            )
            ->when(
                ! empty($filters['office_id']),
                fn ($query) => $query->where('office_id', $filters['office_id'])
            )
            ->when(
                ! empty($filters['status_id']),
                fn ($query) => $query->where('status_id', $filters['status_id'])
            )
            ->orderBy('starts_at')
            ->paginate(15)
            ->withQueryString();

        $dentists = Dentist::query()
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $offices = Office::query()
            ->orderBy('number')
            ->get();

        $statuses = AppointmentStatus::query()
            ->orderBy('name')
            ->get();

        return view('appointments.index', compact(
            'appointments',
            'date',
            'dentists',
            'offices',
            'statuses'
        ));
    }

    public function create(): View
    {
        $patients = Patient::query()
            ->where('is_active', true)
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $dentists = Dentist::query()
            ->where('is_active', true)
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $offices = Office::query()
            ->where('is_active', true)
            ->orderBy('number')
            ->get();

        return view('appointments.create', compact(
            'patients',
            'dentists',
            'offices'
        ));
    }

    public function store(
        StoreAppointmentRequest $request,
        AppointmentBookingService $bookingService
    ): RedirectResponse {
        $appointment = $bookingService->book($request->validated());

        return redirect()
            ->route('appointments.index', [
                'date' => $appointment->starts_at->toDateString(),
            ])
            ->with('success', 'Cita programada correctamente.');
    }

    public function edit(Appointment $appointment): View
    {
        abort_unless(
            $appointment->status()->value('code') === 'scheduled',
            403,
            'Solo se pueden reprogramar citas programadas.'
        );

        $appointment->load(['patient', 'dentist', 'office']);

        return view('appointments.edit', compact('appointment'));
    }

    public function reschedule(
        RescheduleAppointmentRequest $request,
        Appointment $appointment,
        AppointmentBookingService $bookingService
    ): RedirectResponse {
        $updatedAppointment = $bookingService->reschedule(
            $appointment->id,
            $request->validated('starts_at'),
            $request->validated('ends_at')
        );

        return redirect()
            ->route('appointments.index', [
                'date' => $updatedAppointment->starts_at->toDateString(),
            ])
            ->with('success', 'Cita reprogramada correctamente.');
    }

    public function cancel(
        Appointment $appointment,
        AppointmentBookingService $bookingService
    ): RedirectResponse {
        $bookingService->cancel($appointment->id);

        return redirect()
            ->route('appointments.index', [
                'date' => $appointment->starts_at->toDateString(),
            ])
            ->with('success', 'Cita cancelada correctamente.');
    }
}
