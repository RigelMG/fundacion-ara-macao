<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('voluntarios', function (Blueprint $table) {
            if (!Schema::hasColumn('voluntarios', 'descripcion')) {
                $table->string('descripcion', 220)->nullable();
            }
            if (!Schema::hasColumn('voluntarios', 'experiencia')) {
                $table->unsignedTinyInteger('experiencia')->default(2);
            }
            if (!Schema::hasColumn('voluntarios', 'area_id')) {
                $table->foreignId('area_id')->nullable()->constrained('areas')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('voluntarios', function (Blueprint $table) {
            if (Schema::hasColumn('voluntarios', 'area_id')) {
                $table->dropConstrainedForeignId('area_id');
            }
            $columns = [];
            foreach (['descripcion', 'experiencia'] as $column) {
                if (Schema::hasColumn('voluntarios', $column)) {
                    $columns[] = $column;
                }
            }
            if ($columns) {
                $table->dropColumn($columns);
            }
        });
    }
};
