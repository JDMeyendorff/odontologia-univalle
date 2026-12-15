<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\AppointmentStatus;
use App\Models\Dentist;
use App\Models\Office;
use App\Models\Patient;
use App\Models\Treatment;
use App\Models\User;
use Database\Seeders\AppointmentStatusSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppointmentClinicalCareTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(AppointmentStatusSeeder::class);
    }

    public function test_dentist_can_save_and_update_one_clinical_record_per_appointment(): void
    {
        $appointment = $this->createAppointment();
        $dentist = $this->userWithRole(User::ROLE_DENTIST);

        $this->actingAs($dentist)
            ->put(route('appointments.clinical-care.record.save', $appointment), [
                'diagnosis' => 'Caries dental',
                'clinical_notes' => 'Se realiza valoración clínica.',
            ])
            ->assertRedirect(route('appointments.clinical-care.show', $appointment))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('clinical_records', [
            'appointment_id' => $appointment->id,
            'diagnosis' => 'Caries dental',
            'clinical_notes' => 'Se realiza valoración clínica.',
        ]);

        $this->actingAs($dentist)
            ->put(route('appointments.clinical-care.record.save', $appointment), [
                'diagnosis' => 'Caries profunda',
                'clinical_notes' => 'Se actualiza la valoración.',
            ])
            ->assertRedirect(route('appointments.clinical-care.show', $appointment));

        $this->assertDatabaseCount('clinical_records', 1);

        $this->assertDatabaseHas('clinical_records', [
            'appointment_id' => $appointment->id,
            'diagnosis' => 'Caries profunda',
            'clinical_notes' => 'Se actualiza la valoración.',
        ]);
    }

    public function test_dentist_can_add_multiple_treatments_with_price_snapshot(): void
    {
        $appointment = $this->createAppointment();
        $dentist = $this->userWithRole(User::ROLE_DENTIST);

        $firstTreatment = Treatment::query()->create([
            'name' => 'Profilaxis de prueba',
            'base_price' => 80000,
            'is_active' => true,
        ]);

        $secondTreatment = Treatment::query()->create([
            'name' => 'Resina de prueba',
            'base_price' => 120000,
            'is_active' => true,
        ]);

        $this->actingAs($dentist)
            ->post(route('appointments.clinical-care.treatments.store', $appointment), [
                'treatment_id' => $firstTreatment->id,
                'quantity' => 2,
                'observations' => 'Dos unidades.',
            ])
            ->assertRedirect(route('appointments.clinical-care.show', $appointment));

        $this->actingAs($dentist)
            ->post(route('appointments.clinical-care.treatments.store', $appointment), [
                'treatment_id' => $secondTreatment->id,
                'quantity' => 1,
                'observations' => 'Una unidad.',
            ])
            ->assertRedirect(route('appointments.clinical-care.show', $appointment));

        $this->assertDatabaseCount('appointment_treatments', 2);

        $this->assertDatabaseHas('appointment_treatments', [
            'appointment_id' => $appointment->id,
            'treatment_id' => $firstTreatment->id,
            'quantity' => 2,
            'unit_price_charged' => 80000,
            'observations' => 'Dos unidades.',
        ]);

        $this->assertDatabaseHas('appointment_treatments', [
            'appointment_id' => $appointment->id,
            'treatment_id' => $secondTreatment->id,
            'quantity' => 1,
            'unit_price_charged' => 120000,
            'observations' => 'Una unidad.',
        ]);

        $firstTreatment->update(['base_price' => 95000]);

        $this->assertDatabaseHas('appointment_treatments', [
            'appointment_id' => $appointment->id,
            'treatment_id' => $firstTreatment->id,
            'unit_price_charged' => 80000,
        ]);

        $this->actingAs($dentist)
            ->get(route('appointments.clinical-care.show', $appointment))
            ->assertOk()
            ->assertSee('$280.000,00', false);
    }

    public function test_cancelled_appointment_cannot_receive_clinical_records_or_treatments(): void
    {
        $cancelledStatus = AppointmentStatus::query()
            ->where('code', 'cancelled')
            ->firstOrFail();

        $appointment = $this->createAppointment([
            'status_id' => $cancelledStatus->id,
        ]);

        $dentist = $this->userWithRole(User::ROLE_DENTIST);

        $treatment = Treatment::query()->create([
            'name' => 'Tratamiento cancelado de prueba',
            'base_price' => 50000,
            'is_active' => true,
        ]);

        $this->actingAs($dentist)
            ->put(route('appointments.clinical-care.record.save', $appointment), [
                'diagnosis' => 'Diagnóstico no permitido',
                'clinical_notes' => 'No debe guardarse.',
            ])
            ->assertStatus(422);

        $this->actingAs($dentist)
            ->post(route('appointments.clinical-care.treatments.store', $appointment), [
                'treatment_id' => $treatment->id,
                'quantity' => 1,
            ])
            ->assertStatus(422);

        $this->assertDatabaseCount('clinical_records', 0);
        $this->assertDatabaseCount('appointment_treatments', 0);
    }

    public function test_only_dentists_can_access_clinical_care(): void
    {
        $appointment = $this->createAppointment();

        foreach ([User::ROLE_ADMIN, User::ROLE_RECEPTION] as $role) {
            $user = $this->userWithRole($role);

            $this->actingAs($user)
                ->get(route('appointments.clinical-care.show', $appointment))
                ->assertForbidden();

            $this->actingAs($user)
                ->put(route('appointments.clinical-care.record.save', $appointment), [
                    'diagnosis' => 'No autorizado',
                ])
                ->assertForbidden();
        }
    }

    public function test_dentist_can_view_clinical_care_from_appointment_and_patient(): void
    {
        $appointment = $this->createAppointment();
        $dentist = $this->userWithRole(User::ROLE_DENTIST);

        $this->actingAs($dentist)
            ->get(route('appointments.index'))
            ->assertOk()
            ->assertSee(route('appointments.clinical-care.show', $appointment));

        $this->actingAs($dentist)
            ->get(route('patients.show', $appointment->patient))
            ->assertOk()
            ->assertSee(route('appointments.clinical-care.show', $appointment));
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create();

        $user->forceFill(['role' => $role])->save();

        return $user;
    }

    private function createAppointment(array $overrides = []): Appointment
    {
        $patient = Patient::query()->create([
            'document_type' => 'CC',
            'document_number' => '123456789',
            'first_name' => 'Carlos',
            'last_name' => 'Ramirez',
            'patient_type' => 'external',
            'birth_date' => '1995-05-15',
            'is_active' => true,
        ]);

        $dentist = Dentist::query()->create([
            'first_name' => 'Ana',
            'last_name' => 'Gomez',
            'professional_license' => 'LIC-CLINICAL-001',
            'is_active' => true,
        ]);

        $office = Office::query()->create([
            'number' => 'CONS-CLINICAL-001',
            'is_active' => true,
        ]);

        $scheduledStatus = AppointmentStatus::query()
            ->where('code', 'scheduled')
            ->firstOrFail();

        return Appointment::query()->create(array_merge([
            'patient_id' => $patient->id,
            'dentist_id' => $dentist->id,
            'office_id' => $office->id,
            'status_id' => $scheduledStatus->id,
            'starts_at' => '2026-12-15 09:00:00',
            'ends_at' => '2026-12-15 10:00:00',
            'reason' => 'Consulta clínica de prueba',
        ], $overrides));
    }
}
