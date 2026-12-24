<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'tracking_code',
        'position_id',
        'first_name',
        'last_name',
        'national_code',
        'father_name',
        'id_number',
        'birth_place',
        'birth_date',
        'issue_place',
        'gender',
        'marital_status',
        'religion',
        'degree_field',
        'experience_skills',
        'address',
        'province',
        'category',
        'phone',
        'is_medical_field',
        'resume_path',
        'birth_cert_image_path',
        'national_card_image_path',
        'degree_image_path',
        'military_service_image_path',
        'medical_council_image_path',
        'photo_path',
        'status',
    ];

    protected $casts = [
        'is_medical_field' => 'boolean',
        'card_downloaded_at' => 'datetime',
    ];

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    /**
     * تولید یک کد پیگیری یکتا (مثال: JA-4F82K9X1)
     */
    public static function generateTrackingCode(): string
    {
        do {
            $code = 'JA-' . strtoupper(substr(bin2hex(random_bytes(5)), 0, 8));
        } while (self::where('tracking_code', $code)->exists());

        return $code;
    }

    /** آدرس عکس متقاضی برای پنل HR؛ در نبود عکس، آواتار پیش‌فرض */
    public function photoUrl(): string
    {
        if ($this->photo_path && \Illuminate\Support\Facades\Route::has('hr.photo')) {
            return route('hr.photo', $this);
        }

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 96 96">'
            . '<rect width="96" height="96" fill="#e2e8f0"/>'
            . '<circle cx="48" cy="38" r="17" fill="#94a3b8"/>'
            . '<path d="M14 96c0-22 14-36 34-36s34 14 34 36z" fill="#94a3b8"/></svg>';

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}
