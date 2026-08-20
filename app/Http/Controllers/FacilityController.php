<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * MVCのController: 施設検索・施設詳細の要求を処理し、表示データをViewへ渡すController。
 */
class FacilityController extends Controller
{
    /**
     * 施設名に一致する施設を取得し、詳細Viewを表示します。
     */
    public function show($facility)
    {
        $facilityData = collect(config('sports_facilities'))->firstWhere('name', $facility);
        abort_unless($facilityData, 404);

        return view('facilities.show', ['facility' => $facilityData]);
    }
    /**
     * 競技・施設名・場所で施設を絞り込み、一覧Viewを表示します。
     */
    public function index(Request $request)
    {
        $allFacilities = collect(config('sports_facilities'));
        $facilities = $allFacilities;
        $sport = $request->input('sport');
        $facilityName = $request->input('facility');
        $area = $request->input('area');
        $date = $request->input('date', now()->format('Y-m-d'));

        if ($sport) {
            $facilities = $facilities->where('type', $sport);
        }
        if ($facilityName) {
            $facilities = $facilities->where('name', $facilityName);
        }
        if ($area) {
            $facilities = $facilities->where('area', $area);
        }

        $sports = $allFacilities->pluck('type')->unique()->values();
        $facilityOptions = $allFacilities
            ->when($sport, function ($items) use ($sport) {
                return $items->where('type', $sport);
            })
            ->when($area, function ($items) use ($area) {
                return $items->where('area', $area);
            })
            ->values();

        return view('facilities.index', compact(
            'facilities', 'facilityOptions', 'sports', 'area', 'sport', 'facilityName', 'date'
        ));
    }
}
