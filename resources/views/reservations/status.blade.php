{{-- MVCのView: Controllerから受け取ったデータを使って「予約状況」画面を表示します。 --}}
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>予約状況｜SPORTS LINK</title>
{{-- Viewのスタイル定義: レイアウト・色・レスポンシブ表示を設定します。 --}}
<style>:root{--blue:#0879c9;--sky:#eaf6fd;--line:#dbe4e9;--muted:#6d7a84}*{box-sizing:border-box}body{margin:0;background:#f6f8f9;color:#25313b;font-family:"Yu Gothic",Meiryo,sans-serif}.hero{background:#fff;border-bottom:1px solid var(--line);padding:45px 5vw}.hero>div,.container{width:min(1000px,90%);margin:auto}.hero h1{font-size:2.3rem;margin:0 0 8px}.hero p{color:var(--muted);margin:0}.container{padding:34px 0 70px}.panel{background:#fff;border:1px solid var(--line);border-radius:10px;padding:26px}.sport-label{font-size:.78rem;font-weight:800;margin-bottom:9px}.sport-picker{display:grid;grid-template-columns:repeat(7,1fr);gap:8px;margin-bottom:22px}.sport-tab{min-height:70px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:5px;border:1px solid var(--line);border-radius:8px;color:#4a5963;text-decoration:none;background:#fff;font-size:.75rem;font-weight:800}.sport-tab .tab-icon{font-size:1.55rem}.sport-tab:hover,.sport-tab.active{border-color:var(--tab-color,var(--blue));background:var(--tab-pale,var(--sky));color:var(--tab-color,var(--blue));box-shadow:0 0 0 2px var(--tab-pale,var(--sky))}.filter{display:grid;grid-template-columns:1.5fr 1fr 1fr auto;gap:10px;align-items:end;margin-bottom:24px}.field label{display:block;font-size:.72rem;font-weight:800;margin-bottom:6px;color:#53636e}.field input,.field select{width:100%;min-width:0;border:1px solid var(--line);border-radius:5px;padding:12px;font:inherit;background:#fff}.filter button{cursor:pointer;height:46px;border:0;border-radius:5px;background:var(--blue);color:#fff;padding:0 22px;font-weight:800}.search-result{margin-bottom:20px;padding:12px 15px;border-radius:6px;background:var(--sky);color:var(--blue);font-weight:800}.alert{background:#e6f8ed;color:#126238;padding:13px 16px;border-radius:6px;margin-bottom:18px}.sport-group{margin-top:25px}.sport-heading{display:flex;align-items:center;gap:10px;padding:13px 16px;border-radius:8px;background:var(--sport-pale);color:var(--sport-color);margin:0 0 12px;font-size:1.08rem}.sport-heading .icon{font-size:1.45rem}.sport-heading .number{margin-left:auto;font-size:.76rem}.booking{border:1px solid var(--line);border-left:5px solid var(--sport-color,var(--blue));border-radius:8px;padding:17px;margin-bottom:12px;display:flex;justify-content:space-between;gap:18px}.sport{display:inline-block;background:var(--sport-pale,var(--sky));color:var(--sport-color,var(--blue));font-size:.72rem;font-weight:900;padding:4px 7px;border-radius:3px}.facility{font-weight:900;margin:7px 0 2px}.court{color:var(--muted);font-size:.78rem}.time{font-size:1.15rem;font-weight:900;margin:4px 0}.team{font-weight:700}.meta{color:var(--muted);font-size:.8rem;margin-top:5px}.booking-actions{display:flex;align-items:center;gap:8px}.edit,.cancel{display:inline-flex;align-items:center;justify-content:center;border-radius:5px;padding:9px 12px;font-weight:800;font-size:.82rem;white-space:nowrap}.edit{border:1px solid var(--blue);background:#fff;color:var(--blue);text-decoration:none}.cancel{border:0;background:#fff0ed;color:#9f3325}.cancel-modal[hidden]{display:none}.cancel-modal{position:fixed;inset:0;z-index:1000;display:grid;place-items:center;padding:20px;background:rgba(21,40,58,.55)}.cancel-dialog{width:min(420px,100%);background:#fff;border-radius:12px;padding:28px;box-shadow:0 24px 60px rgba(0,0,0,.25);text-align:center}.cancel-dialog h2{margin:0 0 10px;font-size:1.3rem}.cancel-dialog p{margin:0;color:var(--muted)}.cancel-actions{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:24px}.modal-no,.modal-yes{border:0;border-radius:6px;padding:12px;font-weight:900}.modal-no{background:#edf1f4;color:#42515c}.modal-yes{background:#c54132;color:#fff}.empty{text-align:center;color:var(--muted);padding:40px;border:1px dashed var(--line);border-radius:8px}@media(max-width:950px){.sport-picker{grid-template-columns:repeat(4,1fr)}.filter{grid-template-columns:1fr 1fr}.filter button{height:46px}}@media(max-width:650px){.sport-picker{grid-template-columns:repeat(2,1fr)}.filter{grid-template-columns:1fr}.booking{display:block}.booking-actions{margin-top:14px}.cancel{margin-top:0}}</style>
</head>
<body>
{{-- 共通ヘッダーを表示します。 --}}
@include('partials.header')<section class="hero">
<div>
<h1>予約状況</h1>
<p>競技・施設名・場所・日程から予約状況を確認できます。</p>
</div>
</section>
{{-- 画面の主要コンテンツを表示します。 --}}
<main class="container">
<div class="panel">
@if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
<div class="sport-label">競技を選択</div>
<nav class="sport-picker" aria-label="競技から予約状況を検索">
<a class="sport-tab {{ !$sport ? 'active' : '' }}" href="{{ route('reservations.status', array_filter(['area'=>$area,'date'=>$date])) }}">
<span class="tab-icon">◉</span>すべて</a>
{{-- Controllerから受け取ったデータを繰り返し表示します。 --}}
@foreach(config('sports') as $sportName => $meta)<a class="sport-tab {{ $sport===$sportName ? 'active' : '' }}" style="--tab-color:{{ $meta['color'] }};--tab-pale:{{ $meta['pale'] }}" href="{{ route('reservations.status', array_filter(['sport'=>$sportName,'area'=>$area,'date'=>$date])) }}">
<span class="tab-icon">{{ $meta['icon'] }}</span>{{ $sportName }}</a>@endforeach
</nav>
{{-- 入力内容をControllerへ送信するフォームです。 --}}
<form id="status-search-form" class="filter" method="GET" action="{{ route('reservations.status') }}">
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
<input id="date" type="date" name="date" value="{{ $date }}">
</div>
<button type="submit" form="status-search-form" name="searched" value="1">検索する</button>
</form>
@if(request()->boolean('searched'))<div class="search-result" role="status">検索結果：{{ $reservations->count() }}件</div>@endif
{{-- Controllerから受け取ったデータを繰り返し表示します。 --}}
@forelse($groupedReservations as $sportName => $sportReservations)
@php($sportMeta = config('sports.'.$sportName, ['icon'=>'●','color'=>'#687782','pale'=>'#eef1f3']))
<section class="sport-group" style="--sport-color:{{ $sportMeta['color'] }};--sport-pale:{{ $sportMeta['pale'] }}">
<h2 class="sport-heading">
<span class="icon">{{ $sportMeta['icon'] }}</span>{{ $sportName }}<span class="number">{{ $sportReservations->count() }}件</span>
</h2>
{{-- Controllerから受け取ったデータを繰り返し表示します。 --}}
@foreach($sportReservations as $reservation)<article class="booking">
<div>
<span class="sport">{{ $sportName }}</span>
<div class="facility">{{ $reservation->facility_name ?: '旧予約データ' }}</div>
<div class="court">{{ $reservation->court }}</div>
<div class="time">{{ substr($reservation->start_time,0,5) }} – {{ substr($reservation->end_time,0,5) }}</div>
<div class="team">{{ $reservation->team_name }}</div>
<div class="meta">{{ $reservation->representative_name }} / {{ $reservation->players }}名</div>
</div>
<div class="booking-actions">
<a class="edit" href="{{ route('reservations.edit',$reservation) }}">予約を修正</a>
{{-- 入力内容をControllerへ送信するフォームです。 --}}
<form method="POST" action="{{ route('reservations.destroy',$reservation) }}" class="cancel-form">@csrf @method('DELETE')<button class="cancel">予約を取り消す</button>
</form>
</div>
</article>@endforeach
</section>
@empty<div class="empty">選択した条件の予約はありません。</div>@endforelse
</div>
</main>
<div id="cancel-modal" class="cancel-modal" role="dialog" aria-modal="true" aria-labelledby="cancel-modal-title" hidden>
    <div class="cancel-dialog">
        <h2 id="cancel-modal-title">予約を取り消しますか？</h2>
        <p>取り消した予約は元に戻せません。</p>
        <div class="cancel-actions">
            <button id="cancel-yes" class="modal-yes" type="button">はい</button>
            <button id="cancel-no" class="modal-no" type="button">いいえ</button>
        </div>
    </div>
</div>
<script>
(function () {
    const modal = document.getElementById('cancel-modal');
    const noButton = document.getElementById('cancel-no');
    const yesButton = document.getElementById('cancel-yes');
    let pendingForm = null;
    document.querySelectorAll('.cancel-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            pendingForm = form;
            modal.hidden = false;
            noButton.focus();
        });
    });
    function closeModal() {
        modal.hidden = true;
        pendingForm = null;
    }
    noButton.addEventListener('click', closeModal);
    yesButton.addEventListener('click', function () {
        if (pendingForm) pendingForm.submit();
    });
    modal.addEventListener('click', function (event) {
        if (event.target === modal) closeModal();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !modal.hidden) closeModal();
    });
})();
</script>
{{-- 共通フッターを表示します。 --}}
@include('partials.footer')</body>
</html>
