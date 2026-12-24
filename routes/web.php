<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


// 管理用のルーティング
Route::prefix('manage')->name('manage.')->group(function () {
    Route::middleware(['auth'])->group(function () {
        Route::get('/', [\App\Http\Controllers\Manage\TopController::class, 'index'])->name('home');
        Route::get('/marketing', [\App\Http\Controllers\Manage\TopController::class, 'marketing'])->name('marketing');
        Route::get('/deals/search', [\App\Http\Controllers\Manage\DealsController::class, 'search'])->name('deals.search');
        Route::get('/deals/search_export', [\App\Http\Controllers\Manage\DealsController::class, 'searchExport'])->name('deals.search_export');

        Route::get('deals/{deal}/entry_date', [\App\Http\Controllers\Manage\DealsController::class, 'entryDate'])->name('deals.entry_date');
        Route::put('deals/{deal}/entry_date', [\App\Http\Controllers\Manage\DealsController::class, 'putEntryDate'])->name('deals.put_entry_date');

        Route::put('deals/{deal}/update_goods', [\App\Http\Controllers\Manage\DealsController::class, 'updateGoods'])->name('deals.update_goods');
        Route::put('deals/{deal}/update_memo', [\App\Http\Controllers\Manage\DealsController::class, 'updateMemo'])->name('deals.update_memo');
        Route::put('deals/{deal}/unload', [\App\Http\Controllers\Manage\DealsController::class, 'unload'])->name('deals.unload');
        Route::put('deals/{deal}/defer_payment', [\App\Http\Controllers\Manage\DealsController::class, 'deferPayment'])->name('deals.defer_payment');
        Route::resource('deals', \App\Http\Controllers\Manage\DealsController::class);
        Route::resource('registers', \App\Http\Controllers\Manage\RegistersController::class);
        Route::put('/registers/{deal}/recalc_deal_prices', [\App\Http\Controllers\Manage\RegistersController::class, 'recalcDealPrices'])->name('registers.recalc_deal_prices');

        Route::get('/receipts/{deal}', [\App\Http\Controllers\Manage\ReceiptController::class, 'show'])->name('receipts.show');
        Route::put('/receipts/{deal}/update_register', [\App\Http\Controllers\Manage\ReceiptController::class, 'updateRegister'])->name('receipts.update_register');

        Route::get('reserves/entry_date', [\App\Http\Controllers\Manage\ReservesController::class, 'entryDate'])->name('reserves.entry_date');
        Route::get('reserves/entry_info', [\App\Http\Controllers\Manage\ReservesController::class, 'entryInfo'])->name('reserves.entry_info');
        Route::post('reserves/entry_date', [\App\Http\Controllers\Manage\ReservesController::class, 'postEntryDate'])->name('reserves.post_entry_date');
        Route::post('reserves/entry_info', [\App\Http\Controllers\Manage\ReservesController::class, 'postEntryInfo'])->name('reserves.post_entry_info');
        Route::get('reserves/confirm', [\App\Http\Controllers\Manage\ReservesController::class, 'confirm'])->name('reserves.confirm');
        Route::resource('reserves', \App\Http\Controllers\Manage\ReservesController::class);

        Route::get('ledger', [\App\Http\Controllers\Manage\LedgerController::class, 'index'])->name('ledger');
        Route::get('ledger/inventories', [\App\Http\Controllers\Manage\LedgerController::class, 'inventories'])->name('ledger.inventories');
        Route::get('ledger/agency_sales_lists', [\App\Http\Controllers\Manage\LedgerController::class, 'agencySalesLists'])->name('ledger.agency_sales_lists');
        Route::get('ledger/agency_sales_lists/download', [\App\Http\Controllers\Manage\LedgerController::class, 'agencySalesListsDownload'])->name('ledger.agency_sales_lists.download');
        Route::get('ledger/agency_result', [\App\Http\Controllers\Manage\LedgerController::class, 'agencyResult'])->name('ledger.agency_result');
        Route::get('ledger/bunch_issues', [\App\Http\Controllers\Manage\LedgerController::class, 'bunch_issues'])->name('ledger.bunch_issues');
        Route::put('ledger/unload_all', [\App\Http\Controllers\Manage\LedgerController::class, 'unloadAll'])->name('ledger.unload_all');
        Route::get('ledger/reservation_result', [\App\Http\Controllers\Manage\LedgerController::class, 'reservationResult'])->name('ledger.reservation_result');
        Route::get('ledger/regi_check_lists', [\App\Http\Controllers\Manage\LedgerController::class, 'regiCheckLists'])->name('ledger.regi_check_lists');
        Route::get('ledger/regi_payment_summaries', [\App\Http\Controllers\Manage\LedgerController::class, 'regiPaymentSummaries'])->name('ledger.regi_payment_summaries');
        Route::get('ledger/regi_sales_account_books', [\App\Http\Controllers\Manage\LedgerController::class, 'regiSalesAccountBooks'])->name('ledger.regi_sales_account_books');
        Route::get('ledger/agency_records', [\App\Http\Controllers\Manage\LedgerController::class, 'agencyRecords'])->name('ledger.agency_records');
        Route::get('ledger/agency_records/download', [\App\Http\Controllers\Manage\LedgerController::class, 'agencyRecordsDownload'])->name('ledger.agency_records.download');

        Route::get('/ledger/reservation_result/calendar', [\App\Http\Controllers\Manage\Ledger\ReservationResultController::class, 'calendar'])->name('ledger.reservation_result.calendar');

        Route::get('marketing/graph/inventory', [\App\Http\Controllers\Manage\Marketing\GraphController::class, 'inventory'])->name('marketing.graph.inventory');
        Route::get('marketing/graph/inventory/chart_by_day', [\App\Http\Controllers\Manage\Marketing\GraphController::class, 'chartByDay'])->name('marketing.graph.inventory.chart_by_day');
        Route::get('marketing/graph/inventory/chart_by_hour', [\App\Http\Controllers\Manage\Marketing\GraphController::class, 'chartByHour'])->name('marketing.graph.inventory.chart_by_hour');
        // Route::get('marketing/graph/reservation', [\App\Http\Controllers\Manage\Marketing\GraphController::class, 'reservation'])->name('marketing.graph.reservation');
        Route::get('marketing/reservation_graph', [\App\Http\Controllers\Manage\Marketing\ReservationGraphController::class, 'index'])->name('marketing.reservation_graph.index');
        Route::get('marketing/reservation_graph/chart_by_day', [\App\Http\Controllers\Manage\Marketing\ReservationGraphController::class, 'chartByDay'])->name('marketing.reservation_graph.chart_by_day');
        Route::get('marketing/reservation_graph/chart_by_hour', [\App\Http\Controllers\Manage\Marketing\ReservationGraphController::class, 'chartByHour'])->name('marketing.reservation_graph.chart_by_hour');

        Route::get('/master', [\App\Http\Controllers\Manage\MasterController::class, 'index'])->name('master');
        // Route::get('/master/agencies', [\App\Http\Controllers\Manage\Master\AgenciesController::class, 'index'])->name('agencies');
        Route::get('/master/arrival_flights', [\App\Http\Controllers\Manage\Master\ArrivalFlightsController::class, 'index'])->name('arrival_flights');
        // Route::get('/master/coupons', [\App\Http\Controllers\Manage\Master\CouponsController::class, 'index'])->name('coupons');
        Route::get('/master/departure_flights', [\App\Http\Controllers\Manage\Master\DepartureFlightsController::class, 'index'])->name('departure_flights');
        Route::prefix('master')->name('master.')->group(function () {
            Route::post('/arrival_flights/upload', [\App\Http\Controllers\Manage\Master\ArrivalFlightsController::class, 'upload'])->name('arrival_flights.upload');
            Route::post('/arrival_flights/upload/force', [\App\Http\Controllers\Manage\Master\ArrivalFlightsController::class, 'forceImport'])->name('arrival_flights.upload.force');
            Route::get('/arrival_flights/issues/download', [\App\Http\Controllers\Manage\Master\ArrivalFlightsController::class, 'downloadIssues'])->name('arrival_flights.issues.download');
            Route::get('/arrival_flights/issues/sql', [\App\Http\Controllers\Manage\Master\ArrivalFlightsController::class, 'downloadMasterSql'])->name('arrival_flights.issues.sql');
            Route::get('/arrival_flights/legacy', [\App\Http\Controllers\Manage\Master\LegacyCompareController::class, 'index'])->name('arrival_flights.legacy');
            Route::post('/arrival_flights/legacy', [\App\Http\Controllers\Manage\Master\LegacyCompareController::class, 'compare'])->name('arrival_flights.legacy.compare');
            Route::get('/arrival_flights/legacy/sql', [\App\Http\Controllers\Manage\Master\LegacyCompareController::class, 'downloadSql'])->name('arrival_flights.legacy.sql');
            Route::post('/agencies/upload', [\App\Http\Controllers\Manage\Master\AgenciesController::class, 'upload'])->name('agencies.upload');
            Route::get('/agencies/{agency}/download', [\App\Http\Controllers\Manage\Master\AgenciesController::class, 'download'])->name('agencies.download');
            Route::resource('/agencies', \App\Http\Controllers\Manage\Master\AgenciesController::class);
            Route::resource('/good_categories', \App\Http\Controllers\Manage\Master\GoodCategoriesController::class);
            Route::resource('/goods', \App\Http\Controllers\Manage\Master\GoodsController::class);
            Route::resource('/coupons', \App\Http\Controllers\Manage\Master\CouponsController::class);
            Route::resource('/agency_prices', \App\Http\Controllers\Manage\Master\AgencyPricesController::class);
            Route::post('/prices/carsize_rate', [\App\Http\Controllers\Manage\Master\PricesController::class, 'storeCarSizeRate'])->name('prices.carsize_rate');
            Route::resource('/prices', \App\Http\Controllers\Manage\Master\PricesController::class);
            Route::resource('/dynamic_pricings', \App\Http\Controllers\Manage\Master\DynamicPricingsController::class);
            Route::get('/load_unload_full_limit_settings/calendar', [\App\Http\Controllers\Manage\Master\LoadUnloadFullLimitSettingsController::class, 'calendar'])->name('load_unload_full_limit_settings.calendar');
            Route::post('/load_unload_full_limit_settings/store_all', [\App\Http\Controllers\Manage\Master\LoadUnloadFullLimitSettingsController::class, 'storeAll'])->name('load_unload_full_limit_settings.store_all');
            Route::put('/load_unload_full_limit_settings/update_by_date', [\App\Http\Controllers\Manage\Master\LoadUnloadFullLimitSettingsController::class, 'updateByDate'])->name('load_unload_full_limit_settings.update_by_date');
            Route::delete('/load_unload_full_limit_settings/delete_by_date', [\App\Http\Controllers\Manage\Master\LoadUnloadFullLimitSettingsController::class, 'destroyByDate'])->name('load_unload_full_limit_settings.delete_by_date');
            Route::resource('/load_unload_full_limit_settings', \App\Http\Controllers\Manage\Master\LoadUnloadFullLimitSettingsController::class);
            Route::get('/season_price_settings/calendar', [\App\Http\Controllers\Manage\Master\SeasonPriceSettingsController::class, 'calendar'])->name('season_price_settings.calendar');
            Route::post('/season_price_settings/store_all', [\App\Http\Controllers\Manage\Master\SeasonPriceSettingsController::class, 'storeAll'])->name('season_price_settings.store_all');
            Route::put('/season_price_settings/update_by_date', [\App\Http\Controllers\Manage\Master\SeasonPriceSettingsController::class, 'updateByDate'])->name('season_price_settings.update_by_date');
            Route::delete('/season_price_settings/delete_by_date', [\App\Http\Controllers\Manage\Master\SeasonPriceSettingsController::class, 'destroyByDate'])->name('season_price_settings.delete_by_date');
            Route::resource('/season_price_settings', \App\Http\Controllers\Manage\Master\SeasonPriceSettingsController::class);
            // 代理店シーズン料金（全代理店共通）
            Route::get('/agency_season_price_settings/calendar', [\App\Http\Controllers\Manage\Master\AgencySeasonPriceSettingsController::class, 'calendar'])->name('agency_season_price_settings.calendar');
            Route::post('/agency_season_price_settings/store_all', [\App\Http\Controllers\Manage\Master\AgencySeasonPriceSettingsController::class, 'storeAll'])->name('agency_season_price_settings.store_all');
            Route::put('/agency_season_price_settings/update_by_date', [\App\Http\Controllers\Manage\Master\AgencySeasonPriceSettingsController::class, 'updateByDate'])->name('agency_season_price_settings.update_by_date');
            Route::delete('/agency_season_price_settings/delete_by_date', [\App\Http\Controllers\Manage\Master\AgencySeasonPriceSettingsController::class, 'destroyByDate'])->name('agency_season_price_settings.delete_by_date');
            Route::get('/agency_season_price_settings', [\App\Http\Controllers\Manage\Master\AgencySeasonPriceSettingsController::class, 'index'])->name('agency_season_price_settings.index');
            Route::get('/full_limit_settings/calendar', [\App\Http\Controllers\Manage\Master\FullLimitSettingsController::class, 'calendar'])->name('full_limit_settings.calendar');
            Route::post('/full_limit_settings/store_all', [\App\Http\Controllers\Manage\Master\FullLimitSettingsController::class, 'storeAll'])->name('full_limit_settings.store_all');
            Route::put('/full_limit_settings/update_by_date', [\App\Http\Controllers\Manage\Master\FullLimitSettingsController::class, 'updateByDate'])->name('full_limit_settings.update_by_date');
            Route::delete('/full_limit_settings/delete_by_date', [\App\Http\Controllers\Manage\Master\FullLimitSettingsController::class, 'destroyByDate'])->name('full_limit_settings.delete_by_date');
            Route::resource('/full_limit_settings', \App\Http\Controllers\Manage\Master\FullLimitSettingsController::class);
        });

        Route::get('/settings/daily_update', [\App\Http\Controllers\Manage\Settings\DailyUpdateController::class, 'index'])->name('daily_update');
        Route::get('/settings/monthly_sales_targets', [\App\Http\Controllers\Manage\Settings\MonthlySalesTargetsController::class, 'index'])->name('monthly_sales_targets');
        Route::post('/settings/monthly_sales_targets/upload', [\App\Http\Controllers\Manage\Settings\MonthlySalesTargetsController::class, 'upload'])->name('monthly_sales_targets.upload');
        Route::get('/settings/monthly_sales_targets/download', [\App\Http\Controllers\Manage\Settings\MonthlySalesTargetsController::class, 'download'])->name('monthly_sales_targets.download');
        Route::get('/settings/monthly_sales_targets/load_tables', [\App\Http\Controllers\Manage\Settings\MonthlySalesTargetsController::class, 'loadTables'])->name('monthly_sales_targets.load_tables');


        Route::get('/label', [\App\Http\Controllers\Manage\TopController::class, 'label'])->name('label');
        Route::post('/label', [\App\Http\Controllers\Manage\TopController::class, 'print'])->name('label.print');
    });

});

