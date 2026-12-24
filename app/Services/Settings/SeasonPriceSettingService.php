<?php
namespace App\Services\Settings;

use App\Enums\TaxType;
use App\Models\AgencySeasonPriceSetting;
use App\Models\SeasonPriceSetting;
use Carbon\Carbon;

class SeasonPriceSettingService
{
    /**
     * 入庫日のシーズン料金を取得
     * @param bool $isAgency 代理店の予約なら、代理店シーズン料金（全代理店共通）を使う
     */
    public static function getSeasonPrice(Carbon|string $loadDate, Carbon|string $unloadDate, bool $isAgency = false)
    {
        $taxType = TaxType::TEN_PERCENT;
        if(! $loadDate instanceof Carbon) {
            $loadDate = Carbon::parse($loadDate);
        }
        if(! $unloadDate instanceof Carbon) {
            $unloadDate = Carbon::parse($unloadDate);
        }

        $model = $isAgency ? AgencySeasonPriceSetting::class : SeasonPriceSetting::class;
        $seasonPriceSum = $model::where('office_id', config('const.commons.form_office_id'))
            ->whereDate('target_date', $loadDate->toDateString())
            ->first()?->season_price;

        if($seasonPriceSum === null) {
            return [
                'season_price' => null,
                'season_price_tax' => null,
            ];
        }

        $seasonPriceTax = roundTax((float) $taxType->rate() * $seasonPriceSum);

        return [
            'season_price' => $seasonPriceSum,
            'season_price_tax' => $seasonPriceTax,
        ];
    }
}
