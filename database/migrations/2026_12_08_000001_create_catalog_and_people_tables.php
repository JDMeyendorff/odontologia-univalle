<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('document_type', 12);
            $table->string('document_number', 30);
            $table->string('first_name', 80);
            $table->string('last_name', 80);
            $table->string('patient_type', 20); // student, teacher, external
            $table->string('gender', 20)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('email', 150)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('address', 180)->nullable();
            $table->timestamps();

            $table->unique(['document_type', 'document_number'], 'patients_document_unique');
            $table->index(['last_name', 'first_name'], 'patients_name_index');
        });

        Schema::create('specialties', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80)->unique();
            $table->string('description', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('dentists', function (Blueprint $table) {
            $table->id();
            $table->string('first_name', 80);
            $table->string('last_name', 80);
            $table->string('professional_license', 60)->unique();
            $table->string('phone', 30)->nullable();
            $table->string('email', 150)->nullable();
            $table->date('hire_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('dentist_specialty', function (Blueprint $table) {
            $table->foreignId('dentist_id')->constrained()->cascadeOnDelete();
            $table->foreignId('specialty_id')->constrained()->restrictOnDelete();
            $table->primary(['dentist_id', 'specialty_id']);
        });

        Schema::create('offices', function (Blueprint $table) {
            $table->id();
            $table->string('number', 20)->unique();
            $table->string('location', 120)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('treatments', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->text('description')->nullable();
            $table->decimal('base_price', 12, 2)->default(0);
            $table->unsignedSmallInteger('estimated_duration_minutes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('appointment_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name', 60)->unique();
            $table->boolean('releases_slot')->default(false);
            $table->timestamps();
        });

        Schema::create('supplies', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->decimal('quantity_on_hand', 12, 3)->default(0);
            $table->string('unit_of_measure', 30);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplies');
        Schema::dropIfExists('appointment_statuses');
        Schema::dropIfExists('treatments');
        Schema::dropIfExists('offices');
        Schema::dropIfExists('dentist_specialty');
        Schema::dropIfExists('dentists');
        Schema::dropIfExists('specialties');
        Schema::dropIfExists('patients');
    }
};
