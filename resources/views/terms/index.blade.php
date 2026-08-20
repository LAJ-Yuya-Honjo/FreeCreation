{{-- MVCのView: Controllerから受け取ったデータを使って「利用規約」画面を表示します。 --}}
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>利用規約｜SPORTS LINK</title>
{{-- Viewのスタイル定義: レイアウト・色・レスポンシブ表示を設定します。 --}}
<style>:root{--blue:#0879c9;--line:#dbe4e9;--muted:#6d7a84}*{box-sizing:border-box}body{margin:0;background:#f6f8f9;color:#25313b;font-family:"Yu Gothic",Meiryo,sans-serif}.hero{background:linear-gradient(120deg,#143f60,#0879c9);color:#fff;padding:50px 5vw}.hero>div,.container{width:min(850px,90%);margin:auto}.hero h1{margin:0 0 8px;font-size:2.3rem}.hero p{margin:0;color:#d8efff}.container{padding:35px 0 70px}.panel{background:#fff;border:1px solid var(--line);border-radius:10px;padding:30px}.panel h2{font-size:1.1rem;color:var(--blue);margin:28px 0 9px}.panel h2:first-child{margin-top:0}.panel p,.panel li{line-height:1.9;color:#4f606b}.updated{text-align:right;color:var(--muted);font-size:.8rem;margin-top:30px}</style>
</head>
<body>
{{-- 共通ヘッダーを表示します。 --}}
@include('partials.header')<section class="hero">
<div>
<h1>利用規約</h1>
<p>SPORTS LINKをご利用いただく際の条件をご案内します。</p>
</div>
</section>
{{-- 画面の主要コンテンツを表示します。 --}}
<main class="container">
<article class="panel">
<h2>第1条（適用）</h2>
<p>本規約は、SPORTS LINKが提供するスポーツ施設予約サービスの利用条件を定めるものです。</p>
<h2>第2条（予約）</h2>
<p>利用者は、正確な情報を入力して施設を予約するものとします。同一施設・同一コート・同一時間帯の重複予約はできません。</p>
<h2>第3条（キャンセル）</h2>
<p>予約のキャンセルは予約状況ページから行ってください。施設ごとにキャンセル料金が発生する場合があります。</p>
<h2>第4条（禁止事項）</h2>
<ul>
<li>虚偽情報による予約</li>
<li>施設やほかの利用者に迷惑を及ぼす行為</li>
<li>本サービスの運営を妨害する行為</li>
<li>法令または公序良俗に反する行為</li>
</ul>
<h2>第5条（免責）</h2>
<p>天候、設備故障、その他やむを得ない事情により施設を利用できない場合があります。</p>
<h2>第6条（規約の変更）</h2>
<p>必要に応じて本規約を変更することがあります。変更内容は本画面でお知らせします。</p>
<p class="updated">制定日：2026年8月20日</p>
</article>
</main>
{{-- 共通フッターを表示します。 --}}
@include('partials.footer')</body>
</html>
