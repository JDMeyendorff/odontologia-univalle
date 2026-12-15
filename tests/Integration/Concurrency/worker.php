<?php

use App\Services\AppointmentBookingService;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

$projectRoot = dirname(__DIR__, 3);

require $projectRoot.'/vendor/autoload.php';

$app = require $projectRoot.'/bootstrap/app.php';

$app->make(Kernel::class)->bootstrap();

/*
 * Force the isolated MariaDB test database.
 */
config([
    'database.default' => 'mariadb',
    'database.connections.mariadb.database' => 'odontologia_univalle_test',
    'database.connections.mariadb.url' => null,
]);

DB::purge('mariadb');

$connection = DB::connection('mariadb');

if (
    $connection->getDriverName() !== 'mariadb'
    || $connection->getDatabaseName() !== 'odontologia_univalle_test'
) {
    fwrite(STDERR, "ERROR: conexión de base de datos no autorizada.\n");
    exit(2);
}

/*
 * Read and validate worker arguments.
 */
$patientId = (int) ($argv[1] ?? 0);
$dentistId = (int) ($argv[2] ?? 0);
$officeId = (int) ($argv[3] ?? 0);
$runToken = $argv[4] ?? '';
$readyFile = $argv[5] ?? '';

if (
    $patientId < 1
    || $dentistId < 1
    || $officeId < 1
    || ! preg_match('/^[a-f0-9]{12}$/', $runToken)
    || dirname($readyFile) !== sys_get_temp_dir().'/odontologia-concurrency-'.$runToken
    || ! in_array(
        basename($readyFile),
        ['worker-1.ready', 'worker-2.ready'],
        true
    )
) {
    fwrite(STDERR, "ERROR: argumentos de prueba inválidos.\n");
    exit(2);
}

/*
 * Notify the coordinator that Laravel is ready.
 */
if (file_put_contents($readyFile, 'READY', LOCK_EX) === false) {
    fwrite(STDERR, "ERROR: no se pudo crear la señal de preparación.\n");
    exit(1);
}

/*
 * Wait until the coordinator releases both workers.
 */
$startFile = dirname($readyFile).'/start';
$deadline = microtime(true) + 15;

while (! file_exists($startFile)) {
    if (microtime(true) >= $deadline) {
        fwrite(STDERR, "ERROR: tiempo agotado esperando la señal de inicio.\n");
        exit(1);
    }

    usleep(20000);
}

/*
 * Attempt the appointment booking.
 */
try {
    $appointment = app(AppointmentBookingService::class)->book([
        'patient_id' => $patientId,
        'dentist_id' => $dentistId,
        'office_id' => $officeId,
        'starts_at' => '2031-01-15 09:00:00',
        'ends_at' => '2031-01-15 10:00:00',
        'reason' => "Concurrency test {$runToken}",
    ]);

    echo "SUCCESS:{$appointment->id}\n";

    exit(0);
} catch (ValidationException $exception) {
    echo 'REJECTED:'.json_encode(
        $exception->errors(),
        JSON_UNESCAPED_UNICODE
    )."\n";

    exit(0);
} catch (Throwable $exception) {
    fwrite(STDERR, 'ERROR:'.$exception->getMessage()."\n");

    exit(1);
}
