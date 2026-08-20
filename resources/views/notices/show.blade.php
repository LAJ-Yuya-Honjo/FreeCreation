{{-- MVCのView: Controllerから受け取ったデータを使って「お知らせ詳細」画面を表示します。 --}}
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $notice['title'] }}｜SPORTS LINK</title>
{{-- Viewのスタイル定義: レイアウト・色・レスポンシブ表示を設定します。 --}}
<style>:root{--navy:#15283a;--blue:#0879c9;--sky:#eaf6fd;--ink:#25313b;--muted:#6d7a84;--line:#dbe4e9}*{box-sizing:border-box}body{margin:0;background:#f6f8f9;color:var(--ink);font-family:"Yu Gothic",Meiryo,sans-serif}a{text-decoration:none;color:inherit}.top{background:var(--navy);color:#fff;font-size:.78rem;padding:8px 5vw}.nav{height:72px;background:#fff;display:flex;align-items:center;justify-content:space-between;padding:0 5vw;border-bottom:1px solid var(--line)}.logo{font-size:1.55rem;font-weight:900;color:var(--navy)}.logo b{color:var(--blue)}.links{display:flex;gap:28px;font-size:.9rem;font-weight:700}.links .active{color:var(--blue)}.container{width:min(820px,90%);margin:38px auto 70px}.breadcrumb{font-size:.8rem;color:var(--muted);margin-bottom:22px}.breadcrumb a{color:var(--blue)}article{background:#fff;border:1px solid var(--line);border-radius:10px;padding:clamp(25px,5vw,52px)}.meta{display:flex;align-items:center;gap:14px;margin-bottom:18px}.category{font-size:.72rem;background:var(--sky);color:var(--blue);padding:6px 10px;border-radius:4px;font-weight:800}.date{font-size:.82rem;color:var(--muted)}h1{font-size:clamp(1.55rem,4vw,2.15rem);line-height:1.45;margin:0;padding-bottom:25px;border-bottom:1px solid var(--line)}.lead{font-weight:700;font-size:1.02rem;line-height:1.8;margin:28px 0}.body{font-size:.94rem;line-height:2;color:#43515b}.back{display:inline-block;margin-top:34px;border:1px solid var(--blue);color:var(--blue);border-radius:5px;padding:11px 18px;font-weight:800}footer{background:var(--navy);color:#c4d1da;padding:34px 5vw}@media(max-width:700px){.links{display:none}}</style>
</head>
<body>
{{-- 共通ヘッダーを表示します。 --}}
@include('partials.header')
{{-- 画面の主要コンテンツを表示します。 --}}
<main class="container">
<div class="breadcrumb">
<a href="{{ route('facilities.index') }}">ホーム</a>　›　<a href="{{ route('notices.index') }}">お知らせ</a>　›　{{ $notice['title'] }}</div>
<article>
<div class="meta">
<span class="category">{{ $notice['category'] }}</span>
<time class="date">{{ $notice['date'] }}</time>
</div>
<h1>{{ $notice['title'] }}</h1>
<p class="lead">{{ $notice['summary'] }}</p>
<div class="body">{!! nl2br(e($notice['body'])) !!}</div>
<a class="back" href="{{ route('notices.index') }}">← お知らせ一覧へ戻る</a>
</article>
</main>
{{-- 共通フッターを表示します。 --}}
@include('partials.footer')</body>
</html>
