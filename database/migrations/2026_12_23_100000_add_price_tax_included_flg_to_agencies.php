<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * 代理店料金の入力（税込／税抜）
 * ※本番等へは database/sql/20261217_agency_prices_from_soc.sql を手動で実行する（migrate は使わない）
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agencies', function (Blueprint $table) {
            $table->boolean('price_tax_included_flg')->default(0)->after('restriction_apply_flag')
                ->comment('代理店料金の入力 0：税抜（消費税10%切り捨て）、1：税込（税抜は切り捨て、消費税＝税込−税抜）');
        });
    }

    public function down(): void
    {
        Schema::table('agencies', function (Blueprint $table) {
            $table->dropColumn('price_tax_included_flg');
        });
    }
};
