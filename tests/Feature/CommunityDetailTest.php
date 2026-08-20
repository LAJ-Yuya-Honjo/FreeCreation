<?php

namespace Tests\Feature;

use Tests\TestCase;

class CommunityDetailTest extends TestCase
{
    public function test_community_detail_is_accessible()
    {
        $this->get('/communities/tokyo-weekend-baseball')
            ->assertOk()
            ->assertSee('東京週末ベースボールクラブ')
            ->assertSee('東京都内の野球場')
            ->assertSee('参加メンバー')
            ->assertSee('イベント情報')
            ->assertSee('チャット');
    }

    public function test_community_list_shows_only_participation_action_before_joining()
    {
        $this->get('/communities')
            ->assertOk()
            ->assertSee(route('communities.join', 'tokyo-weekend-baseball'))
            ->assertSee('参加する')
            ->assertDontSee('詳細を見る');
    }

    public function test_joining_changes_participation_button_to_detail_link()
    {
        $this->post('/communities/tokyo-weekend-baseball/join')
            ->assertRedirect(route('communities.show', 'tokyo-weekend-baseball'));

        $this->get('/communities')
            ->assertOk()
            ->assertSee('詳細へ')
            ->assertDontSee(route('communities.join', 'tokyo-weekend-baseball'));
    }

    public function test_unknown_community_returns_not_found()
    {
        $this->get('/communities/not-found')->assertNotFound();
    }

    public function test_joined_member_can_send_a_chat_message()
    {
        $slug = 'tokyo-weekend-baseball';

        $this->withSession(['joined_communities' => [$slug]])
            ->post(route('communities.messages.store', $slug), [
                'message' => '次回の練習に参加します。',
            ])
            ->assertRedirect(route('communities.show', $slug))
            ->assertSessionHas('success', 'チャットを送信しました。');

        $this->get(route('communities.show', $slug))
            ->assertOk()
            ->assertSee('次回の練習に参加します。');
    }

    public function test_inappropriate_chat_message_is_rejected()
    {
        $slug = 'tokyo-weekend-baseball';

        $this->withSession(['joined_communities' => [$slug]])
            ->from(route('communities.show', $slug))
            ->post(route('communities.messages.store', $slug), [
                'message' => 'お前はバカだ',
            ])
            ->assertRedirect(route('communities.show', $slug))
            ->assertSessionHasErrors([
                'message' => '不適切な言葉が含まれているため送信できません。',
            ]);

        $this->get(route('communities.show', $slug))
            ->assertDontSee('お前はバカだ');
    }

    public function test_non_member_cannot_send_a_chat_message()
    {
        $this->post(route('communities.messages.store', 'tokyo-weekend-baseball'), [
            'message' => '参加していない投稿です。',
        ])->assertForbidden();
    }}