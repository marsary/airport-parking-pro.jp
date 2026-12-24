<?php

namespace App\Http\Controllers;

use App\Services\PriceTable;
use App\Services\Settings\SeasonPriceSettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PricesController extends Controller
{
    public function table(Request $request)
    {
        $loadDate = $request->input('load_date');
        $unloadDate = $request->input('unload_date');
        $agencyCode = $request->input('agency_code');
        $couponIds = [];

        // 代理店コードが空のときは代理店なし（空のまま検索すると code が NULL の代理店に一致してしまうため）
        $agencyId = filled($agencyCode)
            ? DB::table('agencies')->where('code', $agencyCode)->whereNull('deleted_at')->first()?->id
            : null;
        $table = PriceTable::getPriceTable($loadDate, $unloadDate, $couponIds, $agencyId);
        // 代理店コード付きの場合は、代理店シーズン料金（全代理店共通）を使う
        $seasonPriceData = SeasonPriceSettingService::getSeasonPrice($loadDate, $unloadDate, !empty($agencyId));
        return response()->json([
            'success' => true,
            'data' => [
                'table' => $table,
                'season' => $seasonPriceData,
            ],
         ]);
    }
}
