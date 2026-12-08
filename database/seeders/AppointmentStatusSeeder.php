<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AppointmentStatusSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        foreach ([
            ['code' => 'scheduled', 'name' => 'Programada', 'releases_slot' => false],
            ['code' => 'completed', 'name' => 'Realizada', 'releases_slot' => false],
            ['code' => 'cancelled', 'name' => 'Cancelada', 'releases_slot' => true],
            ['code' => 'no_show', 'name' => 'No asistió', 'releases_slot' => false],
        ] as $status) {
            DB::table('appointment_statuses')->updateOrInsert(
                ['code' => $status['code']],
                [...$status, 'updated_at' => $now, 'created_at' => $now],
            );
        }
    }
}
