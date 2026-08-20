{{-- MVCのView: Controllerから受け取ったデータを使って「よくある質問」画面を表示します。 --}}
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>よくある質問｜SPORTS LINK</title>
{{-- Viewのスタイル定義: レイアウト・色・レスポンシブ表示を設定します。 --}}
<style>:root{--blue:#0879c9;--navy:#15283a;--line:#dbe4e9;--muted:#6d7a84}*{box-sizing:border-box}body{margin:0;background:#f6f8f9;color:#25313b;font-family:"Yu Gothic",Meiryo,sans-serif}.hero{background:linear-gradient(120deg,#143f60,#0879c9);color:#fff;padding:50px 5vw}.hero>div,.container{width:min(900px,90%);margin:auto}.hero h1{margin:0 0 8px;font-size:2.3rem}.hero p{margin:0;color:#d8efff}.container{padding:35px 0 70px}.faq{background:#fff;border:1px solid var(--line);border-radius:9px;margin-bottom:12px;padding:20px 22px}.faq h2{font-size:1rem;margin:0 0 9px;color:var(--blue)}.faq p{margin:0;line-height:1.8;color:#53636e}.contact{display:block;width:max-content;margin:28px auto 0;background:var(--blue);color:#fff;text-decoration:none;padding:12px 22px;border-radius:6px;font-weight:900}</style>
</head>
<body>
{{-- 共通ヘッダーを表示します。 --}}
@include('partials.header')<section class="hero">
<div>
<h1>よくある質問</h1>
<p>施設予約について、よくいただく質問をご案内します。</p>
</div>
</section>
{{-- 画面の主要コンテンツを表示します。 --}}
<main class="container">
{{-- Controllerから受け取ったデータを繰り返し表示します。 --}}
@foreach([['予約方法を教えてください。','施設一覧から競技と施設を選び、「施設を予約する」から必要事項を入力してください。'],['予約内容はどこで確認できますか？','予約状況ページで競技・施設名・場所・日程を指定して確認できます。'],['予約をキャンセルできますか？','予約状況ページの「予約を取り消す」からキャンセルできます。'],['何名まで予約できますか？','1名以上であれば人数の上限なく入力できます。'],['同じ時間に予約できますか？','同じ施設・同じコート・重複する時間帯には予約できません。別のコートであれば予約できます。'],['利用料金はいつ支払いますか？','現在は施設でのお支払いを想定しています。詳しくは利用施設へご確認ください。']] as $item)<section class="faq">
<h2>Q. {{ $item[0] }}</h2>
<p>A. {{ $item[1] }}</p>
</section>@endforeach
<a class="contact" href="{{ route('contact') }}">解決しない場合はお問い合わせ</a>
</main>
{{-- 共通フッターを表示します。 --}}
@include('partials.footer')</body>
</html>
