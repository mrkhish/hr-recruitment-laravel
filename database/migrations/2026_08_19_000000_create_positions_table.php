<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('positions')) {
            Schema::create('positions', function (Blueprint $table) {
                $table->id();
                $table->string('title'); // عنوان پست، مثل «مدیر فروش»
                $table->boolean('is_open')->default(true); // آیا ثبت‌نام برای این پست باز است
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('positions');
    }
};
