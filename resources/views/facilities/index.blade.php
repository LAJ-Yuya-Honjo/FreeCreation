{{-- MVCのView: Controllerから受け取ったデータを使って「スポーツ施設一覧・検索」画面を表示します。 --}}
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>スポーツ施設予約｜SPORTS LINK</title>
{{-- Viewのスタイル定義: レイアウト・色・レスポンシブ表示を設定します。 --}}
<style>:root{--blue:#0879c9;--navy:#15283a;--line:#dbe4e9;--muted:#6d7a84;--sky:#eaf6fd}*{box-sizing:border-box}body{margin:0;background:#f6f8f9;color:#25313b;font-family:"Yu Gothic",Meiryo,sans-serif}a{text-decoration:none;color:inherit}.hero{background:linear-gradient(120deg,#143f60,#0879c9);color:#fff;padding:54px 5vw}.hero>div,.container{width:min(1120px,90%);margin:auto}.hero h1{font-size:2.4rem;margin:0 0 8px}.hero p{margin:0;color:#d8efff}.container{padding:35px 0 70px}.sport-label{font-size:.78rem;font-weight:800;margin-bottom:9px}.sport-picker{display:grid;grid-template-columns:repeat(7,1fr);gap:8px;margin-bottom:22px}.sport-tab{min-height:70px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:5px;border:1px solid var(--line);border-radius:8px;color:#4a5963;text-decoration:none;background:#fff;font-size:.75rem;font-weight:800}.sport-tab .tab-icon{font-size:1.55rem}.sport-tab:hover,.sport-tab.active{border-color:var(--tab-color,var(--blue));background:var(--tab-pale,var(--sky));color:var(--tab-color,var(--blue));box-shadow:0 0 0 2px var(--tab-pale,var(--sky))}.search{background:#fff;border:1px solid var(--line);border-radius:9px;padding:18px;display:grid;grid-template-columns:1.5fr 1fr 1fr auto;gap:11px;align-items:end;margin-bottom:30px}.field label{display:block;font-size:.72rem;font-weight:800;margin-bottom:6px;color:#53636e}.field select,.field input{width:100%;min-width:0;border:1px solid var(--line);border-radius:5px;padding:12px;font:inherit;background:#fff}.search button{cursor:pointer;height:46px;border:0;border-radius:5px;background:var(--blue);color:#fff;padding:0 25px;font-weight:800}.search-result{margin:-14px 0 24px;padding:12px 15px;border-radius:6px;background:var(--sky);color:var(--blue);font-weight:800}.head{display:flex;justify-content:space-between;align-items:end;margin-bottom:18px}.head h2{margin:0}.count{color:var(--blue);font-weight:800}.cards{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}.card{background:#fff;border:1px solid var(--line);border-radius:9px;overflow:hidden;transition:.2s}.card:hover{transform:translateY(-4px);box-shadow:0 12px 28px #1c405718}.photo{height:150px;position:relative;background:linear-gradient(135deg,#57a629,#173f24);background-size:cover;background-position:center}.photo.blue{background-image:linear-gradient(135deg,#31a6db,#183c6b)}.photo.orange{background-image:linear-gradient(135deg,#f8ad3c,#8e3d22)}.photo.green{background-image:linear-gradient(135deg,#8cc64a,#326245)}.photo.purple{background-image:linear-gradient(135deg,#8b70cf,#38336e)}.photo.teal{background-image:linear-gradient(135deg,#36b6a2,#185269)}.type{position:absolute;top:12px;left:12px;background:#fff;color:var(--blue);padding:5px 9px;border-radius:4px;font-size:.72rem;font-weight:900}.body{padding:17px}.area{font-size:.76rem;color:var(--muted)}h3{font-size:1.02rem;margin:5px 0 12px}.tags{display:flex;gap:6px}.tag{font-size:.7rem;background:var(--sky);color:#14618d;padding:4px 7px}.price{display:flex;justify-content:space-between;border-top:1px solid var(--line);margin-top:15px;padding-top:13px;font-size:.8rem}.price b{color:var(--blue)}.details,.reserve{display:block;text-align:center;padding:11px;margin-top:10px;border-radius:5px;font-weight:800}.details{border:1px solid var(--blue);color:var(--blue);background:#fff}.reserve{background:var(--blue);color:#fff}.empty{grid-column:1/-1;background:#fff;padding:45px;text-align:center;color:var(--muted)}@media(max-width:950px){.sport-picker{grid-template-columns:repeat(4,1fr)}.search{grid-template-columns:1fr 1fr}.search button{height:46px}.cards{grid-template-columns:repeat(2,1fr)}}@media(max-width:650px){.sport-picker{grid-template-columns:repeat(2,1fr)}.search,.cards{grid-template-columns:1fr}}</style>
</head>
<body>
{{-- 共通ヘッダーを表示します。 --}}
@include('partials.header')<section class="hero">
<div>
<h1>スポーツ施設予約</h1>
<p>競技・施設名・場所・日程から利用したい施設を検索できます。</p>
</div>
</section>
{{-- 画面の主要コンテンツを表示します。 --}}
<main class="container">
<div class="sport-label">競技を選択</div>
<nav class="sport-picker" aria-label="競技から施設を検索">
<a class="sport-tab {{ !$sport ? 'active' : '' }}" href="{{ route('facilities.index', array_filter(['area'=>$area,'date'=>$date])) }}">
<span class="tab-icon">◉</span>すべて</a>
{{-- Controllerから受け取ったデータを繰り返し表示します。 --}}
@foreach(config('sports') as $sportName => $meta)<a class="sport-tab {{ $sport===$sportName ? 'active' : '' }}" style="--tab-color:{{ $meta['color'] }};--tab-pale:{{ $meta['pale'] }}" href="{{ route('facilities.index', array_filter(['sport'=>$sportName,'area'=>$area,'date'=>$date])) }}">
<span class="tab-icon">{{ $meta['icon'] }}</span>{{ $sportName }}</a>@endforeach
</nav>
{{-- 入力内容をControllerへ送信するフォームです。 --}}
<form id="facility-search-form" class="search" method="GET" action="{{ route('facilities.index') }}">
@if($sport)<input type="hidden" name="sport" value="{{ $sport }}">@endif
<div class="field">
<label for="facility">施設名</label>
<select id="facility" name="facility">
<option value="">すべての施設</option>
{{-- Controllerから受け取ったデータを繰り返し表示します。 --}}
@foreach($facilityOptions as $item)<option value="{{ $item['name'] }}" {{ $facilityName===$item['name']?'selected':'' }}>{{ $item['name'] }}</option>@endforeach
</select>
</div>
<div class="field">
<label for="area">場所</label>
<select id="area" name="area">
<option value="">全国</option>
{{-- Controllerから受け取ったデータを繰り返し表示します。 --}}
@foreach(config('prefectures') as $item)<option value="{{ $item }}" {{ $area===$item?'selected':'' }}>{{ $item }}</option>@endforeach
</select>
</div>
<div class="field">
<label for="date">日程</label>
<input id="date" type="date" name="date" min="{{ now()->format('Y-m-d') }}" value="{{ $date }}">
</div>
<button type="submit" form="facility-search-form" name="searched" value="1">検索する</button>
</form>
@if(request()->boolean('searched'))<div class="search-result" role="status">検索結果：{{ $facilities->count() }}件</div>@endif
<div class="head">
<h2>スポーツ施設一覧</h2>
<div class="count">{{ $facilities->count() }}件</div>
</div>
<div class="cards">
{{-- Controllerから受け取ったデータを繰り返し表示します。 --}}
@forelse($facilities as $facility)<article class="card">
<div class="photo {{ $facility['tone'] }}" @if(!empty($facility['image'])) style="background-image:linear-gradient(0deg,rgba(10,30,45,.15),rgba(10,30,45,.02)),url('{{ asset($facility['image']) }}')" @endif>
<span class="type">{{ $facility['type'] }}</span>
</div>
<div class="body">
<div class="area">📍 {{ $facility['area'] }} {{ $facility['city'] }}</div>
<h3>{{ $facility['name'] }}</h3>
<div class="tags">
{{-- Controllerから受け取ったデータを繰り返し表示します。 --}}
@foreach($facility['tags'] as $tag)<span class="tag">{{ $tag }}</span>@endforeach
</div>
<div class="price">
<span>施設利用</span>
<b>{{ $facility['price'] }}</b>
</div>
<a class="details" href="{{ route('facilities.show', ['facility'=>$facility['name']]) }}">施設詳細を見る</a>
<a class="reserve" href="{{ route('reservations.index', ['facility'=>$facility['name'], 'date'=>$date]) }}">施設を予約する</a>
</div>
</article>@empty<div class="empty">条件に合う施設が見つかりませんでした。</div>@endforelse
</div>
</main>
{{-- 共通フッターを表示します。 --}}
@include('partials.footer')</body>
</html>
