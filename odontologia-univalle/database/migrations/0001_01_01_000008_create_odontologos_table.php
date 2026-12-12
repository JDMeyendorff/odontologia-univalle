<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_odontologos', function (Blueprint $table) {
            $table->unsignedInteger('id_odontologo')->primary();
            $table->string('nombre', 40);
            $table->unsignedBigInteger('registro_profesional');
            $table->unsignedBigInteger('telefono');
            $table->string('email', 60)->nullable();
            $table->unsignedInteger('id_especialidad');
            $table->timestamps();

            $table->foreign('id_especialidad', 'fk_odontologos_especialidades')
                ->references('id_especialidad')
                ->on('tbl_especialidades');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_odontologos');
    }
};