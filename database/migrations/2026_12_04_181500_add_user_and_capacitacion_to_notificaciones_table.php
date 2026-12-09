<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('notificaciones')) {
            return;
        }

        Schema::table('notificaciones', function (Blueprint $table) {
            if (!Schema::hasColumn('notificaciones', 'user_id')) {
                $table->foreignId('user_id')
                    ->nullable()
                    ->constrained('users')
                    ->cascadeOnDelete();
            }

            if (!Schema::hasColumn('notificaciones', 'capacitacion_id')) {
                $table->foreignId('capacitacion_id')
                    ->nullable()
                    ->constrained('capacitaciones')
                    ->cascadeOnDelete();
            }

            if (!Schema::hasColumn('notificaciones', 'leida')) {
                $table->boolean('leida')->default(false);
            }
        });
    }

    public function down(): void
    {
        //
    }
};
