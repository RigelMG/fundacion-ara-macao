<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('notificaciones')) {
            Schema::create('notificaciones', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')
                    ->nullable()
                    ->constrained('users')
                    ->cascadeOnDelete();
                $table->foreignId('capacitacion_id')
                    ->nullable()
                    ->constrained('capacitaciones')
                    ->cascadeOnDelete();
                $table->boolean('leida')->default(false);
                $table->string('estado', 20)->default('pendiente');
                $table->timestamps();

                $table->unique(
                    ['user_id', 'capacitacion_id'],
                    'notificaciones_user_capacitacion_unique'
                );
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('notificaciones');
    }
};
