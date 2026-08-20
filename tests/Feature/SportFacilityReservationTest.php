<?php

namespace Tests\Feature;

use App\Models\Reservation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SportFacilityReservationTest extends TestCase
{
    use RefreshDatabase;

    private function reservation($sport, $facility, $team)
    {
        return Reservation::create([
            'sport' => $sport, 'facility_name' => $facility, 'court' => 'Aコート',
            'reservation_date' => now()->format('Y-m-d'), 'start_time' => '10:00',
            'end_time' => '11:00', 'team_name' => $team,
            'representative_name' => 'テスト代表', 'email' => 'sport@example.com',
            'phone' => '090-0000-0000', 'players' => 10,
        ]);
    }

    public function test_facility_card_passes_selected_facility_to_booking()
    {
        $this->get('/facilities?sport=卓球')
            ->assertOk()->assertSee('facility=TOKYO%20TABLE%20TENNIS%20BASE', false);

        $this->get('/reserve?facility='.urlencode('TOKYO TABLE TENNIS BASE'))
            ->assertOk()->assertSee('卓球')->assertSee('TOKYO TABLE TENNIS BASE');
    }

    public function test_status_can_be_filtered_by_sport()
    {
        $this->reservation('野球', 'TOKYO BASEBALL PARK', '野球チーム');
        $this->reservation('卓球', 'TOKYO TABLE TENNIS BASE', '卓球チーム');

        $this->get('/reservations/status?sport='.urlencode('卓球').'&date='.now()->format('Y-m-d'))
            ->assertOk()->assertSee('卓球チーム')->assertDontSee('野球チーム');
    }

    public function test_status_can_be_filtered_by_facility()
    {
        $this->reservation('野球', 'TOKYO BASEBALL PARK', '東京野球チーム');
        $this->reservation('卓球', 'TOKYO TABLE TENNIS BASE', '卓球チーム');

        $this->get('/reservations/status?facility='.urlencode('TOKYO TABLE TENNIS BASE').'&date='.now()->format('Y-m-d'))
            ->assertOk()->assertSee('卓球チーム')->assertDontSee('東京野球チーム');
    }
}
