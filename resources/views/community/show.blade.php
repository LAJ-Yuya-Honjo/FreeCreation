{{-- MVCのView: コミュニティの基本情報、参加メンバー、イベント、チャットを表示します。 --}}
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ $community['name'] }}｜SPORTS LINK</title>
    {{-- Viewのスタイル定義です。 --}}
    <style>
        :root{--navy:#15283a;--blue:#0879c9;--sky:#eaf6fd;--ink:#25313b;--muted:#6d7a84;--line:#dbe4e9}
        *{box-sizing:border-box}
        body{margin:0;background:#f6f8f9;color:var(--ink);font-family:"Yu Gothic",Meiryo,sans-serif}
        a{text-decoration:none;color:inherit}
        .hero{background:linear-gradient(120deg,#15283a,#0879c9);color:#fff;padding:50px 5vw}
        .hero>div,.container{width:min(950px,90%);margin:auto}
        .breadcrumb{font-size:.78rem;color:#d8efff;margin-bottom:22px}.breadcrumb a{color:#fff}
        .identity{display:flex;gap:20px;align-items:center}.icon{width:76px;height:76px;background:#fff;border-radius:50%;display:grid;place-items:center;font-size:2.35rem}
        .hero h1{font-size:clamp(1.7rem,4vw,2.5rem);margin:0 0 7px}.hero p{margin:0;color:#d8efff}
        .container{padding:35px 0 70px}.panel{background:#fff;border:1px solid var(--line);border-radius:10px;padding:28px;margin-bottom:20px}
        .success{background:#e6f8ed;color:#126238;padding:14px 17px;border-radius:7px;margin-bottom:20px;font-weight:800}
        .lead{font-size:1.08rem;font-weight:700;line-height:1.8;margin:0 0 20px}.detail{line-height:2;color:#465660;margin-bottom:26px}
        .facts{display:grid;grid-template-columns:repeat(2,1fr);gap:1px;background:var(--line);border:1px solid var(--line);border-radius:7px;overflow:hidden}.fact{background:#fff;padding:17px}.label{color:var(--muted);font-size:.72rem;margin-bottom:5px}.value{font-weight:800}
        .join-form{margin-top:22px}.join-button{width:100%;border:0;border-radius:6px;background:var(--blue);color:#fff;padding:14px;font-weight:900;font-size:1rem}.joined{margin-top:22px;background:#e6f8ed;color:#126238;text-align:center;padding:14px;border-radius:6px;font-weight:900}
        .section-title{margin:0 0 18px;font-size:1.25rem}.members{display:flex;gap:14px;flex-wrap:wrap}.member{text-align:center;width:70px}.avatar{width:52px;height:52px;margin:auto;border-radius:50%;display:grid;place-items:center;background:var(--sky);color:var(--blue);font-weight:900}.member-name{font-size:.78rem;margin-top:6px}.more{color:var(--muted);font-size:.8rem;margin-top:15px}
        .event{display:grid;grid-template-columns:150px 1fr;gap:18px;padding:16px 0;border-top:1px solid var(--line)}.event:first-of-type{border-top:0}.event-date{color:var(--blue);font-weight:900}.event-time{font-size:.78rem;color:var(--muted);margin-top:3px}.event-title{font-weight:900}
        .chat-form{display:flex;gap:10px;margin-bottom:20px}.chat-input{flex:1;min-width:0;border:1px solid var(--line);border-radius:6px;padding:12px 14px;font:inherit}.chat-input:focus{outline:2px solid #9bd7fa;border-color:var(--blue)}.chat-send{border:0;border-radius:6px;background:var(--blue);color:#fff;padding:0 22px;font-weight:900;cursor:pointer}.chat-error{background:#fff0f0;color:#b42318;padding:11px 14px;border-radius:6px;margin-bottom:12px}.chat-note{color:var(--muted);font-size:.78rem;margin:-10px 0 18px}        .message{display:flex;gap:12px;padding:14px 0;border-top:1px solid var(--line)}.message:first-of-type{border-top:0}.message-body{flex:1}.message-head{display:flex;justify-content:space-between;gap:10px}.message-name{font-weight:900}.message-time{font-size:.72rem;color:var(--muted)}.message-text{margin-top:5px;color:#4d5c66}
        .back{display:inline-block;border:1px solid var(--blue);color:var(--blue);padding:10px 17px;border-radius:5px;font-weight:800}
        @media(max-width:650px){.identity{display:block}.icon{margin-bottom:17px}.facts{grid-template-columns:1fr}.event{grid-template-columns:1fr;gap:6px}}
    </style>
</head>
<body>
    {{-- 共通ヘッダーを表示します。 --}}
    @include('partials.header')
    <section class="hero">
        <div>
            <div class="breadcrumb"><a href="{{ route('facilities.index') }}">ホーム</a>　›　<a href="{{ route('communities.index') }}">コミュニティ</a>　›　{{ $community['name'] }}</div>
            <div class="identity"><div class="icon">{{ $community['icon'] }}</div><div><h1>{{ $community['name'] }}</h1><p>{{ $community['sport'] }}・{{ $community['area'] }}</p></div></div>
        </div>
    </section>
    {{-- Controllerから受け取ったコミュニティ情報を表示します。 --}}
    <main class="container">
        @if(session('success'))<div class="success" role="status">{{ session('success') }}</div>@endif
        <article class="panel">
            <p class="lead">{{ $community['description'] }}</p><p class="detail">{{ $community['detail'] }}</p>
            <div class="facts">
                <div class="fact"><div class="label">競技</div><div class="value">{{ $community['sport'] }}</div></div>
                <div class="fact"><div class="label">対象レベル</div><div class="value">{{ $community['level'] }}</div></div>
                <div class="fact"><div class="label">主な活動場所</div><div class="value">{{ $community['place'] }}</div></div>
                <div class="fact"><div class="label">活動頻度</div><div class="value">{{ $community['frequency'] }}</div></div>
                <div class="fact"><div class="label">メンバー数</div><div class="value">{{ $community['members'] }}人</div></div>
                <div class="fact"><div class="label">参加費の目安</div><div class="value">{{ $community['fee'] }}</div></div>
            </div>
            @if(in_array($community['slug'], session('joined_communities', []), true))<div class="joined">✓ このコミュニティに参加済みです</div>@else<form class="join-form" method="POST" action="{{ route('communities.join',$community['slug']) }}">@csrf<button class="join-button" type="submit">参加する</button></form>@endif
        </article>
        {{-- 参加メンバーを表示します。 --}}
        <section class="panel"><h2 class="section-title">参加メンバー</h2><div class="members">@foreach($participants as $participant)<div class="member"><div class="avatar">{{ mb_substr($participant,0,1) }}</div><div class="member-name">{{ $participant }}</div></div>@endforeach</div><p class="more">ほか {{ max(0,$community['members']-count($participants)) }}名が参加しています。</p></section>
        {{-- 開催予定イベントを表示します。 --}}
        <section class="panel"><h2 class="section-title">イベント情報</h2>@foreach($events as $event)<article class="event"><div><div class="event-date">{{ $event['date'] }}</div><div class="event-time">{{ $event['time'] }}</div></div><div class="event-title">{{ $event['title'] }}</div></article>@endforeach</section>
        {{-- 最近のチャットを表示します。 --}}
        <section class="panel"><h2 class="section-title">チャット</h2>
            @if(in_array($community['slug'], session('joined_communities', []), true))
                @error('message')<div class="chat-error" role="alert">{{ $message }}</div>@enderror
                <form class="chat-form" method="POST" action="{{ route('communities.messages.store', $community['slug']) }}">
                    @csrf
                    <input class="chat-input" type="text" name="message" value="{{ old('message') }}" maxlength="300" placeholder="チャット内容を入力" aria-label="チャット内容">
                    <button class="chat-send" type="submit">送信する</button>
                </form>
                <p class="chat-note">相手を傷つける言葉や不適切な言葉は送信できません。</p>
            @else
                <p class="chat-note">チャットを送信するにはコミュニティへ参加してください。</p>
            @endif
            @foreach($messages as $message)<article class="message"><div class="avatar">{{ mb_substr($message['name'],0,1) }}</div><div class="message-body"><div class="message-head"><span class="message-name">{{ $message['name'] }}</span><span class="message-time">{{ $message['time'] }}</span></div><div class="message-text">{{ $message['message'] }}</div></div></article>@endforeach</section>
        <a class="back" href="{{ route('communities.index') }}">← コミュニティ一覧へ戻る</a>
    </main>
    {{-- 共通フッターを表示します。 --}}
    @include('partials.footer')
</body>
</html>