<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Curriculum extends Model
{
    use HasFactory;
    //操作対象のテーブル
    protected $table = 'curriculums';
    //一括代入を許可するカラム
    protected $fillable = [
        'title',
        'thumbnail',
        'description',
        'video_uri',
        'alway_delivery_flg',
        'grade_id',
    ];

    //データ型の変換
    protected $casts = [
        'alway_delivery_flg' => 'boolean',
    ];

    //配信時間テーブルとのリレーション
    public function deliveryTimes()
    {
        return $this->hasMany(
            DeliveryTime::class,
            'curriculums_id'
        );
    }
}
