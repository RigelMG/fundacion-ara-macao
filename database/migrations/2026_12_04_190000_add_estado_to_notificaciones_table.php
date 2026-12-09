<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('notificaciones', 'estado')) {
            Schema::table('notificaciones', function (Blueprint $table) {
                $table->string('estado', 20)->default('pendiente')->after('leida');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('notificaciones', 'estado')) {
            Schema::table('notificaciones', function (Blueprint $table) {
                $table->dropColumn('estado');
            });
        }
    }
};
