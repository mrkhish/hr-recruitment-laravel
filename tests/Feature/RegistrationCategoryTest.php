<?php

namespace Tests\Feature;

use App\Livewire\JobApplicationForm;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\Support\CreatesApplications;
use Tests\TestCase;

class RegistrationCategoryTest extends TestCase
{
    use RefreshDatabase, CreatesApplications;

    public function test_closed_when_global_switch_is_off(): void
    {
        $this->makePosition();
        Setting::set('job_applications_open', '0');

        Livewire::test(JobApplicationForm::class)->assertSet('applicationsOpen', false);
    }

    public function test_closed_when_no_open_positions(): void
    {
        Livewire::test(JobApplicationForm::class)->assertSet('applicationsOpen', false);
    }

    public function test_choosing_a_category_shows_only_its_positions(): void
    {
        $manager = $this->makePosition(['title' => 'مدیر منابع انسانی', 'category' => 'manager']);
        $expert = $this->makePosition(['title' => 'کارشناس فروش', 'category' => 'expert']);

        Livewire::test(JobApplicationForm::class)
            ->call('chooseCategory', 'manager')
            ->assertSet('category', 'manager')
            ->assertViewHas('categoryPositions', fn ($p) => $p->pluck('id')->all() === [$manager->id]);

        Livewire::test(JobApplicationForm::class)
            ->call('chooseCategory', 'expert')
            ->assertViewHas('categoryPositions', fn ($p) => $p->pluck('id')->all() === [$expert->id]);
    }

    public function test_category_without_open_position_cannot_be_chosen(): void
    {
        $this->makePosition(['category' => 'expert']);

        Livewire::test(JobApplicationForm::class)
            ->call('chooseCategory', 'manager')
            ->assertSet('category', '');
    }

    public function test_disabled_category_cannot_be_chosen(): void
    {
        $this->makePosition(['category' => 'manager']);
        $this->makePosition(['category' => 'expert']);
        Setting::set('job_application_manager_enabled', '0');

        Livewire::test(JobApplicationForm::class)
            ->call('chooseCategory', 'manager')
            ->assertSet('category', '');
    }

    public function test_invalid_category_value_is_ignored(): void
    {
        $this->makePosition();

        Livewire::test(JobApplicationForm::class)
            ->call('chooseCategory', 'hacker')
            ->assertSet('category', '');
    }

    public function test_terms_page_is_skipped_when_no_terms_text(): void
    {
        $this->makePosition(['category' => 'expert']);
        Setting::set('job_application_terms_expert', '');

        Livewire::test(JobApplicationForm::class)
            ->call('chooseCategory', 'expert')
            ->assertSet('termsAccepted', true);
    }

    public function test_terms_must_be_accepted_when_text_exists(): void
    {
        $this->makePosition(['category' => 'manager']);
        Setting::set('job_application_terms_manager', '<p>شرایط مدیران</p>');

        Livewire::test(JobApplicationForm::class)
            ->call('chooseCategory', 'manager')
            ->assertSet('termsAccepted', false)
            ->set('termsCheckbox', true)
            ->call('acceptTerms')
            ->assertSet('termsAccepted', true);
    }
}
