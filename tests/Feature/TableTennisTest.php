<?php

namespace Tests\Feature;

use Tests\TestCase;

class TableTennisTest extends TestCase
{
    public function test_table_tennis_facility_can_be_filtered()
    {
        $this->get('/facilities?sport=卓球')
            ->assertOk()
            ->assertSee('TOKYO TABLE TENNIS BASE')
            ->assertDontSee('GREEN TENNIS PARK');
    }

    public function test_table_tennis_community_and_detail_are_accessible()
    {
        $this->get('/communities?sport=卓球')
            ->assertOk()
            ->assertSee('東京卓球サークル')
            ->assertDontSee('横浜MIXサッカークラブ');

        $this->get('/communities/tokyo-table-tennis-circle')
            ->assertOk()
            ->assertSee('東京卓球サークル')
            ->assertSee('新宿区内スポーツセンター');
    }
}
