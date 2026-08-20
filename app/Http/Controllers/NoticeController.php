<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * MVCのController: お知らせ一覧・詳細の要求を処理し、表示データをViewへ渡すController。
 */
class NoticeController extends Controller
{
    /**
     * お知らせの表示用データを生成します。
     */
    private function notices()
    {
        return collect([
            ['slug'=>'service-open','date'=>'2026.08.20','category'=>'サービス','title'=>'SPORTS LINKをオープンしました','summary'=>'全国のスポーツ施設とイベントを検索・予約できるサービスを公開しました。','body'=>"いつもSPORTS LINKをご利用いただき、ありがとうございます。\n\n全国のスポーツ施設やイベントを探し、そのままオンラインで予約できるSPORTS LINKをオープンしました。野球、バスケ、サッカー、テニス、バレーボール、卓球に対応しています。"],
            ['slug'=>'new-member-campaign','date'=>'2026.08.18','category'=>'キャンペーン','title'=>'新規会員登録キャンペーンのお知らせ','summary'=>'期間中に対象施設を予約すると、次回利用できるクーポンをプレゼントします。','body'=>"SPORTS LINKのオープンを記念し、新規利用キャンペーンを開催します。\n\n対象期間：2026年8月18日〜2026年9月30日"],
            ['slug'=>'maintenance-20260826','date'=>'2026.08.12','category'=>'メンテナンス','title'=>'システムメンテナンス実施について','summary'=>'8月26日午前2時から4時までメンテナンスを実施します。','body'=>"サービス品質向上のため、システムメンテナンスを実施します。\n\n実施日時：2026年8月26日 午前2:00〜午前4:00"],
            ['slug'=>'new-facilities-202608','date'=>'2026.08.05','category'=>'施設情報','title'=>'新たに12施設の予約受付を開始しました','summary'=>'東京都、神奈川県、大阪府のスポーツ施設が新しく加わりました。','body'=>"野球場、テニスコート、バスケコート、サッカー場、バレーボール施設のオンライン予約を開始しました。"],
            ['slug'=>'community-search-release','date'=>'2026.07.28','category'=>'サービス','title'=>'コミュニティ検索機能を追加しました','summary'=>'競技や活動エリアからスポーツ仲間を探せるようになりました。','body'=>"競技と活動エリアからスポーツコミュニティを探せる機能を追加しました。\n\n各コミュニティの活動頻度、人数、活動方針を確認できます。"],
            ['slug'=>'table-tennis-support','date'=>'2026.07.20','category'=>'サービス','title'=>'卓球施設の検索に対応しました','summary'=>'施設検索とコミュニティ検索に卓球を追加しました。','body'=>"新たに卓球施設と卓球コミュニティを検索できるようになりました。"],
            ['slug'=>'summer-sports-campaign','date'=>'2026.07.12','category'=>'キャンペーン','title'=>'夏のスポーツ応援キャンペーン','summary'=>'対象施設の平日利用料金が割引になります。','body'=>"夏のスポーツ応援キャンペーンを実施します。対象施設と適用条件は施設詳細をご確認ください。"],
            ['slug'=>'new-volleyball-facilities','date'=>'2026.07.05','category'=>'施設情報','title'=>'バレーボール施設を追加しました','summary'=>'関東エリアの体育館が新たに利用可能になりました。','body'=>"東京都、埼玉県、千葉県のバレーボール施設を追加しました。"],
            ['slug'=>'maintenance-20260701','date'=>'2026.06.24','category'=>'メンテナンス','title'=>'予約システム更新のお知らせ','summary'=>'予約画面の操作性改善を実施します。','body'=>"予約入力と予約状況をより分かりやすくするため、システム更新を実施します。"],
            ['slug'=>'area-search-update','date'=>'2026.06.15','category'=>'サービス','title'=>'47都道府県から検索できるようになりました','summary'=>'全国の都道府県を指定した施設・コミュニティ検索に対応しました。','body'=>"エリア検索の選択肢を全国47都道府県へ拡大しました。"],
            ['slug'=>'tennis-weekday-campaign','date'=>'2026.06.08','category'=>'キャンペーン','title'=>'平日テニスコート利用キャンペーン','summary'=>'対象テニスコートをお得に利用できます。','body'=>"平日の対象時間帯にテニスコートを予約すると、キャンペーン料金が適用されます。"],
            ['slug'=>'baseball-fields-added','date'=>'2026.06.01','category'=>'施設情報','title'=>'野球場の掲載エリアを拡大しました','summary'=>'関西エリアの野球場情報を追加しました。','body'=>"大阪府と兵庫県を中心に、新しい野球場情報を掲載しました。"],
            ['slug'=>'privacy-policy-update','date'=>'2026.05.25','category'=>'サービス','title'=>'プライバシーポリシー改定のお知らせ','summary'=>'サービス内容の拡充に伴い、プライバシーポリシーを改定しました。','body'=>"サービス内容の拡充に伴い、プライバシーポリシーの一部を改定しました。"],
        ]);
    }

    /**
     * カテゴリでお知らせを絞り込み、ページ単位で一覧表示します。
     */
    public function index(Request $request)
    {
        $allNotices = $this->notices();
        $category = $request->input('category');

        if ($category) {
            $allNotices = $allNotices->where('category', $category)->values();
        }

        $page = max(1, (int) $request->input('page', 1));
        $perPage = 10;
        $notices = new LengthAwarePaginator(
            $allNotices->forPage($page, $perPage)->values(),
            $allNotices->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('notices.index', compact('notices', 'category'));
    }

    /**
     * URLの識別子に一致するお知らせ詳細を表示します。
     */
    public function show($slug)
    {
        $notice = $this->notices()->firstWhere('slug', $slug);
        abort_unless($notice, 404);

        return view('notices.show', compact('notice'));
    }
}
