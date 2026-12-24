<?php

namespace Tests\Feature;

use App\Livewire\ExamAnnouncement;
use App\Models\Setting;
use App\Services\ExamCardPdf;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\Support\CreatesApplications;
use Tests\TestCase;

class ExamCardTest extends TestCase
{
    use RefreshDatabase, CreatesApplications;

    public function test_unknown_national_code_shows_persian_error(): void
    {
        Livewire::test(ExamAnnouncement::class)
            ->set('national_code', '0000000000')
            ->call('downloadCard')
            ->assertSet('cardError', 'با این کد ملی ثبت‌نامی پیدا نشد.');
    }

    public function test_non_accepted_applicant_cannot_get_card(): void
    {
        $this->makeApplication(['status' => 'pending']);

        $c = Livewire::test(ExamAnnouncement::class)
            ->set('national_code', '1234567890')
            ->call('downloadCard');

        $this->assertStringContainsString('پذیرفته‌شده', (string) $c->get('cardError'));
    }

    public function test_accepted_applicant_gets_pdf_even_without_photo(): void
    {
        $app = $this->makeApplication(['status' => 'accepted', 'tracking_code' => 'JA-TEST0001']);

        Livewire::test(ExamAnnouncement::class)
            ->set('national_code', '1234567890')
            ->call('downloadCard')
            ->assertSet('cardError', null)
            ->assertFileDownloaded('exam-card-JA-TEST0001.pdf');

        $this->assertNotNull($app->fresh()->card_downloaded_at);
        $this->assertSame(1, (int) $app->fresh()->card_download_count);
    }

    public function test_persian_digits_in_national_code_are_accepted(): void
    {
        $this->makeApplication(['status' => 'accepted', 'tracking_code' => 'JA-TEST0002']);

        Livewire::test(ExamAnnouncement::class)
            ->set('national_code', '۱۲۳۴۵۶۷۸۹۰')
            ->call('downloadCard')
            ->assertFileDownloaded('exam-card-JA-TEST0002.pdf');
    }

    public function test_accepted_record_wins_over_newer_pending_duplicate(): void
    {
        $this->makeApplication(['status' => 'accepted', 'tracking_code' => 'JA-OLDACCEP']);
        $this->makeApplication(['status' => 'pending', 'tracking_code' => 'JA-NEWPENDG']);

        Livewire::test(ExamAnnouncement::class)
            ->set('national_code', '1234567890')
            ->call('downloadCard')
            ->assertFileDownloaded('exam-card-JA-OLDACCEP.pdf');
    }

    public function test_invalid_photo_data_is_rejected_with_persian_message(): void
    {
        $this->makeApplication(['status' => 'accepted']);

        $c = Livewire::test(ExamAnnouncement::class)
            ->set('national_code', '1234567890')
            ->set('photoData', 'data:text/html;base64,AAAA')
            ->call('downloadCard');

        $this->assertStringContainsString('عکس انتخاب‌شده معتبر نیست', (string) $c->get('cardError'));
        $c->assertNoFileDownloaded();
    }

    public function test_staff_position_uses_tehran_location(): void
    {
        Setting::set('exam_locations', json_encode([
            ['province' => 'تهران', 'location' => 'محل تهران'],
            ['province' => 'اصفهان', 'location' => 'محل اصفهان'],
        ], JSON_UNESCAPED_UNICODE));
        Setting::set('exam_default_location', 'محل پیش‌فرض');

        $staff = $this->makePosition(['title' => 'کارشناس تخصصی ستادی']);
        $normal = $this->makePosition(['title' => 'کارشناس فروش']);

        $a = $this->makeApplication(['province' => 'اصفهان', 'position_id' => $staff->id, 'tracking_code' => 'JA-STAFF001']);
        $b = $this->makeApplication(['province' => 'اصفهان', 'position_id' => $normal->id, 'tracking_code' => 'JA-NORMAL01', 'national_code' => '1111111111']);

        $this->assertSame('محل تهران', ExamCardPdf::locationFor($a));
        $this->assertSame('محل اصفهان', ExamCardPdf::locationFor($b));
    }

    public function test_card_is_always_one_page_even_with_very_long_address(): void
    {
        Setting::set('exam_locations', json_encode([
            ['province' => 'تهران', 'location' => str_repeat('تهران، خیابان آزادی، نبش کوچه‌ی بهار، ساختمان شماره ۱۲، ', 15)],
        ], JSON_UNESCAPED_UNICODE));

        $app = $this->makeApplication();
        $pdf = ExamCardPdf::make($app);

        $this->assertStringStartsWith('%PDF', $pdf);
        $this->assertSame(1, preg_match_all('/\/Type\s*\/Page[^s]/', $pdf), 'کارت باید یک صفحه باشد');
    }
}
