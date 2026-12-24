<?php
namespace App\Services;

use App\Enums\TaxType;
use App\Models\Agency;
use App\Models\AgencyPrice;
use App\Models\Price;
use Carbon\Carbon;

class PriceTable
{
    /** @var PriceRow[] */
    public $rows = [];
    public $numDays;
    public $loadDate;
    public $unloadDate;
    public $taxType;
    public $taxLabel;
    /** @var int */
    public $subTotal;
    public $discountedSubTotal;
    public $coupons = [];
    /** @var int */
    public $tax;
    /** @var int */
    public $total;
    /** 代理店料金を税込で登録している代理店か（税込の合計から税抜・消費税を出す） */
    public $taxIncluded = false;


    function __construct()
    {
        $this->taxType = TaxType::TEN_PERCENT;
        $this->taxLabel = TaxType::TEN_PERCENT->label();
    }

    public static function getPriceTable($loadDate, $unloadDate, $couponIds = [], $agencyId = null)
    {
        $table = new self;
        if(! $loadDate instanceof Carbon) {
            $loadDate = Carbon::parse($loadDate);
        }
        if(! $unloadDate instanceof Carbon) {
            $unloadDate = Carbon::parse($unloadDate);
        }
        $table->loadDate = $loadDate;
        $unloadDateCloned = clone $unloadDate;
        $table->unloadDate = $unloadDateCloned->addDay();
        $table->numDays = (int) ceil($table->unloadDate->diffInDays($loadDate, true));

        $priceData = new PriceData($loadDate, $unloadDate, $table->numDays, $agencyId);

        /** @var Price|AgencyPrice $price */
        $table->subTotal = $priceData->getBasePrice();
        $rowDate = clone $table->loadDate;
        for ($i=0; $i < $table->numDays; $i++) {
            $tempDate = clone $rowDate;
            $rowPrice = $priceData->getPriceAt($rowDate, $i + 1);
            $table->subTotal += $rowPrice;
            $row = new PriceRow($tempDate, $rowPrice, $i);
            $table->rows[] = $row;

            $rowDate->addDay();
        }
        $table->taxIncluded = Agency::pricesTaxIncluded($agencyId);
        if ($table->taxIncluded) {
            // 代理店料金が税込の場合：税込の合計から、税抜（小数点以下切り捨て）と消費税（税込−税抜）を出す
            $totalIncluded = (int) $table->subTotal;
            $table->subTotal = $table->excludeTax($totalIncluded);
            $table->discountedSubTotal = $table->subTotal;
            $table->tax = $totalIncluded - $table->subTotal;
            $table->total = $totalIncluded;
            return $table;
        }

        $table->discountedSubTotal = $table->subTotal;
        $table->tax = roundTax($table->taxType->rate() * $table->discountedSubTotal);
        $table->total = $table->discountedSubTotal + $table->tax;

        return $table;
    }

    /**
     * 税込額から税抜額を出す（小数点以下切り捨て）。例：5,000円 → 4,545円
     */
    public function excludeTax(int $amountIncludedTax): int
    {
        $percent = (int) round(((float) $this->taxType->rate()) * 100);
        return intdiv($amountIncludedTax * 100, 100 + $percent);
    }

    /**
     * 延長料金（calcAdditionalCharge の値）を足したときの税抜料金と消費税
     * 代理店料金が税込の場合は、税込の合計から税抜（切り捨て）と消費税（税込−税抜）を出し直す
     *
     * @return array{price: int, tax: int}
     */
    public function pricesWithAdditional(int $additionalCharge): array
    {
        if ($this->taxIncluded) {
            $totalIncluded = (int) $this->total + $additionalCharge;
            $price = $this->excludeTax($totalIncluded);
            return ['price' => $price, 'tax' => $totalIncluded - $price];
        }
        return [
            'price' => $this->discountedSubTotal + $additionalCharge,
            'tax' => $this->tax + roundTax($this->taxType->rate() * $additionalCharge),
        ];
    }

    /**
     * 延長日数分の料金（1日ごとの料金の合計）
     * ※代理店料金が税込の代理店では税込額。税抜・消費税への振り分けは pricesWithAdditional() で行う
     */
    public static function calcAdditionalCharge(Carbon $loadDate,Carbon $unloadDate, $pendingDays, $today, $agencyId = null)
    {
        $numDays = (int) ceil($unloadDate->diffInDays($loadDate->subDay(), true));
        $priceData = new PriceData($unloadDate, $today, $numDays, $agencyId);


        /** @var PriceData $priceData */
        $additionalCharge = 0;
        $currentDate = $unloadDate->copy();
        $currentDate->addDay(); // 出庫日の翌日から
        for ($i=$numDays; $i < $numDays + $pendingDays; $i++) {
            $dayPrice = $priceData->getPriceAt($currentDate, $i + 1);
            $additionalCharge += $dayPrice;

            // 日付を次の日に進める
            $currentDate->addDay();
        }

        return $additionalCharge;
    }

}


class PriceRow
{
    public $rowNo;
    /** @var Carbon */
    public $date;
    public $price;

    function __construct($date, $price, $rowNo)
    {
        $this->date = $date;
        $this->price = $price;
        $this->$rowNo = $rowNo;
    }
}
