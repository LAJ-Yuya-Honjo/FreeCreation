{{-- MVCのView: Controllerから受け取ったデータを使って「予約入力」画面を表示します。 --}}
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>コート予約｜SPORTS LINK</title>
    {{-- Viewのスタイル定義: レイアウト・色・レスポンシブ表示を設定します。 --}}
<style>
        :root{--navy:#15283a;--blue:#0879c9;--sky:#eaf6fd;--ink:#25313b;--white:#fff;--muted:#6d7a84;--line:#dbe4e9}
        *{box-sizing:border-box}
        body{margin:0;background:#f6f8f9;color:var(--ink);font-family:"Yu Gothic",Meiryo,sans-serif}
        .hero{padding:26px 5vw;background:linear-gradient(120deg,#15283a 0%,#0879c9 100%);color:#fff}
        .hero>p,.hero>h1{width:min(1120px,90%);margin-left:auto;margin-right:auto}
        .hero p{color:#d8efff;margin-top:0;margin-bottom:4px;font-weight:bold}
        .hero h1{font-size:clamp(1.8rem,3vw,2.4rem);line-height:1.15;margin-top:0;margin-bottom:0}
        .hero h1 em{color:#8fd4ff;font-style:normal}
        .hero-note{margin-top:10px!important;margin-bottom:0!important;font-weight:normal!important}
        main{width:min(720px,92%);margin:40px auto 70px;display:grid;grid-template-columns:minmax(0,720px);gap:28px;align-items:start}
        .actions{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:18px}.back-list{display:flex;align-items:center;justify-content:center;color:var(--blue);text-decoration:none;font-weight:900;padding:14px;border:1px solid var(--blue);border-radius:7px;background:#fff}.back-list:hover{background:var(--sky)}.card{background:#fff;border:1px solid var(--line);border-radius:14px;padding:28px;box-shadow:0 12px 34px rgba(21,40,58,.08)}
        h2{margin:0 0 22px;font-size:1.45rem}
        .eyebrow{font-size:.75rem;letter-spacing:.14em;color:var(--blue);font-weight:900;margin-bottom:6px}.facility-summary{background:var(--sky);border-left:4px solid var(--blue);padding:14px 16px;border-radius:6px;margin-bottom:20px}.facility-summary small{display:block;color:var(--blue);font-weight:800;margin-bottom:4px}.facility-summary strong{font-size:1.05rem}
        .grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}.full{grid-column:1/-1}
        label{display:block;font-size:.82rem;font-weight:800;margin-bottom:6px}
        input,select,textarea{width:100%;border:1px solid var(--line);border-radius:7px;padding:12px 13px;font:inherit;background:#fff;color:var(--ink)}
        input:focus,select:focus,textarea:focus{outline:3px solid rgba(8,121,201,.16);border-color:var(--blue)}
        button{border:0;border-radius:7px;font:inherit;font-weight:900;cursor:pointer}
        .submit{width:100%;padding:15px;background:var(--blue);color:#fff;transition:.2s}
        .submit:hover{background:#0667ac}
        .alert{padding:13px 16px;border-radius:7px;margin-bottom:18px}
        .success{background:#eaf6fd;color:#075d96}
        .error{background:#fff0ed;color:#8b281e}.error ul{margin:6px 0 0;padding-left:20px}
        @media(max-width:800px){main{grid-template-columns:1fr}.hero{padding:22px 5vw}.grid{grid-template-columns:1fr}.full{grid-column:auto}.actions{grid-template-columns:1fr}}
    </style>
</head>
<body>
{{-- 共通ヘッダーを表示します。 --}}
@include('partials.header')
<section class="hero">
    <p>PLAY. CONNECT. REPEAT.</p>
    <h1>仲間と楽しむ時間を、<br>
<em>もっと手軽に。</em>
</h1>
    <p class="hero-note">空き状況を確認して、そのままオンライン予約。</p>
</section>
{{-- 画面の主要コンテンツを表示します。 --}}
<main>
    <a class="back-list" href="{{ route('facilities.index') }}">← スポーツ施設一覧へ戻る</a>
    <section class="card">
        <div class="eyebrow">NEW RESERVATION</div>
        <h2>施設を予約する</h2>
        @if ($errors->any())
            <div class="alert error">
<strong>入力内容をご確認ください</strong>
<ul>
{{-- Controllerから受け取ったデータを繰り返し表示します。 --}}
@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
</ul>
</div>
        @endif
        {{-- 入力内容をControllerへ送信するフォームです。 --}}
<form action="{{ route('reservations.store') }}" method="POST">
            @csrf
            <div class="facility-summary">
<small>{{ $facility['type'] }}</small>
<strong>{{ $facility['name'] }}</strong>
</div>
            <input type="hidden" name="sport" value="{{ $facility['type'] }}">
            <input type="hidden" name="facility_name" value="{{ $facility['name'] }}">
            <div class="grid">
                <div>
<label for="court">コート</label>
<select id="court" name="court" required>
{{-- Controllerから受け取ったデータを繰り返し表示します。 --}}
@foreach(['Aコート','Bコート','Cコート'] as $court)<option value="{{ $court }}" {{ old('court')===$court?'selected':'' }}>{{ $court }}</option>@endforeach
</select>
</div>
                <div>
<label for="reservation_date">利用日</label>
<input id="reservation_date" type="date" name="reservation_date" min="{{ now()->format('Y-m-d') }}" value="{{ old('reservation_date', $date) }}" required>
</div>
                <div>
<label for="start_time">開始時刻</label>
<input id="start_time" type="time" name="start_time" min="09:00" max="21:00" step="1800" value="{{ old('start_time','10:00') }}" required>
</div>
                <div>
<label for="end_time">終了時刻</label>
<input id="end_time" type="time" name="end_time" min="10:00" max="22:00" step="1800" value="{{ old('end_time','11:00') }}" required>
</div>
                <div class="full">
<label for="team_name">チーム名</label>
<input id="team_name" name="team_name" value="{{ old('team_name') }}" placeholder="例：FCグリーン" required>
</div>
                <div>
<label for="representative_name">お名前</label>
<input id="representative_name" name="representative_name" value="{{ old('representative_name') }}" required>
</div>
                <div>
<label for="players">利用人数</label>
<input id="players" type="number" name="players" min="1" value="{{ old('players',1) }}" required>
</div>
                <div>
<label for="email">メールアドレス</label>
<input id="email" type="email" name="email" value="{{ old('email') }}" required>
</div>
                <div>
<label for="phone">電話番号</label>
<input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required>
</div>
                <div class="full">
<label for="notes">連絡事項（任意）</label>
<textarea id="notes" name="notes" rows="3" maxlength="500">{{ old('notes') }}</textarea>
</div>
            </div>
            <div class="actions">
<button class="submit" type="submit">この内容で予約する →</button>
<a class="back-list" href="{{ route('facilities.index') }}">← スポーツ施設一覧へ戻る</a>
</div>
        </form>
    </section>
</main>
{{-- 共通フッターを表示します。 --}}
@include('partials.footer')
</body>
</html>
