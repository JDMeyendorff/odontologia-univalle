<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\AppointmentStatus;
use App\Models\Dentist;
use App\Models\Office;
use App\Models\Patient;
use App\Models\Specialty;
use App\Models\Supply;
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
            foreach ([
                ['Administrador Demo', 'admin.demo@odontologia.test', User::ROLE_ADMIN],
                ['Recepción Demo', 'recepcion.demo@odontologia.test', User::ROLE_RECEPTION],
                ['Odontólogo Demo', 'odontologo.demo@odontologia.test', User::ROLE_DENTIST],
            ] as [$name, $email, $role]) {
                $user = User::updateOrCreate(
                    ['email' => $email],
                    ['name' => $name, 'password' => 'Demo2026!']
                );

                $user->forceFill(['role' => $role])->save();
            }

            // Diez especialidades.
            $specialtyNames = [
                'Odontología general',
                'Ortodoncia',
                'Endodoncia',
                'Periodoncia',
                'Odontopediatría',
                'Cirugía oral',
                'Rehabilitación oral',
                'Estética dental',
                'Implantología',
                'Patología oral',
            ];

            $specialties = collect($specialtyNames)->map(
                fn ($name, $i) => Specialty::updateOrCreate(
                    ['name' => $name],
                    ['description' => 'Especialidad de demostración número '.($i + 1).'.']
                )
            )->values();

            // Diez odontólogos.
            $dentistNames = [
                ['Laura', 'Gómez Demo'],
                ['Andrés', 'Martínez Demo'],
                ['Camila', 'Rodríguez Demo'],
                ['Santiago', 'López Demo'],
                ['Valentina', 'Hernández Demo'],
                ['Daniel', 'García Demo'],
                ['Mariana', 'Torres Demo'],
                ['Felipe', 'Ramírez Demo'],
                ['Isabella', 'Castro Demo'],
                ['Juan', 'Moreno Demo'],
            ];

            $dentists = collect($dentistNames)->map(function ($name, $i) {
                return Dentist::updateOrCreate(
                    ['professional_license' => sprintf('DEMO-OD-%03d', $i + 1)],
                    [
                        'first_name' => $name[0],
                        'last_name' => $name[1],
                        'phone' => sprintf('300000%04d', $i + 1),
                        'email' => sprintf('odontologo%02d.demo@odontologia.test', $i + 1),
                        'hire_date' => now()->subYears(($i % 5) + 1)->toDateString(),
                        'is_active' => $i < 8,
                    ]
                );
            })->values();

            // Diez relaciones odontólogo-especialidad.
            foreach ($dentists as $i => $dentist) {
                $dentist->specialties()->syncWithoutDetaching([
                    $specialties[$i]->id,
                ]);
            }

            // Diez pacientes.
            $patientNames = [
                ['Carlos', 'Paciente Demo'],
                ['Ana', 'Martínez'],
                ['Luis', 'Fernández'],
                ['Sofía', 'Ramírez'],
                ['Mateo', 'Torres'],
                ['Lucía', 'Castro'],
                ['Samuel', 'Moreno'],
                ['Valeria', 'Díaz'],
                ['Sebastián', 'Vargas'],
                ['Gabriela', 'Rojas'],
            ];

            $patients = collect($patientNames)->map(function ($name, $i) {
                return Patient::updateOrCreate(
                    [
                        'document_type' => 'CC',
                        'document_number' => (string) (1000000001 + $i),
                    ],
                    [
                        'first_name' => $name[0],
                        'last_name' => $name[1],
                        'patient_type' => ['external', 'student', 'teacher'][$i % 3],
                        'gender' => ['M', 'F', null][$i % 3],
                        'birth_date' => now()->subYears(20 + $i * 3)->toDateString(),
                        'email' => sprintf('paciente%02d.demo@odontologia.test', $i + 1),
                        'phone' => sprintf('310000%04d', $i + 1),
                        'address' => sprintf('Dirección ficticia %d, Palmira', $i + 1),
                        'is_active' => $i < 8,
                    ]
                );
            })->values();

            // Diez consultorios.
            $offices = collect(range(1, 10))->map(
                fn ($i) => Office::updateOrCreate(
                    ['number' => sprintf('DEMO-%02d', $i)],
                    [
                        'location' => "Área de demostración {$i}",
                        'is_active' => $i < 9,
                    ]
                )
            )->values();

            // Diez procedimientos.
            $treatmentNames = [
                'Profilaxis dental demo',
                'Restauración dental demo',
                'Aplicación de flúor',
                'Sellantes dentales',
                'Extracción simple',
                'Endodoncia',
                'Blanqueamiento dental',
                'Control periodontal',
                'Radiografía dental',
                'Consulta odontológica',
            ];

            $treatments = collect($treatmentNames)->map(
                fn ($name, $i) => Treatment::updateOrCreate(
                    ['name' => $name],
                    [
                        'description' => 'Procedimiento ficticio de demostración número '.($i + 1).'.',
                        'base_price' => 50000 + ($i * 15000),
                        'estimated_duration_minutes' => 20 + ($i * 5),
                        'is_active' => $i < 9,
                    ]
                )
            )->values();

            // Diez insumos. Se conservan sus IDs reales.
            $supplyNames = [
                'Guantes de nitrilo demo',
                'Mascarillas demo',
                'Resina dental demo',
                'Anestésico local demo',
                'Gasas demo',
                'Flúor demo',
                'Alginato demo',
                'Eyectores demo',
                'Agujas odontológicas demo',
                'Pasta profiláctica demo',
            ];

            $supplies = collect($supplyNames)->map(
                fn ($name, $i) => Supply::updateOrCreate(
                    ['name' => $name],
                    [
                        'quantity_on_hand' => 10 + ($i * 5),
                        'unit_of_measure' => $i % 2 === 0 ? 'unidad' : 'paquete',
                        'is_active' => $i < 9,
                    ]
                )
            )->values();

            $statusIds = AppointmentStatus::query()->pluck('id', 'code');

            // Veinte citas: 10 realizadas, 4 programadas,
            // 3 canceladas y 3 con inasistencia.
            $appointmentDefinitions = [
                ...array_fill(0, 10, 'completed'),
                ...array_fill(0, 4, 'scheduled'),
                ...array_fill(0, 3, 'cancelled'),
                ...array_fill(0, 3, 'no_show'),
            ];

            foreach ($appointmentDefinitions as $i => $statusCode) {
                // Las citas utilizan únicamente recursos activos.
                $patient = $patients[$i % 8];
                $dentist = $dentists[$i % 8];
                $office = $offices[$i % 8];

                // Se adoptan los motivos de las dos citas originales.
                $reason = match ($i) {
                    0 => 'Control y tratamiento odontológico de demostración',
                    10 => 'Valoración odontológica de demostración',
                    default => sprintf('Cita de demostración %02d', $i + 1),
                };

                // Las citas realizadas quedan en fechas pasadas;
                // las programadas y canceladas quedan en fechas futuras.
                $startsAt = match (true) {
                    $i === 0 => now()->subDay()->setTime(9, 0),
                    $i === 10 => now()->addDay()->setTime(10, 0),
                    $i < 10 => now()->subDays($i + 1)->setTime(9, 0),
                    $i >= 17 => now()->subDays($i - 6)->setTime(10, 0),
                    default => now()->addDays($i - 9)->setTime(10, 0),
                };

                // La identidad de cada cita no depende de su fecha.
                $appointment = Appointment::query()->firstOrNew([
                    'patient_id' => $patient->id,
                    'dentist_id' => $dentist->id,
                    'reason' => $reason,
                ]);

                $appointment->fill([
                    'office_id' => $office->id,
                    'status_id' => $statusIds[$statusCode],
                    'starts_at' => $startsAt,
                    'ends_at' => $startsAt->copy()->addMinutes(60),
                    'reason' => $reason,
                ]);

                $appointment->save();

                if ($statusCode !== 'completed') {
                    continue;
                }

                // Diez historias clínicas, solo para citas realizadas.
                // updateOrCreate mantiene una única historia por cita.
                $appointment->clinicalRecord()->updateOrCreate(
                    ['appointment_id' => $appointment->id],
                    [
                        'diagnosis' => 'Diagnóstico ficticio de demostración número '.($i + 1).'.',
                        'clinical_notes' => 'Notas clínicas de demostración para la atención número '.($i + 1).'.',
                        'recorded_at' => $startsAt->copy()->addMinutes(45),
                    ]
                );

                // Se conservan los dos procedimientos de la primera cita
                // y se crean otros ocho en las siguientes citas realizadas.
                $treatmentIndexes = match ($i) {
                    0 => [0, 1],
                    1, 2, 3, 4, 5, 6, 7, 8 => [$i + 1],
                    default => [],
                };

                foreach ($treatmentIndexes as $treatmentIndex) {
                    $treatment = $treatments[$treatmentIndex];

                    $appointmentTreatment = $appointment->treatments()->updateOrCreate(
                        ['treatment_id' => $treatment->id],
                        [
                            'quantity' => 1 + ($treatmentIndex % 3),
                            'unit_price_charged' => $treatment->base_price,
                            'observations' => 'Procedimiento ficticio de demostración número '.($treatmentIndex + 1).'.',
                        ]
                    );

                    // Se utiliza el ID real del insumo correspondiente.
                    DB::table('appointment_treatment_supplies')->updateOrInsert(
                        [
                            'appointment_treatment_id' => $appointmentTreatment->id,
                            'supply_id' => $supplies[$treatmentIndex]->id,
                        ],
                        ['quantity_used' => 1 + ($treatmentIndex % 2)]
                    );
                }
            }
        });

        $this->command?->info(
            'Datos de demostración creados o actualizados correctamente.'
        );
    }
}