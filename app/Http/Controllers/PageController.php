<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * MVCのController: FAQ・お問い合わせ・利用規約の表示とお問い合わせ入力を処理するController。
 */
class PageController extends Controller
{
    /**
     * よくある質問Viewを表示します。
     */
    public function faq()
    {
        return view('faq.index');
    }

    /**
     * お問い合わせフォームに施設データを渡して表示します。
     */
    public function contact()
    {
        $facilities = collect(config('sports_facilities'));

        return view('contact.index', compact('facilities'));
    }

    /**
     * お問い合わせ内容を検証し、受付完了画面へ戻します。
     */
    public function sendContact(Request $request)
    {
        $facilities = collect(config('sports_facilities'));
        $data = $request->validate([
            'sport' => ['nullable', Rule::in(array_keys(config('sports')))],
            'facility' => ['nullable', Rule::in($facilities->pluck('name')->all())],
            'area' => ['nullable', Rule::in(config('prefectures'))],
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:30',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|max:2000',
        ]);

        $facility = !empty($data['facility']) ? $facilities->firstWhere('name', $data['facility']) : null;
        if ($facility && ((!empty($data['sport']) && $facility['type'] !== $data['sport']) || (!empty($data['area']) && $facility['area'] !== $data['area']))) {
            return back()->withErrors(['facility' => 'スポーツ・施設・場所の組み合わせを確認してください。'])->withInput();
        }

        return redirect()->route('contact')->with('success', 'お問い合わせを受け付けました。');
    }

    /**
     * 利用規約Viewを表示します。
     */
    public function terms()
    {
        return view('terms.index');
    }
}
