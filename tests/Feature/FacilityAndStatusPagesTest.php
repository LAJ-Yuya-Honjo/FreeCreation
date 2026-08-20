<?php

namespace Tests\Feature;

use App\Models\Reservation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FacilityAndStatusPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_facility_page_is_accessible_and_searchable()
    {
        $this->get('/facilities?sport=テニス')
            ->assertOk()
            ->assertSee('GREEN TENNIS PARK')
            ->assertDontSee('URBAN FUTSAL TOKYO');
    }

    public function test_reservation_status_page_is_separate()
    {
        Reservation::create([
            'court' => 'Aコート',
            'reservation_date' => now()->format('Y-m-d'),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'team_name' => '表示テストチーム',
            'representative_name' => 'テスト代表',
            'email' => 'status@example.com',
            'phone' => '090-0000-0000',
            'players' => 10,
        ]);

        $this->get('/reservations/status')
            ->assertOk()
            ->assertSee('表示テストチーム');
    }

    public function test_header_has_separate_facility_and_status_links()
    {
        $this->get('/facilities')
            ->assertOk()
            ->assertSee(route('facilities.index'))
            ->assertSee(route('reservations.status'));
    }
}
