<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * 代理店用予約フォーム：マイレージ入力にローマ字表記のお名前などを追加
 * ※本番等へは database/sql/20261222_agency_mileage_roman.sql を手動で実行する（migrate は使わない）
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agencies', function (Blueprint $table) {
            $table->boolean('mileage_roman_flg')->default(0)->after('mileage_maxlen')->comment('マイレージ入力でローマ字表記のお名前も入力させる 0：しない、1：する');
            $table->string('mileage_note', 255)->nullable()->after('mileage_roman_flg')->comment('マイレージ入力欄の注意書き');
            $table->string('mileage_digits', 20)->nullable()->after('mileage_note')->comment('マイレージ番号の桁数（半角数字のみ。カンマ区切りで複数可 例：7,9）');
        });
        Schema::table('deals', function (Blueprint $table) {
            $table->string('en_name', 255)->nullable()->after('kana')->comment('ローマ字表記のお名前');
            $table->string('mileage_no', 50)->nullable()->after('en_name')->comment('マイレージ番号（代理店用予約フォーム）');
        });
    }

    public function down(): void
    {
        Schema::table('agencies', function (Blueprint $table) {
            $table->dropColumn(['mileage_roman_flg', 'mileage_note', 'mileage_digits']);
        });
        Schema::table('deals', function (Blueprint $table) {
            $table->dropColumn(['en_name', 'mileage_no']);
        });
    }
};
