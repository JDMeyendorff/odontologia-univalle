<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_citas', function (Blueprint $table) {
            $table->unsignedInteger('codigo_cita')->primary();
            $table->date('fecha');
            $table->string('hora', 8);
            $table->string('hora_fin', 8)->nullable();
            $table->decimal('costo_total', 12, 2);
            $table->unsignedInteger('id_paciente');
            $table->unsignedInteger('id_odontologo');
            $table->unsignedInteger('numero_consultorio');
            $table->unsignedInteger('id_estado');
            $table->timestamps();

            $table->foreign('id_paciente', 'fk_citas_pacientes')
                ->references('id_paciente')
                ->on('tbl_pacientes');

            $table->foreign('id_odontologo', 'fk_citas_odontologos')
                ->references('id_odontologo')
                ->on('tbl_odontologos');

            $table->foreign('numero_consultorio', 'fk_citas_consultorios')
                ->references('numero')
                ->on('tbl_consultorios');

            $table->foreign('id_estado', 'fk_citas_estados')
                ->references('id_estado')
                ->on('tbl_estados');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_citas');
    }
};