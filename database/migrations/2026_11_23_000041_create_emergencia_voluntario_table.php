<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emergencia_voluntario', function (Blueprint $table) {
            $table->id();

            $table->foreignId('emergencia_id')
                ->constrained('emergencias')
                ->cascadeOnDelete();

            $table->foreignId('voluntario_id')
                ->constrained('voluntarios')
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emergencia_voluntario');
    }
};
