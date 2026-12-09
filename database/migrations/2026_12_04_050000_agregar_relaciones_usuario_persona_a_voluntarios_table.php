<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('voluntarios', function (Blueprint $table) {
            if (!Schema::hasColumn('voluntarios', 'user_id')) {
                $table->foreignId('user_id')->nullable()->unique()->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('voluntarios', 'persona_id')) {
                $table->foreignId('persona_id')->nullable()->unique()->constrained('personas')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('voluntarios', function (Blueprint $table) {
            if (Schema::hasColumn('voluntarios', 'persona_id')) {
                $table->dropForeign(['persona_id']);
                $table->dropUnique(['persona_id']);
                $table->dropColumn('persona_id');
            }
        });
    }
};
