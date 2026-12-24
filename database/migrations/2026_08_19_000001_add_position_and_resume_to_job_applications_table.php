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
                $table->foreignId('position_id')->nullable()->after('id')->constrained('positions')->nullOnDelete();
            }
            if (!Schema::hasColumn('job_applications', 'resume_path')) {
                $table->string('resume_path')->nullable()->after('degree_image_path');
            }
        });
    }

    public function down(): void
    {
        Schema::table('job_applications', function (Blueprint $table) {
            if (Schema::hasColumn('job_applications', 'position_id')) {
                $table->dropConstrainedForeignId('position_id');
            }
            if (Schema::hasColumn('job_applications', 'resume_path')) {
                $table->dropColumn('resume_path');
            }
        });
    }
};
