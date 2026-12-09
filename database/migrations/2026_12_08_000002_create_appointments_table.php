<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->restrictOnDelete();
            $table->foreignId('dentist_id')->constrained()->restrictOnDelete();
            $table->foreignId('office_id')->constrained()->restrictOnDelete();
            $table->foreignId('status_id')->constrained('appointment_statuses')->restrictOnDelete();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->string('reason', 255)->nullable();
            $table->timestamps();

            $table->index(['patient_id', 'starts_at', 'ends_at'], 'appointments_patient_range_index');
            $table->index(['dentist_id', 'starts_at', 'ends_at'], 'appointments_dentist_range_index');
            $table->index(['office_id', 'starts_at', 'ends_at'], 'appointments_office_range_index');
            $table->index(['status_id', 'starts_at'], 'appointments_status_start_index');
        });

        // Enforced by MariaDB 10.11+ and MySQL 8.0.16+.
        DB::statement('ALTER TABLE appointments ADD CONSTRAINT chk_appointments_valid_interval CHECK (ends_at > starts_at)');
    }

    public function down(): void
    {
        // DROP CONSTRAINT is supported by MariaDB and MySQL 8.0.19+.
        DB::statement('ALTER TABLE appointments DROP CONSTRAINT chk_appointments_valid_interval');
        Schema::dropIfExists('appointments');
    }
};
