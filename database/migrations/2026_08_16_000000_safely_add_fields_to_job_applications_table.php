<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_applications', function (Blueprint $table) {

            if (!Schema::hasColumn('job_applications', 'tracking_code')) {
                $table->string('tracking_code', 20)->unique()->after('id');
            }
            if (!Schema::hasColumn('job_applications', 'first_name')) {
                $table->string('first_name')->nullable();
            }
            if (!Schema::hasColumn('job_applications', 'last_name')) {
                $table->string('last_name')->nullable();
            }
            if (!Schema::hasColumn('job_applications', 'national_code')) {
                $table->string('national_code', 10)->nullable()->index();
            }
            if (!Schema::hasColumn('job_applications', 'father_name')) {
                $table->string('father_name')->nullable();
            }
            if (!Schema::hasColumn('job_applications', 'id_number')) {
                $table->string('id_number', 20)->nullable();
            }
            if (!Schema::hasColumn('job_applications', 'birth_place')) {
                $table->string('birth_place')->nullable();
            }
            if (!Schema::hasColumn('job_applications', 'birth_date')) {
                $table->string('birth_date')->nullable(); // تاریخ تولد شمسی، مثل ۱۳۷۰/۰۵/۱۲
            }
            if (!Schema::hasColumn('job_applications', 'issue_place')) {
                $table->string('issue_place')->nullable();
            }
            if (!Schema::hasColumn('job_applications', 'gender')) {
                $table->enum('gender', ['مرد', 'زن'])->nullable();
            }
            if (!Schema::hasColumn('job_applications', 'marital_status')) {
                $table->enum('marital_status', ['مجرد', 'متاهل'])->nullable();
            }
            if (!Schema::hasColumn('job_applications', 'religion')) {
                $table->string('religion')->nullable();
            }
            if (!Schema::hasColumn('job_applications', 'degree_field')) {
                $table->string('degree_field')->nullable();
            }
            if (!Schema::hasColumn('job_applications', 'experience_skills')) {
                $table->text('experience_skills')->nullable();
            }
            if (!Schema::hasColumn('job_applications', 'address')) {
                $table->string('address')->nullable();
            }
            if (!Schema::hasColumn('job_applications', 'phone')) {
                $table->string('phone', 15)->nullable();
            }
            if (!Schema::hasColumn('job_applications', 'is_medical_field')) {
                $table->boolean('is_medical_field')->default(false);
            }
            if (!Schema::hasColumn('job_applications', 'cover_letter_path')) {
                $table->string('cover_letter_path')->nullable();
            }
            if (!Schema::hasColumn('job_applications', 'birth_cert_image_path')) {
                $table->string('birth_cert_image_path')->nullable();
            }
            if (!Schema::hasColumn('job_applications', 'national_card_image_path')) {
                $table->string('national_card_image_path')->nullable();
            }
            if (!Schema::hasColumn('job_applications', 'degree_image_path')) {
                $table->string('degree_image_path')->nullable();
            }
            if (!Schema::hasColumn('job_applications', 'military_service_image_path')) {
                $table->string('military_service_image_path')->nullable();
            }
            if (!Schema::hasColumn('job_applications', 'medical_council_image_path')) {
                $table->string('medical_council_image_path')->nullable();
            }
            if (!Schema::hasColumn('job_applications', 'status')) {
                $table->string('status')->default('pending');
            }
        });
    }

    public function down(): void
    {
        Schema::table('job_applications', function (Blueprint $table) {
            $columns = [
                'tracking_code', 'first_name', 'last_name', 'national_code',
                'father_name', 'id_number', 'birth_place', 'birth_date', 'issue_place',
                'gender', 'marital_status', 'religion', 'degree_field', 'experience_skills',
                'address', 'phone', 'is_medical_field',
                'cover_letter_path', 'birth_cert_image_path', 'national_card_image_path',
                'degree_image_path', 'military_service_image_path', 'medical_council_image_path',
                'status',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('job_applications', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
