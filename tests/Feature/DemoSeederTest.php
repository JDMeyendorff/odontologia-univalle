<?php

namespace Tests\Feature;

use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seeder_can_run_twice_without_creating_duplicates(): void
    {
        $this->seed(DemoSeeder::class);
        $this->seed(DemoSeeder::class);

        $this->assertDatabaseCount('users', 3);
        $this->assertDatabaseCount('patients', 1);
        $this->assertDatabaseCount('dentists', 1);
        $this->assertDatabaseCount('offices', 1);
        $this->assertDatabaseCount('specialties', 1);
        $this->assertDatabaseCount('dentist_specialty', 1);
        $this->assertDatabaseCount('treatments', 2);
        $this->assertDatabaseCount('appointments', 2);
        $this->assertDatabaseCount('clinical_records', 1);
        $this->assertDatabaseCount('appointment_treatments', 2);
    }
}
