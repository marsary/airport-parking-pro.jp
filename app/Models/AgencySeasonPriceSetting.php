<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * 代理店シーズン料金（全代理店共通）
 */
class AgencySeasonPriceSetting extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'office_id',
        'target_date',
        'season_price',
    ];

    protected function casts(): array
    {
        return [
            'target_date' => 'date',
        ];
    }

    public function office()
    {
        return $this->belongsTo(Office::class);
    }
}