// 予約フォーム用のルーティング
Route::prefix('form')->name('form.')->group(function () {
    Route::get('reserves/entry_date', [\App\Http\Controllers\Form\ReservesController::class, 'entryDate'])->name('reserves.entry_date');
    Route::get('reserves/entry_info', [\App\Http\Controllers\Form\ReservesController::class, 'entryInfo'])->name('reserves.entry_info');
    Route::get('reserves/entry_car', [\App\Http\Controllers\Form\ReservesController::class, 'entryCar'])->name('reserves.entry_car');
    Route::get('reserves/option_select', [\App\Http\Controllers\Form\ReservesController::class, 'optionSelect'])->name('reserves.option_select');
    Route::post('reserves/entry_date', [\App\Http\Controllers\Form\ReservesController::class, 'postEntryDate'])->name('reserves.post_entry_date');
    Route::post('reserves/entry_info', [\App\Http\Controllers\Form\ReservesController::class, 'postEntryInfo'])->name('reserves.post_entry_info');
    Route::post('reserves/entry_car', [\App\Http\Controllers\Form\ReservesController::class, 'postEntryCar'])->name('reserves.post_entry_car');
    Route::post('reserves/option_select', [\App\Http\Controllers\Form\ReservesController::class, 'postOptionSelect'])->name('reserves.post_option_select');
    Route::get('reserves/confirm', [\App\Http\Controllers\Form\ReservesController::class, 'confirm'])->name('reserves.confirm');
    Route::get('reserves/complete', [\App\Http\Controllers\Form\ReservesController::class, 'complete'])->name('reserves.complete');
    Route::resource('reserves', \App\Http\Controllers\Form\ReservesController::class);

    Route::get('calendar/limit_data', [\App\Http\Controllers\Forms\FormCalendarController::class, 'limitData'])->name('calendar.limit_data');
    // Route::get('calendar/load_dates', [\App\Http\Controllers\Forms\FormCalendarController::class, 'loadDates'])->name('calendar.load_dates');
    // Route::get('calendar/unload_dates', [\App\Http\Controllers\Forms\FormCalendarController::class, 'unloadDates'])->name('calendar.unload_dates');
    Route::get('calendar/load_hours', [\App\Http\Controllers\Forms\FormCalendarController::class, 'loadHours'])->name('calendar.load_hours');


});

