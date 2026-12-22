<!-- B-1-1 受付入力 -->
@extends('layouts.form.authenticated')

@section('content')
@include('include.reserve.header_information')
@include('include.step', ['step' => "vehicle-info"])
@include('include.messages.errors')
<div class="p-user-input__inner--sm">
  <!-- 受付入力 -->
  <form action="{{route('form.reserves.entry_car')}}" method="POST">
    @csrf
    <!-- 詳細情報入力 -->
    <div class="p-user-input-auto-output__wrap l-flex--item-end">
      <!-- 入力エリア -->
      <div class="l-grid--col2-auto l-grid--gap2 l-flex--column--md">
        <div>
          <label for="car_maker_id">メーカー</label>
          <!-- 車メーカーのselect -->
          <div class="c-form-select-color">
            <select name="car_maker_id" id="car_maker_id">
              <option value="">選択してください</option>
              @foreach ($carMakers as $carMaker)
                <option value="{{ $carMaker->id }}"
                  {{old('car_maker_id', $reserve->car_maker_id)==$carMaker->id ? 'selected':''}}>
                  {{$carMaker->name }}
                </option>
              @endforeach

              {{--  <option value="トヨタ">トヨタ</option>
              <option value="日産">日産</option>
              <option value="フォルクスワーゲン">フォルクスワーゲン</option>
              <option value="アウディ">メルセデス・ベンツ</option>  --}}
            </select>
          </div>
        </div>
        <div>
          <label for="car_id">車種</label>
          <div class="c-form-select-color">
            <select id="car_id" name="car_id">
              @if (!empty(old('car_id', $reserve->car_id)))
              <option value="">選択してください</option>
              @foreach ($cars as $car)
                <option value="{{ $car->id }}"
                {{old('car_id', $reserve->car_id)==$car->id ? 'selected':''}}>
                  {{$car->name }}
                </option>
              @endforeach
              @else
              <option value="">選択してください</option>
              @endif
            </select>
          </div>
        </div>
        <div>
          <label for="car_color_id">色</label>
          <div class="c-form-select-color">
            <select id="car_color_id" name="car_color_id">
              <option value="">選択してください</option>
              @foreach ($carColors as $carColor)
                <option value="{{ $carColor->id }}"
                  {{old('car_color_id', $reserve->car_color_id)==$carColor->id ? 'selected':''}}>
                  {{$carColor->name }}
                </option>
              @endforeach
            </select>
          </div>
        </div>

        <!-- HTML側：空欄可。入力する場合は数字1〜4桁 -->
        <div>
          <label for="car_number">ナンバー（4桁の数字）</label>
          <input type="text" id="car_number" name="car_number" maxlength="4" minlength="1" class="u-w-full-wide" value="{{old('car_number', $reserve->car_number)}}" placeholder="0000" pattern="[0-9]{1,4}" title="ナンバーは1〜4桁の半角数字で入力してください。">
        </div>

        <!-- 到着便空港会社 -->
        <div>
          <label for="car_color_id">到着便航空会社</label>
          <div class="c-form-select-color">
            <select id="airline_id" name="airline_id">
              <option value="">選択してください</option>
              @foreach ($airlines as $airline)
                <option value="{{ $airline->id }}"
                  {{old('airline_id', $reserve->airline_id)==$airline->id ? 'selected':''}}>
                  {{$airline->name }}
                </option>
              @endforeach
            </select>
          </div>
        </div>

        <!-- HTML側：空欄可。入力する場合は数字1〜4桁 -->
        <div>
          <label for="flight_no">到着便名（例：5, 185, 5056）</label>
          <input type="text" id="flight_no" name="flight_no" class="u-w-full-wide u-mb025" value="{{old('flight_no', $reserve->flight_no)}}" placeholder="0000"
              maxlength="4" minlength="1" pattern="[0-9]{1,4}" title="到着便名は1〜4桁の半角数字で入力してください。">
          <p id="flight_no_not_found" class="note u-font--sm text-left hidden"></p>
        </div>
        <div>
          <label for="arrive_date">到着日</label>
          <input type="hidden" id="unload_date_plan" value="{{old('unload_date_plan', $reserve->unload_date_plan)}}">
          <input type="date" id="arrive_date" name="arrive_date" class="u-w-full-wide u-mb025" value="{{old('arrive_date', $reserve->arrive_date ?  $reserve->arrive_date->format('Y-m-d'): $reserve->unload_date_plan?->format('Y-m-d'))}}">
          <p class="text-center arrival_flg hidden c-label--lg">到着日がお迎え日と異なる</p>
          <input type="hidden" id="unload_time_plan" name="unload_time_plan" value="{{old('unload_time_plan', $reserve->unload_time_plan)}}">
        </div>
        <div>
          <label for="num_members">ご利用人数</label>
          <div class="c-form-select-color">
            <select id="num_members" name="num_members">
              @for ($i = 1; $i <= 25; $i++)
                <option value="{{ $i }}" {{ old('num_members', $reserve->num_members ?? 1) == $i ? 'selected' : '' }}>{{ $i }}名</option>
              @endfor
            </select>
          </div>
        </div>

        <!-- 備考 -->
        <div class="l-grid--colspan2">
          <label for="remarks">備考欄<span class="c-label--required-black">※JALマイレージバンクお得意様番号(7桁または9桁)とお名前(ローマ字)を入れてください。</span></label>
          <textarea name="remarks" id="remarks" cols="50" rows="3" class="u-w-full-wide"></textarea>
        </div>
      </div><!-- 入力エリア -->

      <!-- 自動出力 -->
      <div class="p-user-input-auto-output__right u-mb1">
        <dl class="l-grid--col2 u-mb3">
          <dt>航空会社名</dt>
          <dd class="text-right" id="airline_name"></dd>
          <!-- 福岡空港 成田空港 18:20 -->
          <dt>出発空港</dt>
          <dd class="text-right" id="dep_airport_name"></dd>
          <dt>到着空港</dt>
          <dd class="text-right" id="arr_airport_name"></dd>
          <dt>到着予定時間</dt>
          <dd class="text-right" id="arrive_time"></dd>
        </dl>
        {{-- <div class="arrival_flg hidden c-label--lg">到着日がお迎え日と異なる</div> --}}
      </div>
    </div>

    <!--  -->
    <div class="c-button-group__form u-mt3">
      <button type="button" id="returnButton" onclick="location.href='{{route('form.reserves.entry_info')}}';" class="c-button__pagination--return">前のページに戻る</button>
      <button type="submit" class="c-button__pagination--next">次へ進む</button>
    </div>
  </form>
