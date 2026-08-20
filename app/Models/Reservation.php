<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * MVCのModel: 予約テーブルのデータ構造と、保存可能な項目・型変換を管理するModel。
 */
class Reservation extends Model
{
    use HasFactory;

    // 予約登録・修正時に一括代入を許可する項目です。
    protected $fillable = [
        'sport', 'facility_name', 'court', 'reservation_date', 'start_time', 'end_time',
        'team_name', 'representative_name', 'email', 'phone', 'players', 'notes',
    ];

    // DBから取得した値を日付型・整数型へ変換します。
    protected $casts = ['reservation_date' => 'date', 'players' => 'integer'];
}
