<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Dentist;
use App\Models\Office;
use App\Models\Patient;
use App\Services\AppointmentBookingService;
use Database\Seeders\AppointmentStatusSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AppointmentBookingServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AppointmentStatusSeeder::class);
    }

    public function test_it_prevents_overlapping_appointments_for_the_same_patient(): void
    {
        [$patient, $dentist, $office] = $this->resources();
        $service = app(AppointmentBookingService::class);

        $service->book($this->bookingData($patient, $dentist, $office, '2026-12-10 09:00:00', '2026-12-10 10:00:00'));

        $this->expectException(ValidationException::class);
        $service->book($this->bookingData($patient, $dentist, $office, '2026-12-10 09:30:00', '2026-12-10 10:30:00'));
    }

    public function test_it_prevents_overlapping_appointments_for_the_same_dentist(): void
    {
        [$patientA, $dentist, $officeA] = $this->resources();
        [$patientB, , $officeB] = $this->resources();
        $service = app(AppointmentBookingService::class);

        $service->book($this->bookingData($patientA, $dentist, $officeA, '2026-12-10 09:00:00', '2026-12-10 10:00:00'));

        $this->expectException(ValidationException::class);
        $service->book($this->bookingData($patientB, $dentist, $officeB, '2026-12-10 09:15:00', '2026-12-10 09:45:00'));
    }

    public function test_it_prevents_overlapping_appointments_for_the_same_office(): void
    {
        [$patientA, $dentistA, $office] = $this->resources();
        [$patientB, $dentistB] = $this->resources();
        $service = app(AppointmentBookingService::class);

        $service->book($this->bookingData($patientA, $dentistA, $office, '2026-12-10 09:00:00', '2026-12-10 10:00:00'));

        $this->expectException(ValidationException::class);
        $service->book($this->bookingData($patientB, $dentistB, $office, '2026-12-10 09:15:00', '2026-12-10 09:45:00'));
    }

    public function test_cancelling_a_scheduled_appointment_releases_its_interval(): void
    {
        [$patient, $dentist, $office] = $this->resources();
        $service = app(AppointmentBookingService::class);
        $data = $this->bookingData($patient, $dentist, $office, '2026-12-10 09:00:00', '2026-12-10 10:00:00');

        $appointment = $service->book($data);
        $service->cancel($appointment->id);

        $replacement = $service->book($data);
        $this->assertInstanceOf(Appointment::class, $replacement);
        $this->assertNotSame($appointment->id, $replacement->id);
    }

    private function resources(): array
    {
        static $sequence = 0;
        $sequence++;

        $patient = Patient::query()->create([
            'document_type' => 'CC',
            'document_number' => 'TEST'.str_pad((string) $sequence, 6, '0', STR_PAD_LEFT),
            'first_name' => 'Paciente',
            'last_name' => 'Prueba',
            'patient_type' => 'external',
        ]);
        $dentist = Dentist::query()->create([
            'first_name' => 'Odontologo',
            'last_name' => 'Prueba',
            'professional_license' => 'LIC-TEST-'.$sequence,
            'is_active' => true,
        ]);
        $office = Office::query()->create([
            'number' => 'CONS-'.$sequence,
            'is_active' => true,
        ]);

        return [$patient, $dentist, $office];
    }

    private function bookingData(
        Patient $patient,
        Dentist $dentist,
        Office $office,
        string $startsAt,
        string $endsAt,
    ): array {
        return [
            'patient_id' => $patient->id,
            'dentist_id' => $dentist->id,
            'office_id' => $office->id,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'reason' => 'Consulta de prueba',
        ];
    }

    public function test_it_prevents_inactive_patients_from_booking_appointments(): void
    {
        [$patient, $dentist, $office] = $this->resources();

        $patient->update(['is_active' => false]);

        $this->expectException(ValidationException::class);

        app(AppointmentBookingService::class)->book(
            $this->bookingData(
                $patient,
                $dentist,
                $office,
                '2026-12-10 09:00:00',
                '2026-12-10 10:00:00',
            )
        );
    }
}
