<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * MVCのController: コミュニティ一覧・詳細・参加処理を担当します。
 */
class CommunityController extends Controller
{
    /**
     * コミュニティの表示用データを生成します。
     */
    private function communities()
    {
        return collect([
            ['slug'=>'tokyo-weekend-baseball','name'=>'東京週末ベースボールクラブ','sport'=>'野球','area'=>'東京都','members'=>48,'frequency'=>'月2〜3回','description'=>'経験を問わず、週末に野球を楽しむ社会人チームです。','icon'=>'⚾','level'=>'初心者〜経験者','place'=>'東京都内の野球場','fee'=>'1回 1,500円程度','detail'=>'キャッチボールや守備練習の後、参加人数に応じて紅白戦を行います。勝敗よりも安全とチームワークを大切にしています。'],
            ['slug'=>'saitama-basket-session','name'=>'埼玉バスケセッション','sport'=>'バスケ','area'=>'埼玉県','members'=>76,'frequency'=>'隔週 土曜','description'=>'個人参加型のバスケコミュニティです。','icon'=>'🏀','level'=>'初級〜中級','place'=>'さいたま市内体育館','fee'=>'1回 800円程度','detail'=>'チームを固定せず、当日の参加者で分かれてゲームを楽しみます。ブランクのある方も自分のペースで参加できます。'],
            ['slug'=>'yokohama-mix-soccer','name'=>'横浜MIXサッカークラブ','sport'=>'サッカー','area'=>'神奈川県','members'=>64,'frequency'=>'月2〜3回','description'=>'男女混合で活動する社会人サッカークラブです。','icon'=>'⚽','level'=>'初級〜中級','place'=>'横浜市内グラウンド','fee'=>'1回 1,000円程度','detail'=>'基礎練習とミニゲーム、練習試合を行っています。フェアプレーとコミュニケーションを大切にし、年代を問わず活動しています。'],
            ['slug'=>'chiba-enjoy-volleyball','name'=>'千葉エンジョイバレーボール','sport'=>'バレーボール','area'=>'千葉県','members'=>55,'frequency'=>'毎週 日曜','description'=>'6人制を中心に楽しく活動する男女混合チームです。','icon'=>'🏐','level'=>'初心者歓迎','place'=>'千葉市内体育館','fee'=>'1回 700円程度','detail'=>'パスやサーブの基礎練習から始め、後半は参加者でチームを作ってゲームを行います。未経験の方も参加しやすい内容です。'],
            ['slug'=>'weekend-tennis-lab','name'=>'週末テニスラボ','sport'=>'テニス','area'=>'東京都','members'=>92,'frequency'=>'毎週 日曜','description'=>'基礎練習とダブルスゲームを中心に活動しています。','icon'=>'🎾','level'=>'初級〜中級','place'=>'都内テニスコート','fee'=>'1回 1,200円程度','detail'=>'前半はストロークやボレーなどの基礎練習、後半はダブルスゲームを行います。楽しみながら上達したい方向けです。'],
            ['slug'=>'tokyo-table-tennis-circle','name'=>'東京卓球サークル','sport'=>'卓球','area'=>'東京都','members'=>38,'frequency'=>'毎週 水曜夜','description'=>'初心者から経験者まで一緒に卓球を楽しむサークルです。','icon'=>'🏓','level'=>'初心者〜中級','place'=>'新宿区内スポーツセンター','fee'=>'1回 600円程度','detail'=>'基礎打ちの後、レベル別にシングルスとダブルスを行います。ラケットを持っていない方も参加できる活動です。'],
        ]);
    }

    /**
     * 検索条件でコミュニティを絞り込み、一覧を表示します。
     */
    public function index(Request $request)
    {
        $sportOrder = array_keys(config('sports'));
        $communities = $this->communities()->sortBy(function ($community) use ($sportOrder) {
            return array_search($community['sport'], $sportOrder, true);
        })->values();
        $sport = $request->input('sport');
        $area = $request->input('area');

        if ($sport) {
            $communities = $communities->where('sport', $sport);
        }
        if ($area) {
            $communities = $communities->where('area', $area);
        }

        return view('community.index', compact('communities', 'sport', 'area'));
    }

    /**
     * コミュニティへの参加状態をセッションへ保存します。
     */
    public function join($slug)
    {
        $community = $this->communities()->firstWhere('slug', $slug);
        abort_unless($community, 404);

        $joinedCommunities = session('joined_communities', []);
        if (!in_array($community['slug'], $joinedCommunities, true)) {
            $joinedCommunities[] = $community['slug'];
            session(['joined_communities' => $joinedCommunities]);
        }

        return redirect()->route('communities.show', $community['slug'])
            ->with('success', $community['name'].'へ参加しました。');
    }

    /**
     * コミュニティ詳細とメンバー・イベント・チャットを表示します。
     */
    public function show($slug)
    {
        $community = $this->communities()->firstWhere('slug', $slug);
        abort_unless($community, 404);

        $participants = ['佐藤', '鈴木', '高橋', '田中', '伊藤', '渡辺'];
        $events = [
            ['date'=>now()->addDays(7)->format('Y年n月j日'),'time'=>'10:00〜12:00','title'=>'定例練習会'],
            ['date'=>now()->addDays(21)->format('Y年n月j日'),'time'=>'13:00〜16:00','title'=>'交流試合・ゲーム会'],
        ];
        $messages = [
            ['name'=>'佐藤','message'=>'次回の練習もよろしくお願いします！','time'=>'10:15'],
            ['name'=>'鈴木','message'=>'初参加の方もお気軽にどうぞ。','time'=>'11:30'],
            ['name'=>'高橋','message'=>'当日は開始10分前に集合しましょう。','time'=>'12:05'],
        ];

        $messages = array_merge($messages, session('community_messages.'.$slug, []));

        return view('community.show', compact('community', 'participants', 'events', 'messages'));
    }

    /**
     * 参加済みコミュニティへチャットメッセージを投稿します。
     */
    public function sendMessage(Request $request, $slug)
    {
        $community = $this->communities()->firstWhere('slug', $slug);
        abort_unless($community, 404);

        abort_unless(in_array($slug, session('joined_communities', []), true), 403);

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:300'],
        ], [
            'message.required' => 'チャット内容を入力してください。',
            'message.max' => 'チャット内容は300文字以内で入力してください。',
        ]);

        $blockedWords = ['死ね', '殺す', 'ばか', 'バカ', 'アホ', 'くそ', 'クソ'];
        foreach ($blockedWords as $blockedWord) {
            if (mb_stripos($validated['message'], $blockedWord) !== false) {
                return back()->withErrors([
                    'message' => '不適切な言葉が含まれているため送信できません。',
                ]);
            }
        }

        $messages = session('community_messages.'.$slug, []);
        $messages[] = [
            'name' => 'あなた',
            'message' => trim($validated['message']),
            'time' => now()->format('H:i'),
        ];
        session(['community_messages.'.$slug => $messages]);

        return redirect()->route('communities.show', $slug)
            ->with('success', 'チャットを送信しました。');
    }}