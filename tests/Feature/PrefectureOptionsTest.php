<?php

namespace Tests\Feature;

use Tests\TestCase;

class PrefectureOptionsTest extends TestCase
{
    public function test_prefecture_config_contains_all_47_prefectures()
    {
        $this->assertCount(47, config('prefectures'));
        $this->assertSame('北海道', config('prefectures.0'));
        $this->assertSame('沖縄県', config('prefectures.46'));
    }

    public function test_facility_search_shows_all_prefectures()
    {
        $response = $this->get('/facilities')->assertOk();

        foreach (config('prefectures') as $prefecture) {
            $response->assertSee($prefecture);
        }
    }

    public function test_community_search_shows_all_prefectures()
    {
        $response = $this->get('/communities')->assertOk();

        foreach (config('prefectures') as $prefecture) {
            $response->assertSee($prefecture);
        }
    }
}
