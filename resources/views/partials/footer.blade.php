{{-- MVCのView: Controllerから受け取ったデータを使って「全画面共通フッター」画面を表示します。 --}}
{{-- Viewのスタイル定義: レイアウト・色・レスポンシブ表示を設定します。 --}}
<style>
.sl-footer{background:#15283a;color:#c4d1da;padding:38px 5vw;font-family:"Yu Gothic",Meiryo,sans-serif}
.sl-footer-inner{width:min(1120px,100%);margin:auto;display:flex;justify-content:space-between;align-items:center;gap:25px}
.sl-footer-logo{font-size:21px;font-weight:900;color:#fff}.sl-footer-logo b{color:#49b7ff}.sl-footer-copy{font-size:12px;margin-top:5px}
.sl-footer-links{display:flex;gap:12px 20px;justify-content:flex-end;flex-wrap:wrap}.sl-footer-links a{color:#c4d1da;text-decoration:none;font-size:12px}.sl-footer-links a:hover{color:#fff}
@media(max-width:700px){.sl-footer-inner{display:block}.sl-footer-links{margin-top:22px;justify-content:flex-start;gap:12px 18px}}
</style>
<div class="sl-footer">
    <div class="sl-footer-inner">
        <div>
<div class="sl-footer-logo">SPORTS<b>LINK</b>
</div>
<div class="sl-footer-copy">© {{ date('Y') }} SPORTS LINK　スポーツで、人と街をつなぐ。</div>
</div>
        <div class="sl-footer-links">
            <a href="{{ route('facilities.index') }}">スポーツ施設予約</a>
            <a href="{{ route('reservations.status') }}">予約状況</a>
            <a href="{{ route('communities.index') }}">コミュニティ</a>
            <a href="{{ route('notices.index') }}">お知らせ</a>
            <a href="{{ route('faq') }}">よくある質問</a>
            <a href="{{ route('contact') }}">お問い合わせ</a>
            <a href="{{ route('terms') }}">利用規約</a>
        </div>
    </div>
</div>
