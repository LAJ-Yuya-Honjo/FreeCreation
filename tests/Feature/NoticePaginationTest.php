<?php

namespace Tests\Feature;

use Tests\TestCase;

class NoticePaginationTest extends TestCase
{
    public function test_first_page_shows_ten_notices()
    {
        $response = $this->get('/notices')->assertOk();

        $this->assertSame(10, substr_count($response->getContent(), '<article class="notice">'));
        $response->assertSee('SPORTS LINKをオープンしました');
        $response->assertDontSee('野球場の掲載エリアを拡大しました');
    }

    public function test_second_page_shows_remaining_notices()
    {
        $response = $this->get('/notices?page=2')->assertOk();

        $this->assertSame(3, substr_count($response->getContent(), '<article class="notice">'));
        $response->assertSee('野球場の掲載エリアを拡大しました');
        $response->assertDontSee('SPORTS LINKをオープンしました');
    }

    public function test_category_filter_is_preserved()
    {
        $this->get('/notices?category=施設情報')
            ->assertOk()
            ->assertSee('category='.urlencode('施設情報'));
    }
}
