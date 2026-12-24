<?php

namespace Tests\Support;

use App\Models\JobApplication;
use App\Models\Position;
use Illuminate\Support\Str;

trait CreatesApplications
{
    protected function makePosition(array $overrides = []): Position
    {
        return Position::create($overrides + [
            'title' => 'کارشناس فروش',
            'is_open' => true,
            'category' => 'expert',
        ]);
    }

    protected function makeApplication(array $overrides = []): JobApplication
    {
        return JobApplication::create($overrides + [
            'tracking_code' => 'JA-' . strtoupper(Str::random(8)),
            'first_name' => 'محمدرضا',
            'last_name' => 'احمدی',
            'national_code' => '1234567890',
            'father_name' => 'علی',
            'id_number' => '123',
            'birth_place' => 'تهران',
            'birth_date' => '1370/05/12',
            'issue_place' => 'تهران',
            'gender' => 'مرد',
            'marital_status' => 'مجرد',
            'religion' => 'اسلام',
            'degree_field' => 'مهندسی کامپیوتر',
            'address' => 'تهران، خیابان آزادی',
            'province' => 'تهران',
            'phone' => '09120000000',
            'resume_path' => 'applications/resume/x.pdf',
            'birth_cert_image_path' => 'applications/birth-cert/x.jpg',
            'national_card_image_path' => 'applications/national-card/x.jpg',
            'degree_image_path' => 'applications/degree/x.jpg',
            'status' => 'pending',
        ]);
    }
}
