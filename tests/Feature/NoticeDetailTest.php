<?php

namespace Tests\Feature;

use Tests\TestCase;

class NoticeDetailTest extends TestCase
{
    public function test_notice_detail_is_accessible()
    {
        $this->get('/notices/service-open')
            ->assertOk()
            ->assertSee('SPORTS LINKをオープンしました')
            ->assertSee('全国のスポーツ施設やイベントを探し')
            ->assertSee('お知らせ一覧へ戻る');
    }

    public function test_unknown_notice_returns_not_found()
    {
        $this->get('/notices/not-found')->assertNotFound();
    }

    public function test_login_and_registration_links_are_removed()
    {
        $this->get('/facilities')
            ->assertOk()
            ->assertDontSee('ログイン')
            ->assertDontSee('新規登録');
    }
}
