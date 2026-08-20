{{-- MVCのView: Controllerから受け取ったデータを使って「お知らせ一覧」画面を表示します。 --}}
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>お知らせ｜SPORTS LINK</title>
{{-- Viewのスタイル定義: レイアウト・色・レスポンシブ表示を設定します。 --}}
<style>:root{--navy:#15283a;--blue:#0879c9;--sky:#eaf6fd;--ink:#25313b;--muted:#6d7a84;--line:#dbe4e9}*{box-sizing:border-box}body{margin:0;background:#f6f8f9;color:var(--ink);font-family:"Yu Gothic",Meiryo,sans-serif}a{text-decoration:none;color:inherit}.top{background:var(--navy);color:#fff;font-size:.78rem;padding:8px 5vw}.nav{height:72px;background:#fff;display:flex;align-items:center;justify-content:space-between;padding:0 5vw;border-bottom:1px solid var(--line)}.logo{font-size:1.55rem;font-weight:900;color:var(--navy)}.logo b{color:var(--blue)}.links{display:flex;gap:28px;font-size:.9rem;font-weight:700}.links .active{color:var(--blue)}.hero{background:#fff;border-bottom:1px solid var(--line);padding:48px 5vw}.hero>div,.container{width:min(960px,90%);margin:auto}.hero h1{font-size:2.35rem;margin:0 0 8px}.hero p{margin:0;color:var(--muted)}.container{padding:34px 0 70px}.filters{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:25px}.filters a{background:#fff;border:1px solid var(--line);padding:9px 15px;border-radius:20px;font-size:.8rem}.filters a.active{background:var(--blue);border-color:var(--blue);color:#fff}.list{background:#fff;border:1px solid var(--line);border-radius:9px;overflow:hidden}.notice{display:grid;grid-template-columns:105px 120px 1fr;gap:18px;padding:22px 25px;border-bottom:1px solid var(--line)}.notice:last-child{border-bottom:0}.date{font-size:.82rem;color:var(--muted)}.category{font-size:.72rem;color:var(--blue);background:var(--sky);border-radius:3px;padding:5px 8px;height:fit-content;text-align:center;font-weight:800}.notice h2{font-size:1rem;margin:0 0 7px}.notice p{font-size:.82rem;color:var(--muted);margin:0;line-height:1.65}.empty{text-align:center;padding:45px;color:var(--muted)}.pagination{display:flex;justify-content:center;align-items:center;gap:7px;margin-top:25px}.pagination a,.pagination span{min-width:38px;height:38px;display:grid;place-items:center;border:1px solid var(--line);background:#fff;border-radius:5px;font-size:.82rem}.pagination a:hover,.pagination .current{background:var(--blue);border-color:var(--blue);color:#fff}.pagination .disabled{color:#aab3b9;background:#eef1f3}footer{background:var(--navy);color:#c4d1da;padding:34px 5vw}@media(max-width:700px){.links{display:none}.notice{grid-template-columns:1fr;gap:8px}.category{width:fit-content}}</style>
</head>
<body>
{{-- 共通ヘッダーを表示します。 --}}
@include('partials.header')
<section class="hero">
<div>
<h1>お知らせ</h1>
<p>SPORTS LINKからの最新情報をご案内します。</p>
</div>
</section>
{{-- 画面の主要コンテンツを表示します。 --}}
<main class="container">
<div class="filters">
<a class="{{ !$category?'active':'' }}" href="{{ route('notices.index') }}">すべて</a>
{{-- Controllerから受け取ったデータを繰り返し表示します。 --}}
@foreach(['サービス','キャンペーン','メンテナンス','施設情報'] as $item)<a class="{{ $category===$item?'active':'' }}" href="{{ route('notices.index',['category'=>$item]) }}">{{ $item }}</a>@endforeach
</div>
<div class="list">
{{-- Controllerから受け取ったデータを繰り返し表示します。 --}}
@forelse($notices as $notice)<article class="notice">
<time class="date">{{ $notice['date'] }}</time>
<span class="category">{{ $notice['category'] }}</span>
<div>
<a href="{{ route('notices.show', $notice['slug']) }}">
<h2>{{ $notice['title'] }} →</h2>
</a>
<p>{{ $notice['summary'] }}</p>
</div>
</article>@empty<div class="empty">このカテゴリのお知らせはありません。</div>@endforelse
</div>
@if($notices->hasPages())<nav class="pagination" aria-label="お知らせページ">
<span class="{{ $notices->onFirstPage() ? 'disabled' : '' }}">
@if($notices->onFirstPage())‹@else<a href="{{ $notices->previousPageUrl() }}">‹</a>@endif
</span>
@for($page=1;$page<=$notices->lastPage();$page++)@if($page===$notices->currentPage())<span class="current">{{ $page }}</span>@else<a href="{{ $notices->url($page) }}">{{ $page }}</a>@endif @endfor
<span class="{{ $notices->hasMorePages() ? '' : 'disabled' }}">
@if($notices->hasMorePages())<a href="{{ $notices->nextPageUrl() }}">›</a>@else › @endif
</span>
</nav>@endif
</main>
{{-- 共通フッターを表示します。 --}}
@include('partials.footer')</body>
</html>
