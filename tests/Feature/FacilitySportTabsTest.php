<?php

namespace Tests\Feature;

use Tests\TestCase;

class FacilitySportTabsTest extends TestCase
{
    public function test_facility_page_has_sport_buttons_in_required_order()
    {
        $content = $this->get('/facilities')->assertOk()->getContent();

        $labels = ['すべて', '野球', 'バスケ', 'サッカー', 'バレーボール', 'テニス', '卓球'];
        $lastPosition = -1;

        foreach ($labels as $label) {
            $position = strpos($content, $label, $lastPosition + 1);
            $this->assertNotFalse($position, $label.'が表示されていません。');
            $this->assertGreaterThan($lastPosition, $position);
            $lastPosition = $position;
        }
    }

    public function test_each_sport_button_filters_facilities()
    {
        $this->get('/facilities?sport='.urlencode('バレーボール'))
            ->assertOk()
            ->assertSee('SAITAMA VOLLEY GYM')
            ->assertDontSee('GREEN TENNIS PARK');
    }

    public function test_reservation_status_uses_same_sport_order()
    {
        $content = $this->get('/reservations/status')->assertOk()->getContent();
        $labels = ['すべて', '野球', 'バスケ', 'サッカー', 'バレーボール', 'テニス', '卓球'];
        $lastPosition = -1;

        foreach ($labels as $label) {
            $position = strpos($content, $label, $lastPosition + 1);
            $this->assertNotFalse($position);
            $this->assertGreaterThan($lastPosition, $position);
            $lastPosition = $position;
        }
    }
}
