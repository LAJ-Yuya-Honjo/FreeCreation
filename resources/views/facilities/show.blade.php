{{-- MVCのView: Controllerから受け取ったデータを使って「施設詳細」画面を表示します。 --}}
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $facility['name'] }}｜SPORTS LINK</title>
{{-- Viewのスタイル定義: レイアウト・色・レスポンシブ表示を設定します。 --}}
<style>:root{--blue:#0879c9;--navy:#15283a;--sky:#eaf6fd;--line:#dbe4e9;--muted:#6d7a84}*{box-sizing:border-box}body{margin:0;background:#f6f8f9;color:#25313b;font-family:"Yu Gothic",Meiryo,sans-serif}a{text-decoration:none;color:inherit}.hero{height:300px;background-size:cover;background-position:center;position:relative}.hero:after{content:"";position:absolute;inset:0;background:linear-gradient(90deg,rgba(16,37,53,.82),rgba(16,37,53,.15))}.hero-inner,.container{width:min(1000px,90%);margin:auto}.hero-inner{position:relative;z-index:1;color:#fff;padding-top:75px}.type{display:inline-block;background:#fff;color:var(--blue);padding:5px 10px;border-radius:4px;font-weight:900;font-size:.78rem}.hero h1{font-size:clamp(2rem,5vw,3rem);margin:12px 0 8px}.container{padding:35px 0 70px;display:grid;grid-template-columns:1fr 310px;gap:24px}.panel{background:#fff;border:1px solid var(--line);border-radius:10px;padding:25px;margin-bottom:20px}.panel h2{margin:0 0 18px}.facts{display:grid;grid-template-columns:1fr 1fr;gap:14px}.fact{background:#f7f9fa;padding:15px;border-radius:7px}.label{font-size:.75rem;color:var(--muted);margin-bottom:5px}.tags{display:flex;gap:8px;flex-wrap:wrap}.tag{background:var(--sky);color:#14618d;padding:7px 10px;border-radius:4px;font-size:.8rem}.price{font-size:1.6rem;color:var(--blue);font-weight:900}.reserve{display:block;background:var(--blue);color:#fff;text-align:center;padding:14px;border-radius:6px;font-weight:900;margin-top:18px}.back{display:inline-block;color:var(--blue);font-weight:800;margin-top:10px}@media(max-width:760px){.container{grid-template-columns:1fr}.hero{height:250px}.facts{grid-template-columns:1fr}}</style>
</head>
<body>
{{-- 共通ヘッダーを表示します。 --}}
@include('partials.header')
<section class="hero" style="background-image:url('{{ asset($facility['image']) }}')">
<div class="hero-inner">
<span class="type">{{ $facility['type'] }}</span>
<h1>{{ $facility['name'] }}</h1>
<p>📍 {{ $facility['area'] }} {{ $facility['city'] }}</p>
</div>
</section>
{{-- 画面の主要コンテンツを表示します。 --}}
<main class="container">
<div>
<section class="panel">
<h2>施設情報</h2>
<div class="facts">
<div class="fact">
<div class="label">競技</div>
<strong>{{ $facility['type'] }}</strong>
</div>
<div class="fact">
<div class="label">所在地</div>
<strong>{{ $facility['area'] }} {{ $facility['city'] }}</strong>
</div>
<div class="fact">
<div class="label">営業時間</div>
<strong>9:00〜22:00</strong>
</div>
<div class="fact">
<div class="label">利用可能コート</div>
<strong>A・B・Cコート</strong>
</div>
</div>
</section>
<section class="panel">
<h2>設備・特徴</h2>
<div class="tags">
{{-- Controllerから受け取ったデータを繰り返し表示します。 --}}
@foreach($facility['tags'] as $tag)<span class="tag">{{ $tag }}</span>@endforeach
</div>
</section>
<section class="panel">
<h2>ご利用上の注意</h2>
<p>利用開始時間までに受付をお済ませください。施設内ではスタッフの案内に従い、安全にご利用ください。</p>
</section>
<a class="back" href="{{ route('facilities.index') }}">← スポーツ施設一覧へ戻る</a>
</div>
<aside>
<section class="panel">
<div class="label">施設利用料金</div>
<div class="price">{{ $facility['price'] }}</div>
<a class="reserve" href="{{ route('reservations.index',['facility'=>$facility['name']]) }}">この施設を予約する</a>
</section>
</aside>
</main>
{{-- 共通フッターを表示します。 --}}
@include('partials.footer')</body>
</html>
