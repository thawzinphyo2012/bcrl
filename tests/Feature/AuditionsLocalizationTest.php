<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditionsLocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_auditions_page_shows_chinese_without_bilingual_faq(): void
    {
        $this->seed();

        $this->withCookie('bcrl_locale', 'zh')
            ->get('/auditions')
            ->assertOk()
            ->assertSee('每位艺人都有一处起点。', false)
            ->assertSee('谁可以申请 BCRL 试镜？', false)
            ->assertSee('常见问题', false)
            ->assertDontSee('Who can apply for BCRL auditions?', false)
            ->assertDontSee('BCRL audition ကို', false)
            ->assertDontSee('Seven questions, in English and Myanmar', false);
    }

    public function test_apply_form_uses_chinese_labels_only(): void
    {
        $this->seed();

        $this->withCookie('bcrl_locale', 'zh')
            ->get('/auditions/apply')
            ->assertOk()
            ->assertSee('立即申请。', false)
            ->assertSee('姓名', false)
            ->assertSee('为何选择 BCRL？', false)
            ->assertSee('演唱', false)
            ->assertSee('演唱新手', false)
            ->assertDontSee('Full name', false)
            ->assertDontSee('အမည်အပြည့်အစုံ', false)
            ->assertDontSee('Singing /', false);
    }

    public function test_apply_success_message_is_single_language(): void
    {
        $this->seed();

        $this->withCookie('bcrl_locale', 'zh')
            ->post('/auditions/apply', [
                'full_name' => 'Li Ming',
                'age' => 19,
                'city' => 'Yangon',
                'contact' => '@liming',
                'interest' => 'singing',
                'experience' => 'new',
                'why' => 'Music is how I express myself and grow every single day.',
                'consent' => '1',
            ])
            ->assertRedirect(route('auditions.apply'))
            ->assertSessionHas('status', __('pages.apply.received'));
    }
}