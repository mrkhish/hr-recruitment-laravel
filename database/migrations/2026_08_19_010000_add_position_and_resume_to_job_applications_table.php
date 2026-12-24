<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_applications', function (Blueprint $table) {
            if (!Schema::hasColumn('job_applications', 'position_id')) {
                $table->unsignedBigInteger('position_id')->nullable();
            }
            if (!Schema::hasColumn('job_applications', 'position_title')) {
                $table->string('position_title')->nullable();
            }
            if (!Schema::hasColumn('job_applications', 'resume_path')) {
                $table->string('resume_path')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('job_applications', function (Blueprint $table) {
            foreach (['position_id', 'position_title', 'resume_path'] as $column) {
                if (Schema::hasColumn('job_applications', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
