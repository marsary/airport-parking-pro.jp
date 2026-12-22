<!-- B-1-0 forward calendar -->
@extends('layouts.form.authenticated')

@section('content')
@include('include.messages.errors')
<div class="p-user-input__inner u-mt3">
    <div class="p-reserve__wrap u-mb3 u-font--sm">
      ●ご利用当日のWEB予約はできません。サン予約センターまでお電話ください。
    </div>

    <form action="{{route('form.reserves.entry_date')}}" method="POST">
        @csrf
        <!-- 代理店コード -->
        <div class="p-reserve__wrap" style="display:none;">
            <label for="agency_code" class="u-d-none">代理店コード</label>
            <input type="text" id="agency_code" class="u-w-full-wide" name="agency_code" value="{{old('agency_code', $reserve->agency_code)}}" />
        </div>

        <!-- カレンダー選択 -->
        <input type="hidden" id="reservable_start_date" value="{{ config('const.commons.reservable_start_date') }}">
        <input type="hidden" id="reserve_cal_month_periods" value="{{config('const.commons.reserve_cal_month_periods')}}">
        <div class="p-reserve__wrap">
            <p class="text-center u-mb2 u-font--medium u-font--lg">入庫日を指定してください</p>
            <!-- ここから追加 -->
            <div class="l-flex--end u-mt1 u-mb1 u-font--sm u-font--medium">
                <span class="c-calendar__available-icon--blue">青</span> ＝空車、<span class="c-calendar__available-icon--yellow">黄</span>＝残りわずか、<span class="c-calendar__available-icon--red">赤</span>＝満車
            </div>
            <!-- 追加ここまで -->
            <div>
                <div class="c-title__calendar" id="left_calendar1_title"></div>
            </div>
            <div class="calendar_section c-calendar-reserve">
                <div class="prev_button c-calendar-reserve__prev">
                    <button type="button" id="cal1_prev" class="c-calendar-reserve__button">◀</button>
                </div>
                <div id='calendar1'></div>
                <div class="next_button c-calendar-reserve__next">
                    <button type="button" id="cal1_next" class="c-calendar-reserve__button">▶</button>
                </div>
            </div>
        </div>

        <div class="p-reserve__wrap" id="unload_date_section">
            <p class="text-center u-mb2  u-font--medium u-font--lg">出庫日を指定してください</p>
            <!-- ここから追加 -->
            <div class="l-flex--end u-mt1 u-mb1 u-font--sm u-font--medium">
                <span class="c-calendar__available-icon--blue">青</span> ＝空車、<span class="c-calendar__available-icon--yellow">黄</span>＝残りわずか、<span class="c-calendar__available-icon--red">赤</span>＝満車
            </div>
            <!-- 追加ここまで -->
            <div>
                <div class="c-title__calendar" id="left_calendar2_title"></div>
            </div>
            <div class="calendar_section c-calendar-reserve">
                <div class="prev_button c-calendar-reserve__prev">
                    <button type="button" id="cal2_prev" class="c-calendar-reserve__button">◀</button>
                </div>
                <div id='calendar2'></div>
                <div class="next_button c-calendar-reserve__next">
                    <button type="button" id="cal2_next" class="c-calendar-reserve__button">▶</button>
                </div>
            </div>
        </div>

        <div class="p-reserve__wrap" id="load_time_section_wrap">
            <p class="text-center u-mb2 u-font--medium u-font--lg">入庫予定時間を指定してください</p>
            <!-- ここから追加 -->
            <div class="l-flex--end u-mt1 u-mb1 u-font--sm u-font--medium">
                <span class="c-calendar__available-icon--blue">青</span> ＝空車、<span class="c-calendar__available-icon--yellow">黄</span>＝残りわずか、<span class="c-calendar__available-icon--red">赤</span>＝満車
            </div>
            <!-- 追加ここまで -->
            <div class="c-title__calendar u-mb1" id="load_timetable_title"></div>
            {{-- <div class="u-mb2 l-grid--col2 l-grid--gap1 p-reserve-selectedTime" id="load_time_section">
                <dl>
                    <dt class="c-calendar__heading">午前</dt>
                    <dd>
                        <ul class="c-calendar-available-time__wrap">
                            <li class="c-calendar-available-time">
                                <div class="p-reserve-selectedTime__bg hour_label_cell" data-hour="0">0:00～</div>
                                <div class="p-reserve-selectedTime__bg c-calendar__available-icon hour_vacancy" data-hour="0"></div>
                            </li>
                            <li class="c-calendar-available-time">
                                <div class="p-reserve-selectedTime__bg hour_label_cell" data-hour="1">1:00～</div>
                                <div class="p-reserve-selectedTime__bg c-calendar__available-icon hour_vacancy" data-hour="1"></div>
                            </li>
                            <li class="c-calendar-available-time">
                                <div class="p-reserve-selectedTime__bg hour_label_cell" data-hour="2">2:00～</div>
                                <div class="p-reserve-selectedTime__bg c-calendar__available-icon hour_vacancy" data-hour="2"></div>
                            </li>
                            <li class="c-calendar-available-time">
                                <div class="p-reserve-selectedTime__bg hour_label_cell" data-hour="3">3:00～</div>
                                <div class="p-reserve-selectedTime__bg c-calendar__available-icon hour_vacancy" data-hour="3"></div>
                            </li>
                            <li class="c-calendar-available-time">
                                <div class="p-reserve-selectedTime__bg hour_label_cell" data-hour="4">4:00～</div>
                                <div class="p-reserve-selectedTime__bg c-calendar__available-icon hour_vacancy" data-hour="4"></div>
                            </li>
                            <li class="c-calendar-available-time">
                                <div class="p-reserve-selectedTime__bg hour_label_cell" data-hour="5">5:00～</div>
                                <div class="p-reserve-selectedTime__bg c-calendar__available-icon hour_vacancy" data-hour="5"></div>
                            </li>
                            <li class="c-calendar-available-time">
                                <div class="p-reserve-selectedTime__bg hour_label_cell" data-hour="6">6:00～</div>
                                <div class="p-reserve-selectedTime__bg c-calendar__available-icon hour_vacancy" data-hour="6"></div>
                            </li>
                            <li class="c-calendar-available-time">
                                <div class="p-reserve-selectedTime__bg hour_label_cell" data-hour="7">7:00～</div>
                                <div class="p-reserve-selectedTime__bg c-calendar__available-icon hour_vacancy" data-hour="7"></div>
                            </li>
                            <li class="c-calendar-available-time">
                                <div class="p-reserve-selectedTime__bg hour_label_cell" data-hour="8">8:00～</div>
                                <div class="p-reserve-selectedTime__bg c-calendar__available-icon hour_vacancy" data-hour="8"></div>
                            </li>
                            <li class="c-calendar-available-time">
                                <div class="p-reserve-selectedTime__bg hour_label_cell" data-hour="9">9:00～</div>
                                <div class="p-reserve-selectedTime__bg c-calendar__available-icon hour_vacancy" data-hour="9"></div>
                            </li>
                            <li class="c-calendar-available-time">
                                <div class="p-reserve-selectedTime__bg hour_label_cell" data-hour="10">10:00～</div>
                                <div class="p-reserve-selectedTime__bg c-calendar__available-icon hour_vacancy" data-hour="10"></div>
                            </li>
                            <li class="c-calendar-available-time">
                                <div class="p-reserve-selectedTime__bg hour_label_cell" data-hour="11">11:00～</div>
                                <div class="p-reserve-selectedTime__bg c-calendar__available-icon hour_vacancy" data-hour="11"></div>
                            </li>
                        </ul>
                    </dd>
                </dl>
                <dl>
                    <dt class="c-calendar__heading">午後</dt>
                    <dd>
                        <ul class="c-calendar-available-time__wrap">
                            <li class="c-calendar-available-time">
                                <div class="p-reserve-selectedTime__bg hour_label_cell" data-hour="12">12:00～</div>
                                <div class="p-reserve-selectedTime__bg c-calendar__available-icon hour_vacancy" data-hour="12"></div>
                            </li>
                            <li class="c-calendar-available-time">
                                <div class="p-reserve-selectedTime__bg hour_label_cell" data-hour="13">13:00～</div>
                                <div class="p-reserve-selectedTime__bg c-calendar__available-icon hour_vacancy" data-hour="13"></div>
                            </li>
                            <li class="c-calendar-available-time">
                                <div class="p-reserve-selectedTime__bg hour_label_cell" data-hour="14">14:00～</div>
                                <div class="p-reserve-selectedTime__bg c-calendar__available-icon hour_vacancy" data-hour="14"></div>
                            </li>
                            <li class="c-calendar-available-time">
                                <div class="p-reserve-selectedTime__bg hour_label_cell" data-hour="15">15:00～</div>
                                <div class="p-reserve-selectedTime__bg c-calendar__available-icon hour_vacancy" data-hour="15"></div>
                            </li>
                            <li class="c-calendar-available-time">
                                <div class="p-reserve-selectedTime__bg hour_label_cell" data-hour="16">16:00～</div>
                                <div class="p-reserve-selectedTime__bg c-calendar__available-icon hour_vacancy" data-hour="16"></div>
                            </li>
                            <li class="c-calendar-available-time">
                                <div class="p-reserve-selectedTime__bg hour_label_cell" data-hour="17">17:00～</div>
                                <div class="p-reserve-selectedTime__bg c-calendar__available-icon hour_vacancy" data-hour="17"></div>
                            </li>
                            <li class="c-calendar-available-time">
                                <div class="p-reserve-selectedTime__bg hour_label_cell" data-hour="18">18:00～</div>
                                <div class="p-reserve-selectedTime__bg c-calendar__available-icon hour_vacancy" data-hour="18"></div>
                            </li>
                            <li class="c-calendar-available-time">
                                <div class="p-reserve-selectedTime__bg hour_label_cell" data-hour="19">19:00～</div>
                                <div class="p-reserve-selectedTime__bg c-calendar__available-icon hour_vacancy" data-hour="19"></div>
                            </li>
                            <li class="c-calendar-available-time">
                                <div class="p-reserve-selectedTime__bg hour_label_cell" data-hour="20">20:00～</div>
                                <div class="p-reserve-selectedTime__bg c-calendar__available-icon hour_vacancy" data-hour="20"></div>
                            </li>
                            <li class="c-calendar-available-time">
                                <div class="p-reserve-selectedTime__bg hour_label_cell" data-hour="21">21:00～</div>
                                <div class="p-reserve-selectedTime__bg c-calendar__available-icon hour_vacancy" data-hour="21"></div>
                            </li>
                            <li class="c-calendar-available-time">
                                <div class="p-reserve-selectedTime__bg hour_label_cell" data-hour="22">22:00～</div>
                                <div class="p-reserve-selectedTime__bg c-calendar__available-icon hour_vacancy" data-hour="22"></div>
                            </li>
                            <li class="c-calendar-available-time">
                                <div class="p-reserve-selectedTime__bg hour_label_cell" data-hour="23">23:00～</div>
                                <div class="p-reserve-selectedTime__bg c-calendar__available-icon hour_vacancy" data-hour="23"></div>
                            </li>
                        </ul>
                    </dd>
                </dl>
            </div>

            <!-- 時間指定 -->
            <dl class="p-reserve-selectedTime--detail" id="quarter_hour_section">
                <dt class="c-calendar__heading">時間</dt>
                <dd>
                    <ul class="c-calendar-available-time__wrap">
                        <li class="c-calendar-available-time__detail">
                            <div class="p-reserve-selectedTime__bg quarter_hour_label_cell" data-min="00" data-time="19:00">19:00～</div>
                            <div class="p-reserve-selectedTime__bg c-calendar__available-icon quarter_hour_vacancy" data-min="00"></div>
                        </li>
                        <li class="c-calendar-available-time__detail">
                            <div class="p-reserve-selectedTime__bg quarter_hour_label_cell" data-min="15" data-time="19:15">19:15～</div>
                            <div class="p-reserve-selectedTime__bg c-calendar__available-icon quarter_hour_vacancy" data-min="15"></div>
                        </li>
                        <li class="c-calendar-available-time__detail">
                            <div class="p-reserve-selectedTime__bg quarter_hour_label_cell" data-min="30" data-time="19:30">19:30～</div>
                            <div class="p-reserve-selectedTime__bg c-calendar__available-icon quarter_hour_vacancy" data-min="30"></div>
                        </li>
                        <li class="c-calendar-available-time__detail">
                            <div class="p-reserve-selectedTime__bg quarter_hour_label_cell" data-min="45" data-time="19:45">19:45～</div>
                            <div class="p-reserve-selectedTime__bg c-calendar__available-icon quarter_hour_vacancy" data-min="45"></div>
                        </li>
                    </ul>
                </dd>
            </dl> --}}
  <!--
    変更ここから 2025/6/23
  -->
  <!--
    1時間おきの時間選択削除
  -->
  <dl class="p-reserve-selectedTime--detail">
    <dt class="c-calendar__heading">時間</dt>
    <dd>
      <ul class="p-reserve-selectedTime--detail__wrap" id="load_time_section">
        @for ($hour = 5; $hour <= 20; $hour++)
          @foreach (['00', '15', '30', '45'] as $minute)
            @if ($hour == 20 && $minute == '15')
                @break
            @endif
            <li class="c-calendar-available-time__detail">
              <div class="p-reserve-selectedTime__bg time_label_cell" data-time="{{ $hour }}:{{ $minute }}">{{ $hour }}:{{ $minute }}～</div>
              <div class="p-reserve-selectedTime__bg c-calendar__available-icon time_vacancy" data-time="{{ $hour }}:{{ $minute }}">
                {{--
                     - 予約可能画像: <img src="{{ asset('images/svg/calendar_available.svg') }}">
                     - 残数小画像（△）:  <img src="{{ asset('images/svg/calendar_some-available.svg') }}">
                     - 予約不可画像: <img src="{{ asset('images/svg/calendar_none.svg') }}">
                --}}
                <img src="{{ asset('images/svg/calendar_available.svg') }}">
              </div>
            </li>
          @endforeach
        @endfor
      </ul>
    </dd>
  </dl>
