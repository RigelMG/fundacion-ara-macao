<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('personas', function (Blueprint $table) {
        $table->id();
        $table->string('nombre');
        $table->string('identidad')->unique();
        $table->string('telefono');
        $table->string('correo');
        $table->string('direccion');
        $table->date('fecha_ingreso');
        $table->string('tipo');
        $table->json('areas')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personas');
    }
};
