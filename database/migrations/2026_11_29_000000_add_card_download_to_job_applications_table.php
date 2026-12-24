<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_applications', function (Blueprint $table) {
            if (!Schema::hasColumn('job_applications', 'card_downloaded_at')) {
                $table->timestamp('card_downloaded_at')->nullable();
            }
            if (!Schema::hasColumn('job_applications', 'card_download_count')) {
                $table->unsignedInteger('card_download_count')->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('job_applications', function (Blueprint $table) {
            foreach (['card_downloaded_at', 'card_download_count'] as $col) {
                if (Schema::hasColumn('job_applications', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
