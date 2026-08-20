{{-- MVCのView: Controllerから受け取ったデータを使って「全画面共通ヘッダー」画面を表示します。 --}}
{{-- Viewのスタイル定義: レイアウト・色・レスポンシブ表示を設定します。 --}}
<style>
button{cursor:pointer}
.sl-header{min-height:72px;background:#fff;display:flex;align-items:center;justify-content:space-between;padding:10px 5vw;border-bottom:1px solid #dbe4e9;position:relative;z-index:20;font-family:"Yu Gothic",Meiryo,sans-serif}
.sl-logo{text-decoration:none;font-size:25px;font-weight:900;color:#15283a;letter-spacing:-1px;white-space:nowrap}.sl-logo b{color:#0879c9}
.sl-nav{display:flex;gap:12px 20px;align-items:center;justify-content:flex-end;flex-wrap:wrap}.sl-nav a{text-decoration:none;color:#25313b;font-size:13px;font-weight:700;white-space:nowrap}.sl-nav a:hover,.sl-nav a.sl-active{color:#0879c9}
@media(max-width:900px){.sl-header{align-items:flex-start}.sl-nav{max-width:72%}}
@media(max-width:720px){.sl-header{min-height:64px;padding:13px 5vw}.sl-logo{font-size:21px}.sl-nav{gap:8px 14px;max-width:68%}.sl-nav a{font-size:12px}}
</style>
<div class="sl-header">
    <a class="sl-logo" href="{{ route('facilities.index') }}">SPORTS<b>LINK</b>
</a>
    <nav class="sl-nav" aria-label="メインナビゲーション">
        <a class="{{ request()->routeIs('facilities.*') || request()->routeIs('reservations.index') ? 'sl-active' : '' }}" href="{{ route('facilities.index') }}">スポーツ施設予約</a>
        <a class="{{ request()->routeIs('reservations.status') ? 'sl-active' : '' }}" href="{{ route('reservations.status') }}">予約状況</a>
        <a class="{{ request()->routeIs('communities.*') ? 'sl-active' : '' }}" href="{{ route('communities.index') }}">コミュニティ</a>
        <a class="{{ request()->routeIs('notices.*') ? 'sl-active' : '' }}" href="{{ route('notices.index') }}">お知らせ</a>
        <a class="{{ request()->routeIs('faq') ? 'sl-active' : '' }}" href="{{ route('faq') }}">よくある質問</a>
        <a class="{{ request()->routeIs('contact*') ? 'sl-active' : '' }}" href="{{ route('contact') }}">お問い合わせ</a>
        <a class="{{ request()->routeIs('terms') ? 'sl-active' : '' }}" href="{{ route('terms') }}">利用規約</a>
    </nav>
</div>
