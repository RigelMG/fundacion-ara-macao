<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventarios', function (Blueprint $table) {
            $table->id();
            $table->string('articulo');
            $table->string('categoria');
            $table->unsignedInteger('cantidad')->default(1);
            $table->string('estado');
            $table->string('ubicacion');

            $table->foreignId('voluntario_id')
                ->nullable()
                ->constrained('voluntarios')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventarios');
    }
};