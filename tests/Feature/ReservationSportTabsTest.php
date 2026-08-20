<?php

namespace Tests\Feature;

use Tests\TestCase;

class ReservationSportTabsTest extends TestCase
{
    public function test_status_page_has_a_button_for_every_sport()
    {
        $response = $this->get('/reservations/status')->assertOk();

        foreach (config('sports') as $sport => $meta) {
            $response->assertSee($meta['icon']);
            $response->assertSee('sport='.urlencode($sport), false);
        }
    }

    public function test_selected_sport_button_is_highlighted()
    {
        $this->get('/reservations/status?sport='.urlencode('テニス'))
            ->assertOk()
            ->assertSee('sport-tab active', false)
            ->assertSee('テニス');
    }
}
