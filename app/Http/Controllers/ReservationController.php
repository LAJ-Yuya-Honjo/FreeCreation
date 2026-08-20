<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * MVCのController: 予約の登録・検索・修正・取消を仲介し、ModelとViewをつなぐController。
 */
class ReservationController extends Controller
{
    /**
     * 選択された施設の新規予約フォームを表示します。
     */
    public function index(Request $request)
    {
        $facilities = collect(config('sports_facilities'));
        $facility = $facilities->firstWhere('name', $request->input('facility')) ?: $facilities->first();
        $date = $request->input('date', now()->format('Y-m-d'));

        return view('reservations.index', compact('date', 'facility'));
    }

    /**
     * 検索条件に一致する予約を取得し、競技別に表示します。
     */
    public function status(Request $request)
    {
        $date = $request->input('date', now()->format('Y-m-d'));
        $sport = $request->input('sport');
        $facilityName = $request->input('facility');
        $area = $request->input('area');
        $allFacilities = collect(config('sports_facilities'));
        $sports = $allFacilities->pluck('type')->unique()->values();

        $facilityOptions = $allFacilities
            ->when($sport, function ($items) use ($sport) {
                return $items->where('type', $sport);
            })
            ->when($area, function ($items) use ($area) {
                return $items->where('area', $area);
            })
            ->values();

        $areaFacilityNames = $area
            ? $allFacilities->where('area', $area)->pluck('name')->all()
            : [];

        $reservations = Reservation::whereDate('reservation_date', $date)
            ->when($sport, function ($query) use ($sport) {
                $query->where('sport', $sport);
            })
            ->when($facilityName, function ($query) use ($facilityName) {
                $query->where('facility_name', $facilityName);
            })
            ->when($area, function ($query) use ($areaFacilityNames) {
                $query->whereIn('facility_name', $areaFacilityNames);
            })
            ->orderBy('start_time')
            ->get();

        $groupedReservations = $reservations->groupBy(function ($reservation) {
            return $reservation->sport ?: '競技未設定';
        });

        return view('reservations.status', compact(
            'reservations', 'groupedReservations', 'date', 'sport', 'facilityName', 'area',
            'facilityOptions', 'sports'
        ));
    }

    /**
     * 入力内容と重複予約を検証し、新しい予約を保存します。
     */
    public function store(Request $request)
    {
        $facilities = collect(config('sports_facilities'));
        $data = $request->validate([
            'sport' => ['required', Rule::in($facilities->pluck('type')->unique()->all())],
            'facility_name' => ['required', Rule::in($facilities->pluck('name')->all())],
            'court' => 'required|in:Aコート,Bコート,Cコート',
            'reservation_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i|after_or_equal:09:00',
            'end_time' => 'required|date_format:H:i|after:start_time|before_or_equal:22:00',
            'team_name' => 'required|string|max:100',
            'representative_name' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:30',
            'players' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:500',
        ]);

        $facility = $facilities->firstWhere('name', $data['facility_name']);
        if (!$facility || $facility['type'] !== $data['sport']) {
            throw ValidationException::withMessages([
                'facility_name' => '競技と施設の組み合わせが正しくありません。',
            ]);
        }

        $overlap = Reservation::where('facility_name', $data['facility_name'])
            ->where('court', $data['court'])
            ->whereDate('reservation_date', $data['reservation_date'])
            ->where('start_time', '<', $data['end_time'])
            ->where('end_time', '>', $data['start_time'])
            ->exists();

        if ($overlap) {
            throw ValidationException::withMessages([
                'start_time' => '選択した施設・コート・時間帯には、すでに予約があります。',
            ]);
        }

        Reservation::create($data);

        return redirect()->route('reservations.status', [
            'date' => $data['reservation_date'],
            'sport' => $data['sport'],
            'facility' => $data['facility_name'],
        ])->with('success', '予約を受け付けました。');
    }

    /**
     * 既存予約の修正フォームを表示します。
     */
    public function edit(Reservation $reservation)
    {
        $facilities = collect(config('sports_facilities'));
        $facility = $facilities->firstWhere('name', $reservation->facility_name) ?: $facilities->first();

        return view('reservations.edit', compact('reservation', 'facility'));
    }

    /**
     * 修正内容と重複予約を検証し、予約を更新します。
     */
    public function update(Request $request, Reservation $reservation)
    {
        $facilities = collect(config('sports_facilities'));
        $data = $request->validate([
            'sport' => ['required', Rule::in($facilities->pluck('type')->unique()->all())],
            'facility_name' => ['required', Rule::in($facilities->pluck('name')->all())],
            'court' => 'required|in:Aコート,Bコート,Cコート',
            'reservation_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i|after_or_equal:09:00',
            'end_time' => 'required|date_format:H:i|after:start_time|before_or_equal:22:00',
            'team_name' => 'required|string|max:100',
            'representative_name' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:30',
            'players' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:500',
        ]);

        $facility = $facilities->firstWhere('name', $data['facility_name']);
        if (!$facility || $facility['type'] !== $data['sport']) {
            throw ValidationException::withMessages([
                'facility_name' => '競技と施設の組み合わせが正しくありません。',
            ]);
        }

        $overlap = Reservation::whereKeyNot($reservation->id)
            ->where('facility_name', $data['facility_name'])
            ->where('court', $data['court'])
            ->whereDate('reservation_date', $data['reservation_date'])
            ->where('start_time', '<', $data['end_time'])
            ->where('end_time', '>', $data['start_time'])
            ->exists();

        if ($overlap) {
            throw ValidationException::withMessages([
                'start_time' => '選択した施設・コートの時間帯には、すでに予約があります。',
            ]);
        }

        $reservation->update($data);

        return redirect()->route('reservations.status', [
            'date' => $data['reservation_date'],
            'sport' => $data['sport'],
            'facility' => $data['facility_name'],
        ])->with('success', '予約内容を修正しました。');
    }
    /**
     * 指定された予約を削除して予約状況へ戻します。
     */
    public function destroy(Reservation $reservation)
    {
        $date = $reservation->reservation_date->format('Y-m-d');
        $sport = $reservation->sport;
        $facilityName = $reservation->facility_name;
        $reservation->delete();

        return redirect()->route('reservations.status', [
            'date' => $date, 'sport' => $sport, 'facility' => $facilityName,
        ])->with('success', '予約をキャンセルしました。');
    }
}
