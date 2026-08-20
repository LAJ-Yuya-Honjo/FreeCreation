<?php

namespace Tests\Feature;

use App\Models\Reservation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    use RefreshDatabase;

    private function data(array $overrides = []): array
    {
        return array_merge([
            'sport' => '野球',
            'facility_name' => 'TOKYO BASEBALL PARK',
            'court' => 'Aコート',
            'reservation_date' => now()->addDay()->format('Y-m-d'),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'team_name' => 'テストチーム',
            'representative_name' => '山田 太郎',
            'email' => 'test@example.com',
            'phone' => '090-1234-5678',
            'players' => 10,
            'notes' => null,
        ], $overrides);
    }

    public function test_reservation_can_be_created()
    {
        $this->post('/reservations', $this->data())->assertSessionHasNoErrors();
        $this->assertDatabaseHas('reservations', [
            'team_name' => 'テストチーム',
            'sport' => '野球',
            'facility_name' => 'TOKYO BASEBALL PARK',
        ]);
    }

    public function test_overlapping_reservation_on_same_facility_and_court_is_rejected()
    {
        Reservation::create($this->data());

        $response = $this->from('/reserve')->post('/reservations', $this->data([
            'start_time' => '10:30',
            'end_time' => '11:30',
        ]));

        $response->assertRedirect('/reserve');
        $response->assertSessionHasErrors('start_time');
        $this->assertDatabaseCount('reservations', 1);
    }

    public function test_same_time_on_another_court_is_allowed()
    {
        Reservation::create($this->data());

        $this->post('/reservations', $this->data(['court' => 'Bコート']))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('reservations', 2);
    }

    public function test_same_time_at_another_facility_is_allowed()
    {
        Reservation::create($this->data());

        $this->post('/reservations', $this->data([
            'sport' => 'バスケ',
            'facility_name' => 'BAY BASKET ARENA',
        ]))->assertSessionHasNoErrors();

        $this->assertDatabaseCount('reservations', 2);
    }
}