</div>
  <!-- 変更ここまで 2025/6/23 -->

            <div class="l-grid--col3 l-grid--gap2" id="load_time_section"></div>
        <div class="p-input-user-total-parking-charges">
        <!-- 駐車料金合計 -->
        <div class="u-border--all u-border--radius u-pt2 u-pb2">
            <p class="u-font--24 text-center u-font--medium">駐車料金合計</p>
            <div class="p-input-user-total-parking-charges__inner">
                <div class="p-input-user-total-parking-charges__head">
                    <div>入庫日</div>
                    <div>:</div>
                    <div id="disp_load_date"></div>
                    <div>入庫時間</div>
                    <div>:</div>
                    <div id="disp_load_time"></div>
                    <div>出庫日</div>
                    <div>:</div>
                    <div id="disp_unload_date_plan"></div>
                    <div>利用日数</div>
                    <div>:</div>
                    <div id="disp_num_days"></div>
                </div>
                <input type="hidden" name="load_date" value="{{old('load_date', $reserve->load_date)}}">
                <input type="hidden" name="load_time" value="{{old('load_time', $reserve->load_time)}}">
                <input type="hidden" name="unload_date_plan" value="{{old('unload_date_plan', $reserve->unload_date_plan)}}">
                <input type="hidden" name="unload_time_plan" value="{{old('unload_time_plan', $reserve->unload_time_plan)}}">
                <input type="hidden" name="num_days" value="{{old('num_days', $reserve->num_days)}}">

                <button type="button" id="open_button" class="c-label__light-deep-gray--lg is-block u-horizontal-auto u-mb1" style="display:none;">内訳を表示</button>

                <div class="is-none p-input-user-total-parking-charges__detail" id="toggle_element">
                    <div class="p-input-user-total-parking-charges__detail-title">
                        <div>駐車料金明細（税抜）</div>
                        <div type="button" class="p-input-user-total-parking-charges__detail-close-button" id="close_button"><img src="{{ asset('images/icon/closeButton.svg') }}" width="15" height="15" /></div>
                    </div>
                    <div id="price_rows" class="p-input-user-total-parking-charges__detail-list">

                    </div>
                    <div class="p-input-user-total-parking-charges__detail-list-total">
                        <div id="num_days"></div>
                        <div id="sub_total"></div>
                    </div>
                </div>

                <!-- 料金明細 -->
                {{--  <div class="u-mt3 u-pt3 u-border--top p-input-user-total-parking-charges__detail-total">
                    <div id="tax_label">消費税(10%)</div>
                    <div id="tax"></div>
                    <div>駐車料金(普通)合計</div>
                    <div id="total"></div>
                </div>  --}}
                <div class="u-border--top p-input-user-total-parking-charges__detail-total">
                {{-- <div class="u-mt3 u-border--top p-input-user-total-parking-charges__detail-total"> --}}
                    <div>駐車料金</div>
                    <div id="total_copy"></div>
                    <div id="season_price_label" class="hidden">シーズン料金</div>
                    <div id="season_price" class="hidden"></div>
                {{-- </div>
                <div class="u-border--top p-input-user-total-parking-charges__detail-total"> --}}
                    <div>合計</div>
                    <div id="grand_total"></div>
                    <div id="tax_label">内消費税(10%)</div>
                    <div id="tax_sum"></div>
                </div>
            </div><!-- /.p-input-user-total-parking-charges__inner -->

            <button type="submit" class="c-button__submit u-horizontal-auto">予約に進む</button>

        </div><!-- /.p-input-user-total-parking-charges -->
        <div class="u-mt2 u-font--sm text-center">●ご利用時には『<a href="https://www.sunparking.co.jp/menseki/" target="_blank" rel="noopener" class="u-font--red">ご利用規約</a>』をご確認ください。</div>
