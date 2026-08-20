{{-- MVCのView: Controllerから受け取ったデータを使って「お問い合わせ」画面を表示します。 --}}
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>お問い合わせ｜SPORTS LINK</title>
{{-- Viewのスタイル定義: レイアウト・色・レスポンシブ表示を設定します。 --}}
<style>:root{--blue:#0879c9;--line:#dbe4e9;--muted:#6d7a84}*{box-sizing:border-box}body{margin:0;background:#f6f8f9;color:#25313b;font-family:"Yu Gothic",Meiryo,sans-serif}.hero{background:#fff;color:#25313b;padding:50px 5vw;border-bottom:1px solid var(--line)}.hero>div,.container{width:min(720px,90%);margin:auto}.hero h1{margin:0 0 8px;font-size:2.3rem}.hero p{margin:0;color:var(--muted)}.container{padding:35px 0 70px}.panel{background:#fff;border:1px solid var(--line);border-radius:10px;padding:28px}.selection{display:block;padding-bottom:8px;margin-bottom:20px;border-bottom:1px solid var(--line)}.field{margin-bottom:18px}.optional{color:var(--muted);font-size:.75rem;font-weight:normal}label{display:block;font-weight:800;font-size:.85rem;margin-bottom:7px}input,select,textarea{width:100%;border:1px solid var(--line);border-radius:6px;padding:12px;font:inherit;background:#fff}input:focus,select:focus,textarea:focus{outline:3px solid #0879c926;border-color:var(--blue)}button{width:100%;border:0;border-radius:6px;background:var(--blue);color:#fff;padding:14px;font-weight:900}.success{background:#e6f8ed;color:#126238;padding:14px 16px;border-radius:6px;margin-bottom:18px}.errors{background:#fff0ed;color:#8b281e;padding:14px 18px;border-radius:6px;margin-bottom:18px}.note{font-size:.78rem;color:var(--muted);line-height:1.7}</style>
</head>
<body>
{{-- 共通ヘッダーを表示します。 --}}
@include('partials.header')
<section class="hero">
<div>
<h1>お問い合わせ</h1>
<p>スポーツ施設や予約に関するご質問を受け付けています。</p>
</div>
</section>
{{-- 画面の主要コンテンツを表示します。 --}}
<main class="container">
<section class="panel">
@if(session('success'))<div class="success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="errors">
<ul>
{{-- Controllerから受け取ったデータを繰り返し表示します。 --}}
@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
</ul>
</div>@endif
{{-- 入力内容をControllerへ送信するフォームです。 --}}
<form method="POST" action="{{ route('contact.send') }}">@csrf
<div class="selection">
<div class="field">
<label for="sport">競技 <span class="optional">（任意）</span>
</label>
<select id="sport" name="sport">
<option value="">選択しない</option>
{{-- Controllerから受け取ったデータを繰り返し表示します。 --}}
@foreach(config('sports') as $sport => $meta)<option value="{{ $sport }}" {{ old('sport')===$sport?'selected':'' }}>{{ $meta['icon'] }} {{ $sport }}</option>@endforeach
</select>
</div>
<div class="field">
<label for="facility">施設名 <span class="optional">（任意）</span>
</label>
<select id="facility" name="facility">
<option value="">選択しない</option>
{{-- Controllerから受け取ったデータを繰り返し表示します。 --}}
@foreach($facilities as $facility)<option value="{{ $facility['name'] }}" data-sport="{{ $facility['type'] }}" data-area="{{ $facility['area'] }}" {{ old('facility')===$facility['name']?'selected':'' }}>{{ $facility['name'] }}</option>@endforeach
</select>
</div>
<div class="field">
<label for="area">場所 <span class="optional">（任意）</span>
</label>
<select id="area" name="area">
<option value="">選択しない</option>
{{-- Controllerから受け取ったデータを繰り返し表示します。 --}}
@foreach(config('prefectures') as $area)<option value="{{ $area }}" {{ old('area')===$area?'selected':'' }}>{{ $area }}</option>@endforeach
</select>
</div>
</div>
<div class="field">
<label for="name">お名前</label>
<input id="name" name="name" value="{{ old('name') }}" required>
</div>
<div class="field">
<label for="email">メールアドレス</label>
<input id="email" type="email" name="email" value="{{ old('email') }}" required>
</div>
<div class="field">
<label for="phone">電話番号</label>
<input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required>
</div>
<div class="field">
<label for="subject">件名</label>
<input id="subject" name="subject" value="{{ old('subject') }}" required>
</div>
<div class="field">
<label for="message">お問い合わせ内容</label>
<textarea id="message" name="message" rows="7" required>{{ old('message') }}</textarea>
</div>
<button type="submit">送信する</button>
<p class="note">送信いただいた内容を確認後、担当者よりご連絡します。</p>
</form>
</section>
</main>
<script>(function(){const sport=document.getElementById('sport'),area=document.getElementById('area'),facility=document.getElementById('facility');function filter(){const selected=facility.value;let visible=false;Array.from(facility.options).forEach(function(option,index){if(index===0)return;const show=(!sport.value||option.dataset.sport===sport.value)&&(!area.value||option.dataset.area===area.value);option.hidden=!show;if(show&&option.value===selected)visible=true;});if(selected&&!visible)facility.value='';}sport.addEventListener('change',filter);area.addEventListener('change',filter);filter();})();</script>
{{-- 共通フッターを表示します。 --}}
@include('partials.footer')</body>
</html>
