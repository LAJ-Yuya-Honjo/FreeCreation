<?php

namespace Tests\Feature;

use Tests\TestCase;

class AdditionalPagesTest extends TestCase
{
    public function test_facility_detail_is_accessible()
    {
        $facility = config('sports_facilities.0');
        $this->get(route('facilities.show', ['facility' => $facility['name']]))
            ->assertOk()
            ->assertSee($facility['name'])
            ->assertSee('この施設を予約する');
    }

    public function test_unknown_facility_returns_not_found()
    {
        $this->get('/facilities/UNKNOWN-FACILITY')->assertNotFound();
    }

    public function test_information_pages_are_accessible()
    {
        $this->get('/faq')->assertOk()->assertSee('よくある質問');
        $this->get('/contact')->assertOk()->assertSee('お問い合わせ');
        $this->get('/terms')->assertOk()->assertSee('利用規約');
    }

    public function test_contact_form_can_be_submitted()
    {
        $this->post('/contact', [
            'sport' => '野球',
            'facility' => 'TOKYO BASEBALL PARK',
            'area' => '東京都',
            'name' => 'テスト利用者',
            'email' => 'user@example.com',
            'phone' => '090-1234-5678',
            'subject' => '予約について',
            'message' => '予約方法を確認したいです。',
        ])->assertRedirect(route('contact'));

        $this->get('/contact')->assertSee('お問い合わせを受け付けました。');
    }
}
