<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\AppointmentStatus;
use App\Models\Dentist;
use App\Models\Office;
use App\Models\Patient;
use App\Models\Specialty;
use App\Models\Treatment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            $this->command?->warn(
                'DemoSeeder solo puede ejecutarse en entornos local o testing.'
            );

            return;
        }

        $this->call(AppointmentStatusSeeder::class);

        DB::transaction(function (): void {
            // Usuarios de demostración.
            $users = [
                [
                    'name' => 'Administrador Demo',
                    'email' => 'admin.demo@odontologia.test',
                    'role' => User::ROLE_ADMIN,
                ],
                [
                    'name' => 'Recepción Demo',
                    'email' => 'recepcion.demo@odontologia.test',
                    'role' => User::ROLE_RECEPTION,
                ],
                [
                    'name' => 'Odontólogo Demo',
                    'email' => 'odontologo.demo@odontologia.test',
                    'role' => User::ROLE_DENTIST,
                ],
            ];

            foreach ($users as $data) {
                $user = User::updateOrCreate(
                    ['email' => $data['email']],
                    [
                        'name' => $data['name'],
                        'password' => 'Demo2026!',
                    ]
                );

                $user->forceFill(['role' => $data['role']])->save();
            }

            // Especialidad.
            $specialty = Specialty::updateOrCreate(
                ['name' => 'Odontología general'],
                ['description' => 'Atención odontológica general de demostración.']
            );

            // Odontólogo.
            $dentist = Dentist::updateOrCreate(
                ['professional_license' => 'DEMO-OD-001'],
                [
                    'first_name' => 'Laura',
                    'last_name' => 'Gómez Demo',
                    'phone' => '3000000001',
                    'email' => 'odontologa.demo@odontologia.test',
                    'hire_date' => now()->subYears(3)->toDateString(),
                    'is_active' => true,
                ]
            );

            $dentist->specialties()->syncWithoutDetaching([$specialty->id]);

            // Paciente.
            $patient = Patient::updateOrCreate(
                [
                    'document_type' => 'CC',
                    'document_number' => '1000000001',
                ],
                [
                    'first_name' => 'Carlos',
                    'last_name' => 'Paciente Demo',
                    'patient_type' => 'external',
                    'gender' => 'M',
                    'birth_date' => '1995-05-15',
                    'email' => 'paciente.demo@odontologia.test',
                    'phone' => '3000000002',
                    'address' => 'Dirección ficticia de demostración',
                    'is_active' => true,
                ]
            );

            // Consultorio.
            $office = Office::updateOrCreate(
                ['number' => 'DEMO-01'],
                [
                    'location' => 'Consultorio de demostración',
                    'is_active' => true,
                ]
            );

            // Procedimientos.
            $cleaning = Treatment::updateOrCreate(
                ['name' => 'Profilaxis dental demo'],
                [
                    'description' => 'Limpieza dental preventiva de demostración.',
                    'base_price' => 80000,
                    'estimated_duration_minutes' => 30,
                    'is_active' => true,
                ]
            );

            $restoration = Treatment::updateOrCreate(
                ['name' => 'Restauración dental demo'],
                [
                    'description' => 'Restauración dental de demostración.',
                    'base_price' => 120000,
                    'estimated_duration_minutes' => 45,
                    'is_active' => true,
                ]
            );

            $completedStatus = AppointmentStatus::where('code', 'completed')
                ->firstOrFail();

            $scheduledStatus = AppointmentStatus::where('code', 'scheduled')
                ->firstOrFail();

            // Cita realizada el día anterior.
            $completedStartsAt = now()->subDay()->setTime(9, 0);

            $completedAppointment = Appointment::updateOrCreate(
                [
                    'patient_id' => $patient->id,
                    'dentist_id' => $dentist->id,
                    'starts_at' => $completedStartsAt,
                ],
                [
                    'office_id' => $office->id,
                    'status_id' => $completedStatus->id,
                    'ends_at' => $completedStartsAt->copy()->addMinutes(60),
                    'reason' => 'Control y tratamiento odontológico de demostración',
                ]
            );

            // Registro clínico único para esa cita.
            $completedAppointment->clinicalRecord()->updateOrCreate(
                ['appointment_id' => $completedAppointment->id],
                [
                    'diagnosis' => 'Gingivitis leve y lesión cariosa.',
                    'clinical_notes' => 'Se realiza profilaxis y restauración. Paciente tolera adecuadamente los procedimientos.',
                    'recorded_at' => now(),
                ]
            );

            // Dos procedimientos asociados a la misma cita.
            $completedAppointment->treatments()->updateOrCreate(
                ['treatment_id' => $cleaning->id],
                [
                    'quantity' => 1,
                    'unit_price_charged' => 80000,
                    'observations' => 'Profilaxis realizada durante la consulta.',
                ]
            );

            $completedAppointment->treatments()->updateOrCreate(
                ['treatment_id' => $restoration->id],
                [
                    'quantity' => 1,
                    'unit_price_charged' => 120000,
                    'observations' => 'Restauración realizada durante la consulta.',
                ]
            );

            // Cita programada para el día siguiente.
            $scheduledStartsAt = now()->addDay()->setTime(10, 0);

            Appointment::updateOrCreate(
                [
                    'patient_id' => $patient->id,
                    'dentist_id' => $dentist->id,
                    'starts_at' => $scheduledStartsAt,
                ],
                [
                    'office_id' => $office->id,
                    'status_id' => $scheduledStatus->id,
                    'ends_at' => $scheduledStartsAt->copy()->addMinutes(30),
                    'reason' => 'Valoración odontológica de demostración',
                ]
            );
        });

        $this->command?->info('Datos de demostración creados o actualizados correctamente.');
    }
}