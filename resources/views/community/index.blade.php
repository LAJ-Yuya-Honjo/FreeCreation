{{-- MVCのView: Controllerから受け取ったデータを使って「コミュニティ一覧」画面を表示します。 --}}
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>コミュニティ｜SPORTS LINK</title>
{{-- Viewのスタイル定義: レイアウト・色・レスポンシブ表示を設定します。 --}}
<style>:root{--navy:#15283a;--blue:#0879c9;--sky:#eaf6fd;--ink:#25313b;--muted:#6d7a84;--line:#dbe4e9}*{box-sizing:border-box}body{margin:0;background:#f6f8f9;color:var(--ink);font-family:"Yu Gothic",Meiryo,sans-serif}a{text-decoration:none;color:inherit}.top{background:var(--navy);color:#fff;font-size:.78rem;padding:8px 5vw}.nav{height:72px;background:#fff;display:flex;align-items:center;justify-content:space-between;padding:0 5vw;border-bottom:1px solid var(--line)}.logo{font-size:1.55rem;font-weight:900;color:var(--navy)}.logo b{color:var(--blue)}.links{display:flex;gap:28px;font-size:.9rem;font-weight:700}.links .active{color:var(--blue)}.hero{background:linear-gradient(120deg,#143f60,#0879c9);color:#fff;padding:54px 5vw}.hero>div,.container{width:min(1100px,90%);margin:auto}.hero h1{font-size:2.4rem;margin:0 0 9px}.hero p{margin:0;color:#d8efff}.container{padding:38px 0 70px}.search{background:#fff;border:1px solid var(--line);border-radius:9px;padding:18px;display:grid;grid-template-columns:1fr 1fr auto;gap:10px;margin-bottom:30px}.search select{border:1px solid var(--line);border-radius:5px;padding:12px;font:inherit}.search button{cursor:pointer;border:0;border-radius:5px;background:var(--blue);color:#fff;padding:0 28px;font-weight:800}.head{display:flex;justify-content:space-between;align-items:end;margin-bottom:18px}.head h2{margin:0}.count{color:var(--blue);font-weight:800}.cards{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}.card{background:#fff;border:1px solid var(--line);border-radius:9px;padding:22px}.icon{width:54px;height:54px;border-radius:50%;background:var(--sky);display:grid;place-items:center;font-size:1.6rem}.sport{color:var(--blue);font-size:.75rem;font-weight:900;margin-top:16px}.card h3{font-size:1.05rem;margin:5px 0 9px}.desc{color:var(--muted);font-size:.83rem;line-height:1.7;height:46px}.meta{border-top:1px solid var(--line);padding-top:13px;margin-top:16px;font-size:.78rem;color:var(--muted);display:flex;justify-content:space-between}.community-actions{display:grid;grid-template-columns:1fr;gap:8px;margin-top:15px}.community-actions form{margin:0}.join,.participate{display:flex;align-items:center;justify-content:center;width:100%;height:40px;text-align:center;border-radius:5px;padding:9px;font-weight:800;font:inherit}.join{border:1px solid var(--blue);color:var(--blue)}.participate{border:1px solid var(--blue);background:var(--blue);color:#fff}.success{background:#e6f8ed;color:#126238;padding:13px 16px;border-radius:6px;margin-bottom:20px}.empty{grid-column:1/-1;text-align:center;background:#fff;padding:45px;color:var(--muted)}footer{background:var(--navy);color:#c4d1da;padding:34px 5vw}@media(max-width:760px){.links{display:none}.cards{grid-template-columns:1fr}.search{grid-template-columns:1fr}.search button{padding:13px}}</style>
</head>
<body>
{{-- 共通ヘッダーを表示します。 --}}
@include('partials.header')
<section class="hero">
<div>
<h1>スポーツ仲間を見つけよう</h1>
<p>同じ競技を楽しむコミュニティとつながり、新しい一歩を踏み出そう。</p>
</div>
</section>
{{-- 画面の主要コンテンツを表示します。 --}}
<main class="container">
@if(session('success'))<div class="success" role="status">{{ session('success') }}</div>@endif
{{-- 入力内容をControllerへ送信するフォームです。 --}}
<form class="search" method="GET">
<select name="sport">
<option value="">すべての競技</option>
{{-- Controllerから受け取ったデータを繰り返し表示します。 --}}
@foreach(config('sports') as $item => $meta)<option value="{{ $item }}" {{ $sport===$item?'selected':'' }}>{{ $meta['icon'] }} {{ $item }}</option>@endforeach
</select>
<select name="area">
<option value="">すべてのエリア</option>
{{-- Controllerから受け取ったデータを繰り返し表示します。 --}}
@foreach(config('prefectures') as $item)<option value="{{ $item }}" {{ $area===$item?'selected':'' }}>{{ $item }}</option>@endforeach
</select>
<button>検索する</button>
</form>
<div class="head">
<h2>コミュニティ一覧</h2>
<div class="count">{{ $communities->count() }}件</div>
</div>
<div class="cards">
{{-- Controllerから受け取ったデータを繰り返し表示します。 --}}
@forelse($communities as $community)<article class="card">
<div class="icon">{{ $community['icon'] }}</div>
<div class="sport">{{ $community['sport'] }}・{{ $community['area'] }}</div>
<h3>{{ $community['name'] }}</h3>
<p class="desc">{{ $community['description'] }}</p>
<div class="meta">
<span>👥 {{ $community['members'] }}人</span>
<span>📅 {{ $community['frequency'] }}</span>
</div>
<div class="community-actions">@if(in_array($community['slug'], session('joined_communities', []), true))<a class="participate" href="{{ route('communities.show', $community['slug']) }}">詳細へ</a>@else<form method="POST" action="{{ route('communities.join', $community['slug']) }}">@csrf<button class="participate" type="submit">参加する</button></form>@endif</div>
</article>@empty<div class="empty">条件に合うコミュニティが見つかりませんでした。</div>@endforelse
</div>
</main>
{{-- 共通フッターを表示します。 --}}
@include('partials.footer')</body>
</html>
