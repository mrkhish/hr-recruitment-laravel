<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_code', 20)->unique();

            // ۱۵ فیلد اطلاعات فردی
            $table->string('first_name');           // نام
            $table->string('last_name');             // نام خانوادگی
            $table->string('national_code', 10)->index(); // کد ملی
            $table->string('father_name');           // نام پدر
            $table->string('id_number', 20);         // شماره شناسنامه
            $table->string('birth_place');           // محل تولد
            $table->string('birth_date');            // تاریخ تولد (شمسی به‌صورت متن، مثل ۱۳۷۰/۰۵/۱۲)
            $table->string('issue_place');           // محل صدور
            $table->enum('gender', ['مرد', 'زن']);   // جنسیت
            $table->enum('marital_status', ['مجرد', 'متاهل']); // وضعیت تاهل
            $table->string('religion');              // مذهب
            $table->string('degree_field');          // رشته آخرین مدرک تحصیلی
            $table->text('experience_skills')->nullable(); // سابقه و یا مهارت مرتبط
            $table->string('address');               // نشانی محل سکونت
            $table->string('phone', 15);             // تلفن

            // آیا رشته پزشکی/پیراپزشکی است (برای الزامی‌بودن گواهی نظام پزشکی)
            $table->boolean('is_medical_field')->default(false);

            // ================= فایل‌های بارگذاری‌شده =================
            $table->string('cover_letter_path');           // ۱- درخواست همکاری
            $table->string('birth_cert_image_path');       // ۲- تصویر صفحه اول شناسنامه
            $table->string('national_card_image_path');    // ۲- تصویر کارت ملی
            $table->string('degree_image_path');            // ۳- تصویر آخرین مدرک تحصیلی
            $table->string('military_service_image_path')->nullable(); // ۴- کارت پایان خدمت/معافیت (فقط آقایان)
            $table->string('medical_council_image_path')->nullable(); // ۵- گواهی نظام پزشکی (رشته‌های پزشکی)

            $table->string('status')->default('pending'); // pending, reviewed, accepted, rejected

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