// 代理店用予約フォームのルーティング（/agency/reserves/entry_date?corp=代理店コード）
Route::prefix('agency')->name('agency.')->group(function () {
    Route::get('reserves/entry_date', [\App\Http\Controllers\Agency\ReservesController::class, 'entryDate'])->name('reserves.entry_date');
    Route::get('reserves/entry_info', [\App\Http\Controllers\Agency\ReservesController::class, 'entryInfo'])->name('reserves.entry_info');
    Route::get('reserves/entry_car', [\App\Http\Controllers\Agency\ReservesController::class, 'entryCar'])->name('reserves.entry_car');
    Route::get('reserves/option_select', [\App\Http\Controllers\Agency\ReservesController::class, 'optionSelect'])->name('reserves.option_select');
    Route::post('reserves/entry_date', [\App\Http\Controllers\Agency\ReservesController::class, 'postEntryDate'])->name('reserves.post_entry_date');
    Route::post('reserves/entry_info', [\App\Http\Controllers\Agency\ReservesController::class, 'postAgencyEntryInfo'])->name('reserves.post_entry_info');
    Route::post('reserves/entry_car', [\App\Http\Controllers\Agency\ReservesController::class, 'postEntryCar'])->name('reserves.post_entry_car');
    Route::post('reserves/option_select', [\App\Http\Controllers\Agency\ReservesController::class, 'postOptionSelect'])->name('reserves.post_option_select');
    Route::get('reserves/confirm', [\App\Http\Controllers\Agency\ReservesController::class, 'confirm'])->name('reserves.confirm');
    Route::get('reserves/complete', [\App\Http\Controllers\Agency\ReservesController::class, 'complete'])->name('reserves.complete');
    Route::post('reserves', [\App\Http\Controllers\Agency\ReservesController::class, 'store'])->name('reserves.store');
});

