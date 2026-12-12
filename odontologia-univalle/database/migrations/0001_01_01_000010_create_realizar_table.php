<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_realizar', function (Blueprint $table) {
            $table->unsignedInteger('codigo_cita');
            $table->unsignedInteger('id_tratamiento');
            $table->string('detalles', 600)->nullable();
            $table->timestamps();

            $table->primary(['codigo_cita', 'id_tratamiento'], 'pk_codigo_cita_realizar');

            $table->foreign('codigo_cita', 'fk_realizar_citas')
                ->references('codigo_cita')
                ->on('tbl_citas');

            $table->foreign('id_tratamiento', 'fk_realizar_tratamientos')
                ->references('id_tratamiento')
                ->on('tbl_tratamientos');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_realizar');
    }
};