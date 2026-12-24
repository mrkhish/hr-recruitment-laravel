<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('positions', 'category')) {
            Schema::table('positions', function (Blueprint $table) {
                $table->string('category', 20)->nullable()->index(); // manager | expert | null = هر دو
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('positions', 'category')) {
            Schema::table('positions', function (Blueprint $table) {
                $table->dropColumn('category');
            });
        }
    }
};