// マイページ用のルーティング
Route::prefix('mypage')->name('mypage.')->group(function () {
    Route::get('/reserve_info', [\App\Http\Controllers\MypageController::class, 'reserveInfo'])->name('reserve_info');
    Route::get('/reserve_info_detail', [\App\Http\Controllers\MypageController::class, 'reserveInfoDetail'])->name('reserve_info_detail');
    Route::get('/member_info_detail', [\App\Http\Controllers\MypageController::class, 'memberInfoDetail'])->name('member_info_detail');
    Route::get('/member_info_change', [\App\Http\Controllers\MypageController::class, 'memberInfoChange'])->name('member_info_change');
    Route::get('/member_cars_change', [\App\Http\Controllers\MypageController::class, 'memberCarsChange'])->name('member_cars_change');
    Route::get('/change', [\App\Http\Controllers\MypageController::class, 'change'])->name('change');
    Route::get('/reserve_cancel', [\App\Http\Controllers\MypageController::class, 'reserveCancel'])->name('reserve_cancel');
    Route::get('/reset-password', [\App\Http\Controllers\MypageController::class, 'resetPassword'])->name('reset-password');
    Route::get('/reset-password_complete', [\App\Http\Controllers\MypageController::class, 'resetPasswordComplete'])->name('reset-password_complete');
});

