<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\AppointmentStatus;
use App\Models\Dentist;
use App\Models\Office;
use App\Models\Patient;
use App\Models\User;
use Database\Seeders\AppointmentStatusSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppointmentManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(AppointmentStatusSeeder::class);
    }

    public function test_guests_cannot_access_appointments(): void
    {
        $this->get(route('appointments.index'))
            ->assertRedirect(route('login'));

        $this->get(route('appointments.create'))
            ->assertRedirect(route('login'));
    }

    public function test_all_authorized_roles_can_view_daily_agenda(): void
    {
        foreach ([
            User::ROLE_ADMIN,
            User::ROLE_RECEPTION,
            User::ROLE_DENTIST,
        ] as $role) {
            $user = $this->userWithRole($role);

            $this->actingAs($user)
                ->get(route('appointments.index'))
                ->assertOk()
                ->assertSee('Agenda de citas');
        }
    }

    public function test_admin_and_reception_can_access_appointment_creation_form(): void
    {
        foreach ([
            User::ROLE_ADMIN,
            User::ROLE_RECEPTION,
        ] as $role) {
            $user = $this->userWithRole($role);

            $this->actingAs($user)
                ->get(route('appointments.create'))
                ->assertOk();
        }
    }

    public function test_dentists_cannot_manage_appointments(): void
    {
        $resources = $this->createResources();
        $appointment = $this->createAppointment($resources);

        $user = $this->userWithRole(User::ROLE_DENTIST);

        $this->actingAs($user)
            ->get(route('appointments.create'))
            ->assertForbidden();

        $this->actingAs($user)
            ->post(route('appointments.store'), $this->validAppointmentData($resources))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('appointments.edit', $appointment))
            ->assertForbidden();

        $this->actingAs($user)
            ->put(route('appointments.reschedule', $appointment), [
                'starts_at' => '2026-12-15 11:00:00',
                'ends_at' => '2026-12-15 12:00:00',
            ])
            ->assertForbidden();

        $this->actingAs($user)
            ->patch(route('appointments.cancel', $appointment))
            ->assertForbidden();
    }

    public function test_reception_can_create_an_appointment(): void
    {
        $resources = $this->createResources();
        $user = $this->userWithRole(User::ROLE_RECEPTION);

        $this->actingAs($user)
            ->post(
                route('appointments.store'),
                $this->validAppointmentData($resources)
            )
            ->assertRedirect(route('appointments.index', [
                'date' => '2026-12-15',
            ]))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('appointments', [
            'patient_id' => $resources['patient']->id,
            'dentist_id' => $resources['dentist']->id,
            'office_id' => $resources['office']->id,
            'starts_at' => '2026-12-15 09:00:00',
            'ends_at' => '2026-12-15 10:00:00',
        ]);
    }

    public function test_appointment_end_must_be_after_start(): void
    {
        $resources = $this->createResources();
        $user = $this->userWithRole(User::ROLE_RECEPTION);

        $data = $this->validAppointmentData($resources);
        $data['ends_at'] = '2026-12-15 09:00:00';

        $this->actingAs($user)
            ->post(route('appointments.store'), $data)
            ->assertSessionHasErrors('ends_at');

        $this->assertDatabaseCount('appointments', 0);
    }

    public function test_reception_cannot_book_an_overlapping_appointment(): void
    {
        $resources = $this->createResources();
        $this->createAppointment($resources);

        $user = $this->userWithRole(User::ROLE_RECEPTION);

        $data = $this->validAppointmentData($resources);
        $data['starts_at'] = '2026-12-15 09:30:00';
        $data['ends_at'] = '2026-12-15 10:30:00';

        $this->actingAs($user)
            ->from(route('appointments.create'))
            ->post(route('appointments.store'), $data)
            ->assertRedirect(route('appointments.create'))
            ->assertSessionHasErrors();

        $this->assertDatabaseCount('appointments', 1);
    }

    public function test_reception_can_reschedule_a_scheduled_appointment(): void
    {
        $resources = $this->createResources();
        $appointment = $this->createAppointment($resources);

        $user = $this->userWithRole(User::ROLE_RECEPTION);

        $this->actingAs($user)
            ->put(route('appointments.reschedule', $appointment), [
                'starts_at' => '2026-12-15 11:00:00',
                'ends_at' => '2026-12-15 12:00:00',
            ])
            ->assertRedirect(route('appointments.index', [
                'date' => '2026-12-15',
            ]))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'starts_at' => '2026-12-15 11:00:00',
            'ends_at' => '2026-12-15 12:00:00',
        ]);
    }

    public function test_reception_can_cancel_an_appointment_without_deleting_it(): void
    {
        $resources = $this->createResources();
        $appointment = $this->createAppointment($resources);

        $user = $this->userWithRole(User::ROLE_RECEPTION);

        $this->actingAs($user)
            ->patch(route('appointments.cancel', $appointment))
            ->assertRedirect(route('appointments.index', [
                'date' => '2026-12-15',
            ]))
            ->assertSessionHas('success');

        $cancelledStatus = AppointmentStatus::query()
            ->where('code', 'cancelled')
            ->firstOrFail();

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'patient_id' => $resources['patient']->id,
            'dentist_id' => $resources['dentist']->id,
            'office_id' => $resources['office']->id,
            'status_id' => $cancelledStatus->id,
            'starts_at' => '2026-12-15 09:00:00',
            'ends_at' => '2026-12-15 10:00:00',
            'reason' => 'Consulta de prueba',
        ]);

        $this->assertDatabaseCount('appointments', 1);
    }

    public function test_agenda_can_be_filtered_by_date_dentist_office_and_status(): void
    {
        $resources = $this->createResources();

        $appointment = $this->createAppointment($resources);

        $otherResources = $this->createResources([
            'document_number' => '987654321',
            'license' => 'LIC-APPOINTMENT-002',
            'office_number' => 'CONS-002',
        ]);

        $otherAppointment = $this->createAppointment(
            $otherResources,
            [
                'starts_at' => '2026-12-16 09:00:00',
                'ends_at' => '2026-12-16 10:00:00',
            ]
        );

        $user = $this->userWithRole(User::ROLE_RECEPTION);

        $this->actingAs($user)
            ->get(route('appointments.index', [
                'date' => '2026-12-15',
            ]))
            ->assertOk()
            ->assertSee($appointment->patient->document_number)
            ->assertDontSee($otherAppointment->patient->document_number);

        $this->actingAs($user)
            ->get(route('appointments.index', [
                'date' => '2026-12-16',
                'dentist_id' => $otherResources['dentist']->id,
                'office_id' => $otherResources['office']->id,
                'status_id' => $otherAppointment->status_id,
            ]))
            ->assertOk()
            ->assertSee($otherAppointment->patient->document_number)
            ->assertDontSee($appointment->patient->document_number);
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create();

        $user->forceFill([
            'role' => $role,
        ])->save();

        return $user;
    }

    private function createResources(array $overrides = []): array
    {
        $suffix = $overrides['document_number'] ?? '123456789';

        $patient = Patient::query()->create([
            'document_type' => 'CC',
            'document_number' => $suffix,
            'first_name' => 'Carlos',
            'last_name' => 'Ramirez',
            'patient_type' => 'external',
            'birth_date' => '1995-05-15',
            'is_active' => true,
        ]);

        $dentist = Dentist::query()->create([
            'first_name' => 'Ana',
            'last_name' => 'Gomez',
            'professional_license' => $overrides['license'] ?? 'LIC-APPOINTMENT-001',
            'is_active' => true,
        ]);

        $office = Office::query()->create([
            'number' => $overrides['office_number'] ?? 'CONS-001',
            'is_active' => true,
        ]);

        return compact('patient', 'dentist', 'office');
    }

    private function createAppointment(
        array $resources,
        array $overrides = []
    ): Appointment {
        $scheduledStatus = AppointmentStatus::query()
            ->where('code', 'scheduled')
            ->firstOrFail();

        return Appointment::query()->create(array_merge([
            'patient_id' => $resources['patient']->id,
            'dentist_id' => $resources['dentist']->id,
            'office_id' => $resources['office']->id,
            'status_id' => $scheduledStatus->id,
            'starts_at' => '2026-12-15 09:00:00',
            'ends_at' => '2026-12-15 10:00:00',
            'reason' => 'Consulta de prueba',
        ], $overrides));
    }

    private function validAppointmentData(array $resources): array
    {
        return [
            'patient_id' => $resources['patient']->id,
            'dentist_id' => $resources['dentist']->id,
            'office_id' => $resources['office']->id,
            'starts_at' => '2026-12-15 09:00:00',
            'ends_at' => '2026-12-15 10:00:00',
            'reason' => 'Consulta general',
        ];
    }
}
