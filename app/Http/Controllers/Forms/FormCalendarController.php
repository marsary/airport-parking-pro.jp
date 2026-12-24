<?php

namespace App\Http\Controllers\Forms;

use App\Enums\LimitOverStatus;
use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Services\FormCalendar\FullLimitDateService;
use App\Services\ParkingLimitTimeChecker;
use Carbon\Carbon;
use Illuminate\Http\Request;

class FormCalendarController extends Controller
{
    public function limitData(Request $request)
    {
        $params = $request->query();

        $startDate = Carbon::parse($params['start']);
        // $endDate = Carbon::parse($params['end'])->subDays(1);
        $endDate = $startDate->copy()->addMonths(1)->subDay();


        $minDate = $this->getMinDate();
        $maxDate = $minDate->copy()->addMonths(config('const.commons.reserve_cal_month_periods'))->subDay();

        $checker = new FullLimitDateService($startDate, $endDate);
        // 代理店用予約フォームで満車適用なしの代理店は、満車を表示しない（すべて空き）
        $ignoreFullLimit = Agency::ignoresFullLimitByCode($request->query('agency_code'));
        $eventData = [];
        foreach ($checker->getCalendar() as $date => $limitData) {
            $currentDate = Carbon::parse($date);
            if ($ignoreFullLimit) {
                $vacant = LimitOverStatus::VACANT->label();
                $limitData = [
                    'load_date' => $vacant,
                    'unload_date' => $vacant,
                    'cross_time' => $vacant,
                    'canCheckIn' => true,
                    'canCheckOut' => true,
                    'canCrossTime' => true,
                ];
            }

            // 23時までは、翌日の予約を可能とします。
            // ※当日予約はできません。
            // 選択できる日付は5か月先までになります。
            if($currentDate < $minDate || $currentDate > $maxDate) {
                $withinRange = false;
            } else {
                $withinRange = true;
            }
            if($currentDate < $minDate) {
                $beforeMinDate = true;
            } else {
                $beforeMinDate = false;
            }

            $eventData[] = [
                'id' => $date,
                'limitData' =>$limitData,
                'within_range' => $withinRange,
                'before_min_date' => $beforeMinDate,
                'start' => $date,
                'end' => $date,
                'allDay' => true,
            ];
        }

        // dd($eventData);
        return response()->json($eventData);
    }

    public function loadHours(Request $request)
    {
        $loadDate = $request->input('load_date');

        $loadDate = Carbon::parse($loadDate);

        $checker = new ParkingLimitTimeChecker($loadDate);
        // 代理店用予約フォームで満車適用なしの代理店は、時間帯もすべて空きとして表示
        $ignoreFullLimit = Agency::ignoresFullLimitByCode($request->input('agency_code'));
        $label = fn (LimitOverStatus $status) => ($ignoreFullLimit ? LimitOverStatus::VACANT : $status)->label();
        $hourlyData = [];
        foreach ($checker->checkLoadHours() as $hour => $hourResult) {
            $hourlyData[$hour] = [
                'status' => $label($hourResult['hourVacant']),
                '00' => $label($hourResult['qurterResults']['00']),
                '15' => $label($hourResult['qurterResults']['15']),
                '30' => $label($hourResult['qurterResults']['30']),
                '45' => $label($hourResult['qurterResults']['45']),
            ];
        }

        // dd($eventData);
        return response()->json([
            'success' => true,
            'data' => ['hourlyData' => $hourlyData],
         ]);
    }

    // public function unloadDates(Request $request)
    // {
    //     $params = $request->query();

    //     $startDate = Carbon::parse($params['start']);
    //     $endDate = Carbon::parse($params['end']);

    //     $minDate = $this->getMinDate();

    //     $checker = new ParkingLimitDateChecker($startDate, $endDate);
    //     $eventData = [];
    //     foreach ($checker->checkUnloadDate() as $date => $limitOverStatus) {
    //         // 23時までは、翌日の予約を可能とします。
    //         // ※当日予約はできません。
    //         if(Carbon::parse($date) < $minDate) {
    //             $eventTitle = '-';
    //         } else {
    //             $eventTitle = $limitOverStatus->label();
    //         }
    //         $eventData[] = [
    //             'id' => $date,
    //             'title' =>$eventTitle,
    //             'start' => $date,
    //             'end' => $date,
    //             'allDay' => true,
    //         ];
    //     }

    //     return response()->json($eventData);
    // }


    public function getMinDate(): Carbon
    {
        $todayLimitTime = Carbon::today()->setTime(23, 0, 0);
        $minDate = Carbon::now()->lt($todayLimitTime) ? Carbon::tomorrow() : Carbon::tomorrow()->addDay();

        // 指定日以降のみ予約可能とする制限を追加
        $limitDate = Carbon::parse(config('const.commons.reservable_start_date'));
        if ($minDate->lt($limitDate)) {
            $minDate = $limitDate;
        }

        return $minDate;
    }
}