Route::get('reserves/entry_date', [\App\Http\Controllers\Member\ReservesController::class, 'entryDate'])->name('reserves.entry_date');
Route::get('reserves/entry_info', [\App\Http\Controllers\Member\ReservesController::class, 'entryInfo'])->name('reserves.entry_info');
Route::get('reserves/entry_car', [\App\Http\Controllers\Member\ReservesController::class, 'entryCar'])->name('reserves.entry_car');
Route::get('reserves/option_select', [\App\Http\Controllers\Member\ReservesController::class, 'optionSelect'])->name('reserves.option_select');
Route::post('reserves/entry_date', [\App\Http\Controllers\Member\ReservesController::class, 'postEntryDate'])->name('reserves.post_entry_date');
Route::post('reserves/entry_info', [\App\Http\Controllers\Member\ReservesController::class, 'postEntryInfo'])->name('reserves.post_entry_info');
Route::post('reserves/entry_car', [\App\Http\Controllers\Member\ReservesController::class, 'postEntryCar'])->name('reserves.post_entry_car');
Route::post('reserves/option_select', [\App\Http\Controllers\Member\ReservesController::class, 'postOptionSelect'])->name('reserves.post_option_select');
Route::get('reserves/confirm', [\App\Http\Controllers\Member\ReservesController::class, 'confirm'])->name('reserves.confirm');
Route::get('reserves/complete', [\App\Http\Controllers\Member\ReservesController::class, 'complete'])->name('reserves.complete');
Route::resource('reserves', \App\Http\Controllers\Member\ReservesController::class);

