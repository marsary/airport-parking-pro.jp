<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * 代理店シーズン料金（全代理店共通）
 * ※本番等へは database/sql/20261217_agency_reserve_form.sql を手動で実行する（migrate は使わない）
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agency_season_price_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('office_id')->constrained('offices')->cascadeOnDelete();
            $table->date('target_date');
            $table->integer('season_price')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // 論理削除されていれば NULL、されていなければ 1 になる生成列
            $table->boolean('is_active')->nullable()->storedAs('case when deleted_at is null then 1 else null end');
            // インデックス名は MySQL の上限（64文字）に収まるよう短く指定
            $table->unique(['office_id', 'target_date', 'is_active'], 'agency_season_prices_office_date_active_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agency_season_price_settings');
    }
};
