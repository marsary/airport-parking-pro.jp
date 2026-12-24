<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * 代理店用予約フォームの設定項目を agencies に追加
 * ※本番等へは database/sql/20261217_agency_reserve_form.sql を手動で実行する（migrate は使わない）
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agencies', function (Blueprint $table) {
            $table->boolean('reserve_form_flg')->default(0)->after('campaign_image')->comment('代理店用予約フォーム 0：使用しない、1：使用する');
            $table->boolean('premier_flg')->default(0)->after('reserve_form_flg')->comment('プレミア扱い 0：成田、1：プレミア（予約フォームの表示とSOCの事業所IDだけ切り替える）');
            $table->string('reception_name', 100)->nullable()->after('premier_flg')->comment('予約フォームのヘッダーに出す受付店舗名（空なら「サンパーキング成田店」）');
            $table->boolean('mileage_flg')->default(0)->after('reception_name')->comment('マイレージ入力 0：表示しない、1：表示する');
            $table->string('mileage_name', 100)->nullable()->after('mileage_flg')->comment('マイレージ入力欄の項目名');
            $table->string('mileage_memo_prefix', 20)->nullable()->after('mileage_name')->comment('予約メモに書き込むときの接頭辞（例：JAL）');
            $table->unsignedSmallInteger('mileage_maxlen')->nullable()->after('mileage_memo_prefix')->comment('マイレージ番号の最大桁数');
            $table->integer('soc_ag_id1')->nullable()->after('mileage_maxlen')->comment('SOC用代理店ID（メイン）');
            $table->integer('soc_ag_id2')->nullable()->after('soc_ag_id1')->comment('SOC用代理店ID（枝番）');
        });
    }

    public function down(): void
    {
        Schema::table('agencies', function (Blueprint $table) {
            $table->dropColumn([
                'reserve_form_flg', 'premier_flg', 'reception_name', 'mileage_flg', 'mileage_name',
                'mileage_memo_prefix', 'mileage_maxlen', 'soc_ag_id1', 'soc_ag_id2',
            ]);
        });
    }
};
