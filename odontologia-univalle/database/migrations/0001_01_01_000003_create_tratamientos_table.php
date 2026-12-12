<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {Schema::create('tbl_tratamientos', function (Blueprint $table) {
            $table->unsignedInteger('id_tratamiento')->primary();
            $table->string('nombre', 35);
            $table->string('descripcion', 600)->nullable();
            $table->decimal('costo', 12, 2);
            $table->timestamps();
        });
    }
public function down(): void
    {
        Schema::dropIfExists('tbl_tratamientos');
    }
};