</div><!-- ./p-user-input__inner -->


@endsection
@push("scripts")
<script src="{{ asset('js/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('js/select2.min.js') }}"></script>
<script src="{{ asset('js/ja.js') }}"></script>
<script src="{{ asset('js/pages/form/entry_car.js') }}"></script>
<script>
document.querySelectorAll('input').forEach(function(input) {
  // input, selectのみEnterで次の入力欄に移動。textareaは除外。
  const inputs = document.querySelectorAll('input, select');
  input.addEventListener('keydown', function(event) {
    // Enterキーが押された時の処理
    if (event.key === 'Enter') {
      // 【追加】日本語の変換中（確定のEnter）なら処理を抜ける
      if (event.isComposing || event.keyCode === 229) {
        return;
      }

      event.preventDefault(); // フォームの誤送信を防ぐ場合

      inputs.forEach((input, index) => {
        input.addEventListener('keydown', function(e) {
          if (e.key === 'Enter') {
            e.preventDefault(); // 改行やSubmitを防止
            // 次の要素が存在すればフォーカスを移動
            if (inputs[index + 1]) {
              inputs[index + 1].focus();
            }
          }
        });
      });
    }
  });
});
</script>
@endpush
@push('css')
<link rel="stylesheet" href="{{ asset('css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/custom-select2.css') }}">
<style>
</style>
@endpush
