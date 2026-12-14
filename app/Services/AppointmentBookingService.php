<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\AppointmentStatus;
use App\Models\Dentist;
use App\Models\Office;
use App\Models\Patient;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * All appointment creation/cancellation must pass through this service.
 * Parent rows are locked in a fixed order so concurrent requests that share
 * a patient, dentist, or office are serialized before checking time ranges.
 */
class AppointmentBookingService
{
    public function book(array $data): Appointment
    {
        $startsAt = Carbon::parse($data['starts_at']);
        $endsAt = Carbon::parse($data['ends_at']);

        if ($endsAt->lessThanOrEqualTo($startsAt)) {
            throw ValidationException::withMessages([
                'ends_at' => 'La hora de fin debe ser posterior a la hora de inicio.',
            ]);
        }

        return DB::transaction(function () use ($data, $startsAt, $endsAt) {
            // Keep this lock order consistent in every operation that reserves/releases a slot.
            $patient = Patient::query()->whereKey($data['patient_id'])->lockForUpdate()->firstOrFail();
            $dentist = Dentist::query()->whereKey($data['dentist_id'])->lockForUpdate()->firstOrFail();
            $office = Office::query()->whereKey($data['office_id'])->lockForUpdate()->firstOrFail();

            if (! $patient->is_active) {
                throw ValidationException::withMessages([
                    'patient_id' => 'El paciente está inactivo y no puede recibir nuevas citas.',
                ]);
            }

            if (! $dentist->is_active) {
                throw ValidationException::withMessages(['dentist_id' => 'El odontólogo está inactivo.']);
            }

            if (! $office->is_active) {
                throw ValidationException::withMessages(['office_id' => 'El consultorio está inactivo.']);
            }

            $this->assertResourceIsFree('patient_id', $patient->id, $startsAt, $endsAt,
                'El paciente ya tiene una cita que se cruza con este horario.');
            $this->assertResourceIsFree('dentist_id', $dentist->id, $startsAt, $endsAt,
                'El odontólogo ya tiene una cita que se cruza con este horario.');
            $this->assertResourceIsFree('office_id', $office->id, $startsAt, $endsAt,
                'El consultorio ya está ocupado en ese intervalo.');

            $scheduledStatus = AppointmentStatus::query()->where('code', 'scheduled')->firstOrFail();

            return Appointment::query()->create([
                'patient_id' => $patient->id,
                'dentist_id' => $dentist->id,
                'office_id' => $office->id,
                'status_id' => $scheduledStatus->id,
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
                'reason' => $data['reason'] ?? null,
            ]);
        }, attempts: 3);
    }

    public function reschedule(int $appointmentId, string $newStartsAt, string $newEndsAt): Appointment
    {
        $startsAt = Carbon::parse($newStartsAt);
        $endsAt = Carbon::parse($newEndsAt);

        if ($endsAt->lessThanOrEqualTo($startsAt)) {
            throw ValidationException::withMessages([
                'ends_at' => 'La hora de fin debe ser posterior a la hora de inicio.',
            ]);
        }

        return DB::transaction(function () use ($appointmentId, $startsAt, $endsAt) {
            $appointment = Appointment::query()->whereKey($appointmentId)->lockForUpdate()->firstOrFail();

            $currentStatus = $appointment->status()->firstOrFail();
            if ($currentStatus->code !== 'scheduled') {
                throw ValidationException::withMessages([
                    'appointment' => 'Solo se pueden reprogramar citas que estén programadas.',
                ]);
            }

            Patient::query()->whereKey($appointment->patient_id)->lockForUpdate()->firstOrFail();
            Dentist::query()->whereKey($appointment->dentist_id)->lockForUpdate()->firstOrFail();
            Office::query()->whereKey($appointment->office_id)->lockForUpdate()->firstOrFail();

            $this->assertResourceIsFree('patient_id', $appointment->patient_id, $startsAt, $endsAt,
                'El paciente ya tiene otra cita que se cruza con este horario.', $appointment->id);
            $this->assertResourceIsFree('dentist_id', $appointment->dentist_id, $startsAt, $endsAt,
                'El odontólogo ya tiene otra cita que se cruza con este horario.', $appointment->id);
            $this->assertResourceIsFree('office_id', $appointment->office_id, $startsAt, $endsAt,
                'El consultorio ya está ocupado en ese intervalo.', $appointment->id);

            $appointment->update(['starts_at' => $startsAt, 'ends_at' => $endsAt]);

            return $appointment->refresh();
        }, attempts: 3);
    }

    public function cancel(int $appointmentId): Appointment
    {
        return DB::transaction(function () use ($appointmentId) {
            // Lock the appointment first, as in reschedule(), then lock its resources
            // in the same patient -> dentist -> office order used by book().
            $appointment = Appointment::query()->whereKey($appointmentId)->lockForUpdate()->firstOrFail();
            $currentStatus = $appointment->status()->firstOrFail();
            if ($currentStatus->code !== 'scheduled') {
                throw ValidationException::withMessages([
                    'appointment' => 'Solo se pueden cancelar citas que estén programadas.',
                ]);
            }

            Patient::query()->whereKey($appointment->patient_id)->lockForUpdate()->firstOrFail();
            Dentist::query()->whereKey($appointment->dentist_id)->lockForUpdate()->firstOrFail();
            Office::query()->whereKey($appointment->office_id)->lockForUpdate()->firstOrFail();

            $cancelledStatus = AppointmentStatus::query()->where('code', 'cancelled')->firstOrFail();
            $appointment->status()->associate($cancelledStatus);
            $appointment->save();

            return $appointment->refresh();
        }, attempts: 3);
    }

    private function assertResourceIsFree(
        string $column,
        int $resourceId,
        Carbon $startsAt,
        Carbon $endsAt,
        string $message,
        ?int $exceptAppointmentId = null,
    ): void {
        $hasOverlap = Appointment::query()
            ->where($column, $resourceId)
            ->whereIn('status_id', AppointmentStatus::query()
                ->select('id')
                ->where('releases_slot', false))
            ->where('starts_at', '<', $endsAt)
            ->where('ends_at', '>', $startsAt)
            ->when($exceptAppointmentId !== null, fn ($query) => $query->where('appointments.id', '<>', $exceptAppointmentId))
            ->exists();

        if ($hasOverlap) {
            throw ValidationException::withMessages(['starts_at' => $message]);
        }
    }
}
