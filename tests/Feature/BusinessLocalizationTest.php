<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusinessLocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_business_page_shows_myanmar_copy(): void
    {
        $this->seed();

        $this->withCookie('bcrl_locale', 'my')
            ->get('/business')
            ->assertOk()
            ->assertSee('အဓိပ္ပာယ်ရှိသော တစ်ခုခု ဖန်တီးကြရအောင်။', false)
            ->assertSee('အမည်', false)
            ->assertSee('ဂီတထုတ်လုပ်မှုနှင့် အသံသွင်းခြင်း', false)
            ->assertDontSee('Let’s create something meaningful.', false)
            ->assertDontSee('partnership proposals.', false);
    }

    public function test_business_page_shows_chinese_copy(): void
    {
        $this->seed();

        $this->withCookie('bcrl_locale', 'zh')
            ->get('/business')
            ->assertOk()
            ->assertSee('一起创造有意义的作品。', false)
            ->assertSee('姓名', false)
            ->assertSee('音乐制作与录音', false)
            ->assertDontSee('Let’s create something meaningful.', false)
            ->assertDontSee('Name', false);
    }
}