</div>
</form>
</div>
</div>


@endsection
@push("scripts")
<!-- 表示非表示ボタン -->
<script src="{{ asset('js/close_button_toggle.js') }}"></script>
<script src="{{ asset('js/index.global.min.js') }}"></script>
<script type="module" src="{{ asset('js/pages/form/entry_date.js') }}"></script>
<script>
</script>
@endpush
@push('css')
<style>
    /* .fc .fc-scrollgrid {
        border-left-width: 0px;
    } */

    /* table.fc-col-header {
        padding-top: 8px;
        border-spacing: 4px;
        border-collapse: separate;
    } */

    /* table.fc-col-header tr {
        height: 25px;
    } */

    /* table.fc-scrollgrid-sync-table {
        border-spacing: 4px;
        border-collapse: separate;
    } */

    {
        {
            -- 複数月用 --
        }
    }

    {
        {
            -- .fc-multimonth-title {
                display: none;
            }

            --
        }
    }

    {
        {
            -- div.fc-multimonth-month {
                padding: 8px 10px 8px !important;
            }

            --
        }
    }

    {
        {
            -- table.fc-multimonth-daygrid-table {
                border-spacing: 4px;
                border-collapse: separate;
            }

            --
        }
    }

    {
        {
            -- table.fc-multimonth-header-table {
                border-spacing: 4px;
                border-collapse: separate;
            }

            table.fc-multimonth-header-table tr {
                height: 25px;
            }

            --
        }
    }

    /* .fc-day-disabled {
        border: none !important;
        background-color: #fff !important;
    } */

    /* .fc-daygrid-day {
        background-color: #eee;
        text-align: center;
    } */

    /* .fc-day.fc-day-today.fc-daygrid-day,
    .fc-day.fc-day-future.fc-daygrid-day {
        cursor: pointer;
    } */

    /* .fc-daygrid-day-events {
        margin: 5px;
    } */

    /* .fc-col-header-cell.fc-day {
        background-color: black;
        color: #fff;
    } */

    /* .fc-col-header-cell.fc-day.fc-day-sat {
        background-color: #1f6aaa;
    }

    .fc-col-header-cell.fc-day.fc-day-sun {
        background-color: #d82528;
    } */

    /* a.fc-col-header-cell-cushion {
        padding: 10px !important;
    } */

    /* a.fc-daygrid-day-number {
        display: block;
        width: 100%;
    } */

    /* .fc .fc-daygrid-day-top {
        margin-top: 5px;
    } */

    /* .time_label_cell {
        cursor: pointer;
    } */

   /* 日付のボーダー */
    /* td.fc-daygrid-day {
        border: 1px solid #ddd;
    } */
    /* 過去の日付 */
    /* .fc-day-past {
        background-color: #f5f5f5;
    }
    td.fc-day.fc-day-past.fc-daygrid-day {
        background-color: white;
    } */

    /* 将来の日付 */
    /* .fc-day-future {
        background-color: #e3f2fd;
    } */
    /* .fc-day-yellow {
        background-color: #ffc107 !important;
    }
    .fc-day-red {
        background-color: #dc3545 !important;
    } */

    /* 選択された日付・時間 */
    /* td.day_selected,
    .time_selected.p-reserve-selectedTime__bg {
        border-color: rgb(0, 95, 204) !important;
        background-color: rgb(2, 117, 255)!important;
        font-weight: bold;
        color: #FFF;
    } */
</style>
@endpush
