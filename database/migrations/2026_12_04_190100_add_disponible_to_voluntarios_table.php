<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('voluntarios', 'disponible')) {
            Schema::table('voluntarios', function (Blueprint $table) {
                $table->boolean('disponible')->default(true)->after('area_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('voluntarios', 'disponible')) {
            Schema::table('voluntarios', function (Blueprint $table) {
                $table->dropColumn('disponible');
            });
        }
    }
};
