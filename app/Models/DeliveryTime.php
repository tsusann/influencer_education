<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryTime extends Model
{
    use HasFactory;

    //操作対象のテーブル
    protected $table = 'delivery_times';

    //一括代入を許可するカラム
    protected $fillable = [
        'curriculums_id',
        'delivery_from',
        'delivery_to',
    ];

    //データ型の変換
    protected $casts = [
        'delivery_from' => 'datetime',
        'delivery_to' => 'datetime',
    ];

    //カリキュラムテーブルとのリレーション
    public function curriculum()
    {
        return $this->belongsTo(
            Curriculum::class,
            'curriculums_id'
        );
    }
}
