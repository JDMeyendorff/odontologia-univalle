<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_pacientes', function (Blueprint $table) {
            $table->unsignedInteger('id_paciente')->primary();
            $table->string('nombre', 40);
            $table->string('email', 60)->nullable();
            $table->string('direccion', 80);
            $table->unsignedBigInteger('telefono');
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('tbl_pacientes');
    }
};