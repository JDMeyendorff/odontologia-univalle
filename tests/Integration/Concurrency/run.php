<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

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
    fwrite(
        STDERR,
        "ERROR: esta prueba solo puede usar MariaDB odontologia_univalle_test.\n"
    );

    exit(2);
}

/*
 * Generate isolated identifiers for this execution.
 */
$token = bin2hex(random_bytes(6));
$now = now();

$barrierDirectory = sys_get_temp_dir().'/odontologia-concurrency-'.$token;

$patientIds = [];
$dentistId = null;
$officeIds = [];
$lockHeld = false;
$processes = [];

if (! mkdir($barrierDirectory, 0700)) {
    fwrite(STDERR, "ERROR: no se pudo crear el directorio de sincronización.\n");

    exit(1);
}

try {
    /*
     * Create isolated fixtures for this execution.
     */
    $connection->beginTransaction();

    $patientIds[] = DB::table('patients')->insertGetId([
        'document_type' => 'CC',
        'document_number' => "CONC-{$token}-01",
        'first_name' => 'Paciente',
        'last_name' => "Concurrente {$token} Uno",
        'patient_type' => 'external',
        'is_active' => true,
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    $patientIds[] = DB::table('patients')->insertGetId([
        'document_type' => 'CC',
        'document_number' => "CONC-{$token}-02",
        'first_name' => 'Paciente',
        'last_name' => "Concurrente {$token} Dos",
        'patient_type' => 'external',
        'is_active' => true,
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    $dentistId = DB::table('dentists')->insertGetId([
        'first_name' => 'Odontologo',
        'last_name' => "Concurrente {$token}",
        'professional_license' => "CONC-{$token}",
        'is_active' => true,
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    $officeIds[] = DB::table('offices')->insertGetId([
        'number' => "C-{$token}-01",
        'location' => 'Prueba de concurrencia',
        'is_active' => true,
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    $officeIds[] = DB::table('offices')->insertGetId([
        'number' => "C-{$token}-02",
        'location' => 'Prueba de concurrencia',
        'is_active' => true,
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    $connection->commit();

    /*
     * Hold the shared dentist row lock while both workers prepare.
     */
    $connection->beginTransaction();

    DB::table('dentists')
        ->where('id', $dentistId)
        ->lockForUpdate()
        ->first();

    $lockHeld = true;

    /*
     * Start two independent PHP processes.
     */
    $workerPath = __DIR__.'/worker.php';
    $phpBinary = PHP_BINARY;

    foreach ([0, 1] as $index) {
        $readyFile = $barrierDirectory.'/worker-'.($index + 1).'.ready';

        $command = [
            $phpBinary,
            $workerPath,
            (string) $patientIds[$index],
            (string) $dentistId,
            (string) $officeIds[$index],
            $token,
            $readyFile,
        ];

        $descriptors = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $process = proc_open(
            $command,
            $descriptors,
            $pipes,
            $projectRoot
        );

        if (! is_resource($process)) {
            throw new RuntimeException(
                'No fue posible iniciar el proceso trabajador '.($index + 1).'.'
            );
        }

        fclose($pipes[0]);

        stream_set_blocking($pipes[1], false);
        stream_set_blocking($pipes[2], false);

        $processes[] = [
            'process' => $process,
            'stdout' => $pipes[1],
            'stderr' => $pipes[2],
            'output' => '',
            'errors' => '',
            'exit_code' => null,
        ];
    }

    /*
     * Wait until both workers have bootstrapped Laravel.
     */
    $deadline = microtime(true) + 15;

    while (
        ! file_exists($barrierDirectory.'/worker-1.ready')
        || ! file_exists($barrierDirectory.'/worker-2.ready')
    ) {
        if (microtime(true) >= $deadline) {
            throw new RuntimeException(
                'Los dos trabajadores no alcanzaron el punto de preparación en 15 segundos.'
            );
        }

        usleep(50000);
    }

    /*
     * Release both workers through a shared start barrier.
     */
    $startFile = $barrierDirectory.'/start';

    if (file_put_contents($startFile, 'START', LOCK_EX) === false) {
        throw new RuntimeException(
            'No fue posible liberar la barrera de inicio.'
        );
    }

    /*
     * Give both workers time to reach the shared dentist lock.
     */
    usleep(150000);

    /*
     * Release the dentist lock so both workers can compete.
     */
    $connection->commit();
    $lockHeld = false;

    /*
     * Collect worker results without blocking indefinitely.
     */
    $deadline = microtime(true) + 30;

    while (true) {
        $allFinished = true;

        foreach ($processes as $index => $worker) {
            if ($worker['exit_code'] !== null) {
                continue;
            }

            $allFinished = false;

            $stdout = stream_get_contents($worker['stdout']);
            $stderr = stream_get_contents($worker['stderr']);

            $processes[$index]['output'] .= $stdout === false ? '' : $stdout;
            $processes[$index]['errors'] .= $stderr === false ? '' : $stderr;

            $status = proc_get_status($worker['process']);

            if (! $status['running']) {
                /*
                 * Read any remaining output after process termination.
                 */
                $stdout = stream_get_contents($worker['stdout']);
                $stderr = stream_get_contents($worker['stderr']);

                $processes[$index]['output'] .= $stdout === false ? '' : $stdout;
                $processes[$index]['errors'] .= $stderr === false ? '' : $stderr;

                $processes[$index]['exit_code'] = $status['exitcode'];
            }
        }

        if ($allFinished) {
            break;
        }

        if (microtime(true) >= $deadline) {
            throw new RuntimeException(
                'Tiempo agotado: los trabajadores no finalizaron en 30 segundos.'
            );
        }

        usleep(20000);
    }

    /*
     * Close completed worker resources.
     */
    foreach ($processes as $index => $worker) {
        foreach (['stdout', 'stderr'] as $pipe) {
            if (is_resource($worker[$pipe])) {
                fclose($worker[$pipe]);
            }

            $processes[$index][$pipe] = null;
        }

        if (is_resource($worker['process'])) {
            proc_close($worker['process']);
        }

        $processes[$index]['process'] = null;
    }

    /*
     * Validate worker results.
     */
    $successes = [];
    $rejections = [];
    $errors = [];

    foreach ($processes as $index => $worker) {
        $workerNumber = $index + 1;
        $output = trim($worker['output']);
        $stderr = trim($worker['errors']);
        $exitCode = $worker['exit_code'];

        if ($exitCode !== 0) {
            $errors[] = "Worker {$workerNumber} terminó con código {$exitCode}: {$stderr}";

            continue;
        }

        if (preg_match('/^SUCCESS:(\d+)$/', $output, $matches)) {
            $successes[] = (int) $matches[1];

            continue;
        }

        if (str_starts_with($output, 'REJECTED:')) {
            $validationErrors = json_decode(
                substr($output, strlen('REJECTED:')),
                true
            );

            $expectedDentistError =
                'El odontólogo ya tiene una cita que se cruza con este horario.';

            if (
                ! is_array($validationErrors)
                || ! in_array(
                    $expectedDentistError,
                    $validationErrors['starts_at'] ?? [],
                    true
                )
            ) {
                $errors[] = "Worker {$workerNumber} fue rechazado por una razón diferente al solapamiento del odontólogo: {$output}";

                continue;
            }

            $rejections[] = $output;

            continue;
        }

        $errors[] = "Worker {$workerNumber} devolvió una respuesta inesperada: {$output} {$stderr}";
    }

    /*
     * Verify the exact appointment stored in the database.
     */
    $storedAppointments = DB::table('appointments')
        ->where('dentist_id', $dentistId)
        ->where('reason', "Concurrency test {$token}")
        ->get();

    $validStoredAppointment = false;

    if (
        count($storedAppointments) === 1
        && count($successes) === 1
    ) {
        $storedAppointment = $storedAppointments->first();

        $validStoredAppointment =
            (int) $storedAppointment->id === $successes[0]
            && in_array((int) $storedAppointment->patient_id, $patientIds, true)
            && in_array((int) $storedAppointment->office_id, $officeIds, true);
    }

    if (
        count($successes) !== 1
        || count($rejections) !== 1
        || count($storedAppointments) !== 1
        || ! $validStoredAppointment
        || count($errors) > 0
    ) {
        throw new RuntimeException(
            'Prueba fallida. '
            .'Éxitos: '.count($successes).'; '
            .'rechazos válidos: '.count($rejections).'; '
            .'citas almacenadas: '.count($storedAppointments).'.'
            .($errors ? "\n".implode("\n", $errors) : '')
        );
    }

    echo "PASS: concurrencia controlada correctamente.\n";
    echo "Una reserva confirmada y otra rechazada por solapamiento.\n";
    echo "Cita creada: {$successes[0]}\n";
} finally {
    /*
     * Release any lock still held by the coordinator.
     */
    if ($lockHeld && $connection->transactionLevel() > 0) {
        $connection->rollBack();
    }

    /*
     * Terminate and close any remaining worker processes.
     */
    foreach ($processes as $worker) {
        if (is_resource($worker['process'])) {
            proc_terminate($worker['process']);
        }

        foreach (['stdout', 'stderr'] as $pipe) {
            if (isset($worker[$pipe]) && is_resource($worker[$pipe])) {
                fclose($worker[$pipe]);
            }
        }

        if (is_resource($worker['process'])) {
            proc_close($worker['process']);
        }
    }

    if ($connection->transactionLevel() > 0) {
        $connection->rollBack();
    }

    /*
     * Delete only fixtures belonging to this execution.
     */
    if ($dentistId !== null) {
        DB::table('appointments')
            ->where('dentist_id', $dentistId)
            ->where('reason', "Concurrency test {$token}")
            ->delete();

        DB::table('dentists')
            ->where('id', $dentistId)
            ->delete();
    }

    if ($officeIds !== []) {
        DB::table('offices')
            ->whereIn('id', $officeIds)
            ->delete();
    }

    if ($patientIds !== []) {
        DB::table('patients')
            ->whereIn('id', $patientIds)
            ->delete();
    }

    /*
     * Remove synchronization files.
     */
    foreach (glob($barrierDirectory.'/*') ?: [] as $file) {
        if (is_file($file)) {
            unlink($file);
        }
    }

    if (is_dir($barrierDirectory)) {
        rmdir($barrierDirectory);
    }
}
