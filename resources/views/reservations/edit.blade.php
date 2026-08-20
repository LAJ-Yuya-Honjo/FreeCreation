{{-- MVCのView: Controllerから受け取ったデータを使って「予約修正」画面を表示します。 --}}
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>予約を修正｜SPORTS LINK</title>
{{-- Viewのスタイル定義: レイアウト・色・レスポンシブ表示を設定します。 --}}
<style>:root{--blue:#0879c9;--sky:#eaf6fd;--line:#dbe4e9;--muted:#6d7a84}*{box-sizing:border-box}body{margin:0;background:#f6f8f9;color:#25313b;font-family:"Yu Gothic",Meiryo,sans-serif}.hero{background:#fff;border-bottom:1px solid var(--line);padding:42px 5vw}.hero>div,.container{width:min(720px,92%);margin:auto}.hero h1{margin:0 0 7px}.hero p{margin:0;color:var(--muted)}.container{padding:35px 0 70px}.card{background:#fff;border:1px solid var(--line);border-radius:12px;padding:28px}.summary{background:var(--sky);border-left:4px solid var(--blue);padding:14px 16px;border-radius:6px;margin-bottom:20px}.summary small{display:block;color:var(--blue);font-weight:800}.grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}.full{grid-column:1/-1}label{display:block;font-size:.82rem;font-weight:800;margin-bottom:6px}input,select,textarea{width:100%;border:1px solid var(--line);border-radius:7px;padding:12px 13px;font:inherit;background:#fff}.errors{background:#fff0ed;color:#8b281e;padding:13px 17px;border-radius:7px;margin-bottom:18px}.actions{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:20px}.save,.back{display:flex;align-items:center;justify-content:center;border-radius:7px;padding:14px;font-weight:900}.save{border:0;background:var(--blue);color:#fff}.back{border:1px solid var(--blue);color:var(--blue);text-decoration:none}@media(max-width:650px){.grid,.actions{grid-template-columns:1fr}.full{grid-column:auto}}</style>
</head>
<body>
{{-- 共通ヘッダーを表示します。 --}}
@include('partials.header')
<section class="hero">
<div>
<h1>予約を修正</h1>
<p>予約内容を変更して保存できます。</p>
</div>
</section>
{{-- 画面の主要コンテンツを表示します。 --}}
<main class="container">
<section class="card">
@if($errors->any())<div class="errors">
<ul>
{{-- Controllerから受け取ったデータを繰り返し表示します。 --}}
@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
</ul>
</div>@endif
<div class="summary">
<small>{{ $reservation->sport }}</small>
<strong>{{ $reservation->facility_name }}</strong>
</div>
{{-- 入力内容をControllerへ送信するフォームです。 --}}
<form method="POST" action="{{ route('reservations.update',$reservation) }}">@csrf @method('PUT')
<input type="hidden" name="sport" value="{{ $reservation->sport }}">
<input type="hidden" name="facility_name" value="{{ $reservation->facility_name }}">
<div class="grid">
<div>
<label for="court">コート</label>
<select id="court" name="court" required>
{{-- Controllerから受け取ったデータを繰り返し表示します。 --}}
@foreach(['Aコート','Bコート','Cコート'] as $court)<option value="{{ $court }}" {{ old('court',$reservation->court)===$court?'selected':'' }}>{{ $court }}</option>@endforeach
</select>
</div>
<div>
<label for="reservation_date">利用日</label>
<input id="reservation_date" type="date" name="reservation_date" min="{{ now()->format('Y-m-d') }}" value="{{ old('reservation_date',$reservation->reservation_date->format('Y-m-d')) }}" required>
</div>
<div>
<label for="start_time">開始時刻</label>
<input id="start_time" type="time" name="start_time" min="09:00" max="21:00" step="1800" value="{{ old('start_time',substr($reservation->start_time,0,5)) }}" required>
</div>
<div>
<label for="end_time">終了時刻</label>
<input id="end_time" type="time" name="end_time" min="10:00" max="22:00" step="1800" value="{{ old('end_time',substr($reservation->end_time,0,5)) }}" required>
</div>
<div class="full">
<label for="team_name">チーム名</label>
<input id="team_name" name="team_name" value="{{ old('team_name',$reservation->team_name) }}" required>
</div>
<div>
<label for="representative_name">お名前</label>
<input id="representative_name" name="representative_name" value="{{ old('representative_name',$reservation->representative_name) }}" required>
</div>
<div>
<label for="players">利用人数</label>
<input id="players" type="number" min="1" name="players" value="{{ old('players',$reservation->players) }}" required>
</div>
<div>
<label for="email">メールアドレス</label>
<input id="email" type="email" name="email" value="{{ old('email',$reservation->email) }}" required>
</div>
<div>
<label for="phone">電話番号</label>
<input id="phone" type="tel" name="phone" value="{{ old('phone',$reservation->phone) }}" required>
</div>
<div class="full">
<label for="notes">連絡事項（任意）</label>
<textarea id="notes" name="notes" rows="3">{{ old('notes',$reservation->notes) }}</textarea>
</div>
</div>
<div class="actions">
<button class="save" type="submit">修正内容を保存する</button>
<a class="back" href="{{ route('reservations.status',['date'=>$reservation->reservation_date->format('Y-m-d')]) }}">予約状況へ戻る</a>
</div>
</form>
</section>
</main>
{{-- 共通フッターを表示します。 --}}
@include('partials.footer')</body>
</html>
