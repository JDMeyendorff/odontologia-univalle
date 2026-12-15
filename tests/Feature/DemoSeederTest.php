<?php

namespace Tests\Feature;

use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seeder_creates_expected_demo_records(): void
    {
        $this->seed(DemoSeeder::class);

        $this->assertDatabaseCount('users', 3);
        $this->assertDatabaseCount('patients', 10);
        $this->assertDatabaseCount('specialties', 10);
        $this->assertDatabaseCount('dentists', 10);
        $this->assertDatabaseCount('dentist_specialty', 10);
        $this->assertDatabaseCount('offices', 10);
        $this->assertDatabaseCount('treatments', 10);
        $this->assertDatabaseCount('supplies', 10);
        $this->assertDatabaseCount('appointments', 20);
        $this->assertDatabaseCount('clinical_records', 10);
        $this->assertDatabaseCount('appointment_treatments', 10);
        $this->assertDatabaseCount('appointment_treatment_supplies', 10);

        $this->assertDatabaseCount('appointment_statuses', 4);

        $this->assertDatabaseHas('users', [
            'email' => 'admin.demo@odontologia.test',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'recepcion.demo@odontologia.test',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'odontologo.demo@odontologia.test',
        ]);
    }

    public function test_demo_seeder_creates_the_expected_appointment_status_distribution(): void
    {
        $this->seed(DemoSeeder::class);

        $this->assertDatabaseCount('appointments', 20);

        $this->assertEquals(10, $this->countAppointmentsByStatus('completed'));
        $this->assertEquals(4, $this->countAppointmentsByStatus('scheduled'));
        $this->assertEquals(3, $this->countAppointmentsByStatus('cancelled'));
        $this->assertEquals(3, $this->countAppointmentsByStatus('no_show'));
    }

    public function test_demo_seeder_can_run_twice_without_creating_duplicates(): void
    {
        $this->seed(DemoSeeder::class);
        $this->seed(DemoSeeder::class);

        $this->assertDatabaseCount('users', 3);
        $this->assertDatabaseCount('patients', 10);
        $this->assertDatabaseCount('specialties', 10);
        $this->assertDatabaseCount('dentists', 10);
        $this->assertDatabaseCount('dentist_specialty', 10);
        $this->assertDatabaseCount('offices', 10);
        $this->assertDatabaseCount('treatments', 10);
        $this->assertDatabaseCount('supplies', 10);
        $this->assertDatabaseCount('appointments', 20);
        $this->assertDatabaseCount('clinical_records', 10);
        $this->assertDatabaseCount('appointment_treatments', 10);
        $this->assertDatabaseCount('appointment_treatment_supplies', 10);
        $this->assertDatabaseCount('appointment_statuses', 4);
    }

    private function countAppointmentsByStatus(string $code): int
    {
        return \DB::table('appointments')
            ->join(
                'appointment_statuses',
                'appointments.status_id',
                '=',
                'appointment_statuses.id'
            )
            ->where('appointment_statuses.code', $code)
            ->count();
    }
}
