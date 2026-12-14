<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Dentist;
use App\Models\Office;
use App\Models\Patient;
use App\Models\User;
use App\Services\AppointmentBookingService;
use Database\Seeders\AppointmentStatusSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_patients(): void
    {
        $this->get(route('patients.index'))
            ->assertRedirect(route('login'));
    }

    public function test_authorized_roles_can_view_patients(): void
    {
        foreach ([
            User::ROLE_ADMIN,
            User::ROLE_RECEPTION,
            User::ROLE_DENTIST,
        ] as $role) {
            $user = $this->userWithRole($role);

            $this->actingAs($user)
                ->get(route('patients.index'))
                ->assertOk();
        }
    }

    public function test_reception_can_register_a_patient(): void
    {
        $user = $this->userWithRole(User::ROLE_RECEPTION);

        $this->actingAs($user)
            ->post(route('patients.store'), $this->validPatientData())
            ->assertRedirect(route('patients.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('patients', [
            'document_type' => 'CC',
            'document_number' => '123456789',
            'first_name' => 'Carlos',
            'last_name' => 'Ramirez',
            'is_active' => true,
        ]);
    }

    public function test_patient_document_must_be_unique(): void
    {
        $this->createPatient();

        $user = $this->userWithRole(User::ROLE_RECEPTION);

        $this->actingAs($user)
            ->post(route('patients.store'), $this->validPatientData())
            ->assertSessionHasErrors('document_number');

        $this->assertDatabaseCount('patients', 1);
    }

    public function test_document_number_can_be_reused_with_a_different_document_type(): void
    {
        $this->createPatient([
            'document_type' => 'CC',
            'document_number' => '123456789',
        ]);

        $user = $this->userWithRole(User::ROLE_RECEPTION);

        $this->actingAs($user)
            ->post(route('patients.store'), $this->validPatientData([
                'document_type' => 'TI',
                'document_number' => '123456789',
            ]))
            ->assertRedirect(route('patients.index'));

        $this->assertDatabaseCount('patients', 2);
    }

    public function test_patient_can_be_found_by_name_or_document(): void
    {
        $this->createPatient([
            'document_number' => '987654321',
            'first_name' => 'Andrea',
            'last_name' => 'Gomez',
        ]);

        $user = $this->userWithRole(User::ROLE_RECEPTION);

        $this->actingAs($user)
            ->get(route('patients.index', ['search' => 'Andrea']))
            ->assertOk()
            ->assertSee('Andrea')
            ->assertSee('Gomez');

        $this->actingAs($user)
            ->get(route('patients.index', ['search' => '987654321']))
            ->assertOk()
            ->assertSee('987654321');
    }

    public function test_patient_list_can_be_filtered_by_status(): void
    {
        $this->createPatient([
            'document_number' => '111111111',
            'first_name' => 'PacienteActivo',
            'is_active' => true,
        ]);

        $this->createPatient([
            'document_number' => '222222222',
            'first_name' => 'PacienteInactivo',
            'is_active' => false,
        ]);

        $user = $this->userWithRole(User::ROLE_RECEPTION);

        $this->actingAs($user)
            ->get(route('patients.index', ['status' => 'active']))
            ->assertOk()
            ->assertSee('PacienteActivo')
            ->assertDontSee('PacienteInactivo');

        $this->actingAs($user)
            ->get(route('patients.index', ['status' => 'inactive']))
            ->assertOk()
            ->assertSee('PacienteInactivo')
            ->assertDontSee('PacienteActivo');
    }

    public function test_reception_can_update_a_patient_without_changing_its_document(): void
    {
        $patient = $this->createPatient();

        $user = $this->userWithRole(User::ROLE_RECEPTION);

        $updatedData = $this->validPatientData([
            'first_name' => 'Carlos Andres',
        ]);

        $this->actingAs($user)
            ->put(route('patients.update', $patient), $updatedData)
            ->assertRedirect(route('patients.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('patients', [
            'id' => $patient->id,
            'document_type' => 'CC',
            'document_number' => '123456789',
            'first_name' => 'Carlos Andres',
        ]);
    }

    public function test_reception_can_deactivate_and_reactivate_a_patient(): void
    {
        $patient = $this->createPatient();

        $user = $this->userWithRole(User::ROLE_RECEPTION);

        $this->actingAs($user)
            ->patch(route('patients.toggle-active', $patient))
            ->assertRedirect(route('patients.index'));

        $this->assertDatabaseHas('patients', [
            'id' => $patient->id,
            'is_active' => false,
        ]);

        $this->actingAs($user)
            ->patch(route('patients.toggle-active', $patient))
            ->assertRedirect(route('patients.index'));

        $this->assertDatabaseHas('patients', [
            'id' => $patient->id,
            'is_active' => true,
        ]);
    }

    public function test_dentists_cannot_manage_patients(): void
    {
        $patient = $this->createPatient();

        $user = $this->userWithRole(User::ROLE_DENTIST);

        $this->actingAs($user)
            ->get(route('patients.create'))
            ->assertForbidden();

        $this->actingAs($user)
            ->post(route('patients.store'), $this->validPatientData())
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('patients.edit', $patient))
            ->assertForbidden();

        $this->actingAs($user)
            ->put(route('patients.update', $patient), $this->validPatientData())
            ->assertForbidden();

        $this->actingAs($user)
            ->patch(route('patients.toggle-active', $patient))
            ->assertForbidden();
    }

    public function test_patients_cannot_be_physically_deleted_through_routes(): void
    {
        $patient = $this->createPatient();

        $user = $this->userWithRole(User::ROLE_ADMIN);

        $this->actingAs($user)
            ->delete("/patients/{$patient->id}")
            ->assertStatus(405);

        $this->assertDatabaseHas('patients', [
            'id' => $patient->id,
        ]);
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create();

        $user->forceFill([
            'role' => $role,
        ])->save();

        return $user;
    }

    private function createPatient(array $overrides = []): Patient
    {
        return Patient::query()->create(array_merge(
            $this->validPatientData(),
            $overrides,
        ));
    }

    private function validPatientData(array $overrides = []): array
    {
        return array_merge([
            'document_type' => 'CC',
            'document_number' => '123456789',
            'first_name' => 'Carlos',
            'last_name' => 'Ramirez',
            'patient_type' => 'external',
            'gender' => 'M',
            'birth_date' => '1995-05-15',
            'email' => 'carlos@example.com',
            'phone' => '3001234567',
            'address' => 'Palmira, Valle del Cauca',
        ], $overrides);
    }

    public function test_patient_can_be_found_by_full_name(): void
    {
        $this->createPatient([
            'document_number' => '987654321',
            'first_name' => 'Andrea',
            'last_name' => 'Gomez',
        ]);

        $user = $this->userWithRole(User::ROLE_RECEPTION);

        $this->actingAs($user)
            ->get(route('patients.index', ['search' => 'Andrea Gomez']))
            ->assertOk()
            ->assertSee('Andrea')
            ->assertSee('Gomez')
            ->assertSee('987654321');
    }

    public function test_deactivating_a_patient_preserves_their_appointment_history(): void
    {
        $this->seed(AppointmentStatusSeeder::class);

        $patient = $this->createPatient();
        $dentist = Dentist::query()->create([
            'first_name' => 'Odontologo',
            'last_name' => 'Prueba',
            'professional_license' => 'LIC-PATIENT-HISTORY',
            'is_active' => true,
        ]);

        $office = Office::query()->create([
            'number' => 'CONS-PATIENT-HISTORY',
            'is_active' => true,
        ]);

        $appointment = app(AppointmentBookingService::class)->book([
            'patient_id' => $patient->id,
            'dentist_id' => $dentist->id,
            'office_id' => $office->id,
            'starts_at' => '2026-12-10 09:00:00',
            'ends_at' => '2026-12-10 10:00:00',
            'reason' => 'Consulta de prueba',
        ]);

        $user = $this->userWithRole(User::ROLE_RECEPTION);

        $this->actingAs($user)
            ->patch(route('patients.toggle-active', $patient))
            ->assertRedirect(route('patients.index'));

        $this->assertDatabaseHas('patients', [
            'id' => $patient->id,
            'is_active' => false,
        ]);

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'patient_id' => $patient->id,
        ]);

        $this->assertInstanceOf(Appointment::class, $patient->appointments()->first());
    }
}
