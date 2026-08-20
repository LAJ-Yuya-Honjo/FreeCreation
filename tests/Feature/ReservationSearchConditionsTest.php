<?php

namespace Tests\Feature;

use App\Models\Reservation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationSearchConditionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_facilities_can_be_searched_by_sport_name_and_location()
    {
        $this->get('/facilities?sport=卓球&facility='.urlencode('TOKYO TABLE TENNIS BASE').'&area='.urlencode('東京都').'&date=2026-09-01')
            ->assertOk()
            ->assertSee('TOKYO TABLE TENNIS BASE')
            ->assertDontSee('GREEN TENNIS PARK')
            ->assertSee('2026-09-01');
    }

    public function test_selected_schedule_is_passed_to_booking_form()
    {
        $this->get('/reserve?facility='.urlencode('TOKYO TABLE TENNIS BASE').'&date=2026-09-01')
            ->assertOk()
            ->assertSee('value="2026-09-01"', false);
    }

    public function test_reservation_status_can_be_filtered_by_location()
    {
        Reservation::create([
            'sport'=>'野球', 'facility_name'=>'TOKYO BASEBALL PARK', 'court'=>'Aコート',
            'reservation_date'=>now()->format('Y-m-d'), 'start_time'=>'10:00', 'end_time'=>'11:00',
            'team_name'=>'東京チーム', 'representative_name'=>'代表者',
            'email'=>'tokyo@example.com', 'phone'=>'090-1111-1111', 'players'=>10,
        ]);
        Reservation::create([
            'sport'=>'テニス', 'facility_name'=>'GREEN TENNIS PARK', 'court'=>'Aコート',
            'reservation_date'=>now()->format('Y-m-d'), 'start_time'=>'10:00', 'end_time'=>'11:00',
            'team_name'=>'埼玉チーム', 'representative_name'=>'代表者',
            'email'=>'saitama@example.com', 'phone'=>'090-2222-2222', 'players'=>4,
        ]);

        $this->get('/reservations/status?area='.urlencode('埼玉県').'&date='.now()->format('Y-m-d'))
            ->assertOk()
            ->assertSee('埼玉チーム')
            ->assertDontSee('東京チーム');
    }
}
