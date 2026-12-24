<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_applications', function (Blueprint $table) {
            $table->string('tracking_code', 20)->unique()->after('id');

            // ۱۵ فیلد اطلاعات فردی
            $table->string('first_name')->after('tracking_code');
            $table->string('last_name')->after('first_name');
            $table->string('national_code', 10)->index()->after('last_name');
            $table->string('father_name')->after('national_code');
            $table->string('id_number', 20)->after('father_name');
            $table->string('birth_place')->after('id_number');
            $table->string('birth_date')->after('birth_place'); // تاریخ تولد شمسی، مثل ۱۳۷۰/۰۵/۱۲
            $table->string('issue_place')->after('birth_date');
            $table->enum('gender', ['مرد', 'زن'])->after('issue_place');
            $table->enum('marital_status', ['مجرد', 'متاهل'])->after('gender');
            $table->string('religion')->after('marital_status');
            $table->string('degree_field')->after('religion');
            $table->text('experience_skills')->nullable()->after('degree_field');
            $table->string('address')->after('experience_skills');
            $table->string('phone', 15)->after('address');

            $table->boolean('is_medical_field')->default(false)->after('phone');

            // ================= فایل‌های بارگذاری‌شده =================
            $table->string('cover_letter_path')->after('is_medical_field');
            $table->string('birth_cert_image_path')->after('cover_letter_path');
            $table->string('national_card_image_path')->after('birth_cert_image_path');
            $table->string('degree_image_path')->after('national_card_image_path');
            $table->string('military_service_image_path')->nullable()->after('degree_image_path');
            $table->string('medical_council_image_path')->nullable()->after('military_service_image_path');

            $table->string('status')->default('pending')->after('medical_council_image_path');
        });
    }

    public function down(): void
    {
        Schema::table('job_applications', function (Blueprint $table) {
            $table->dropColumn([
                'tracking_code', 'first_name', 'last_name', 'national_code',
                'father_name', 'id_number', 'birth_place', 'birth_date', 'issue_place',
                'gender', 'marital_status', 'religion', 'degree_field', 'experience_skills',
                'address', 'phone', 'is_medical_field',
                'cover_letter_path', 'birth_cert_image_path', 'national_card_image_path',
                'degree_image_path', 'military_service_image_path', 'medical_council_image_path',
                'status',
            ]);
        });
    }
};
