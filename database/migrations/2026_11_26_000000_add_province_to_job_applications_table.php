<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('job_applications', 'province')) {
            Schema::table('job_applications', function (Blueprint $table) {
                $table->string('province', 50)->nullable()->after('address');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('job_applications', 'province')) {
            Schema::table('job_applications', function (Blueprint $table) {
                $table->dropColumn('province');
            });
        }
    }
};
