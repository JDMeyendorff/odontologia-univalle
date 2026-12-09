<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinical_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->unique()->constrained()->restrictOnDelete();
            $table->text('diagnosis')->nullable();
            $table->longText('clinical_notes')->nullable();
            $table->dateTime('recorded_at');
            $table->timestamps();
        });

        Schema::create('appointment_treatments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained()->restrictOnDelete();
            $table->foreignId('treatment_id')->constrained()->restrictOnDelete();
            $table->decimal('quantity', 8, 2)->default(1);
            $table->decimal('unit_price_charged', 12, 2);
            $table->text('observations')->nullable();
            $table->timestamps();

            $table->index(['appointment_id', 'treatment_id'], 'appointment_treatments_lookup_index');
        });

        Schema::create('appointment_treatment_supplies', function (Blueprint $table) {
            $table->foreignId('appointment_treatment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('supply_id')->constrained()->restrictOnDelete();
            $table->decimal('quantity_used', 12, 3);
            $table->primary(['appointment_treatment_id', 'supply_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointment_treatment_supplies');
        Schema::dropIfExists('appointment_treatments');
        Schema::dropIfExists('clinical_records');
    }
};