Route::get('car_makers/{car_maker_id}/cars', [\App\Http\Controllers\CarMakersController::class, 'cars'])->name('car_makers.cars');
Route::get('arrival_flights/get_info', [\App\Http\Controllers\ArrivalFlightsController::class, 'getInfo'])->name('arrival_flights.get_info');
Route::get('prices/table', [\App\Http\Controllers\PricesController::class, 'table'])->name('prices.table');

Route::get('members/load_member', [\App\Http\Controllers\MembersController::class, 'loadMember'])->name('members.load_member');

Route::get('calendar/load_dates', [\App\Http\Controllers\CalendarController::class, 'loadDates'])->name('calendar.load_dates');
Route::get('calendar/unload_dates', [\App\Http\Controllers\CalendarController::class, 'unloadDates'])->name('calendar.unload_dates');
Route::get('calendar/load_hours', [\App\Http\Controllers\CalendarController::class, 'loadHours'])->name('calendar.load_hours');

Route::get('coupons/coupons_for_register', [\App\Http\Controllers\CouponsController::class, 'couponsForRegister'])->name('coupons.coupons_for_register');

Route::get('members/complete', [\App\Http\Controllers\MembersController::class, 'complete'])->name('members.complete');

require __DIR__.'/auth.php';
require __DIR__.'/manage_auth.php';
require __DIR__.'/member_auth.php';
require __DIR__.'/form_auth.php';
