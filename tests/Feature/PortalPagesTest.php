<?php

namespace Tests\Feature;

use Tests\TestCase;

class PortalPagesTest extends TestCase
{
    public function test_community_page_is_accessible()
    {
        $this->get('/communities')
            ->assertOk()
            ->assertSee('東京週末ベースボールクラブ')
            ->assertSee('スポーツ仲間を見つけよう');
    }

    public function test_community_can_be_filtered()
    {
        $this->get('/communities?sport=テニス')
            ->assertOk()
            ->assertSee('週末テニスラボ')
            ->assertDontSee('東京週末ベースボールクラブ');
    }

    public function test_notice_page_is_accessible_and_filterable()
    {
        $this->get('/notices?category=メンテナンス')
            ->assertOk()
            ->assertSee('システムメンテナンス実施について')
            ->assertDontSee('新規会員登録キャンペーンのお知らせ');
    }

    public function test_portal_links_to_both_pages()
    {
        $this->get('/facilities')
            ->assertOk()
            ->assertSee(route('communities.index'))
            ->assertSee(route('notices.index'));
    }
}
