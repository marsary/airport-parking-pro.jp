<header class="l-header-user">
  <div class="l-header-user__left">
  @if (isset($formAgency))
    {{-- 代理店用予約フォーム（2026/12/21 デザイン）
         代理店ロゴ（未登録の代理店はロゴを出さず名前だけ）／受付店舗「〜 予約受付」／代理店名（agencies.name。上段17文字・下段13文字） --}}
    @if ($formAgency->logo_url)
    <img src="{{ $formAgency->logo_url }}" width="100%" alt="{{ $formAgency->form_display_name }}" class="l-header-user__left--logo">
    @endif
    <p class="l-header-user__left--title">{{ $formAgency->form_reception_name }} 予約受付</p>
    <p class="u-font--medium l-header-user__left--text">{!! collect($formAgency->headerNameLines())->map(fn ($line) => e($line))->implode('<br>') !!}</p>
  @else
    {{-- 通常予約 --}}
    <img src="{{ asset('images/logo/logo.png') }}" width="100%" alt="logo">
    <p class="is-none--sm u-font--medium l-header-user__left--text">サンパーキング成田店</p>
  @endif
  </div>

  <!-- 予約情報 -->
  <h1 class="l-header-userReservation__title">受付入力</h1>
  {{-- 利用期間・利用料金は 2026/12/22 から非表示。戻すときは $showReserveInfo を true にする --}}
  @php $showReserveInfo = false; @endphp
  @if ($showReserveInfo && isset($reserve) && $reserve->load_date)
    <div class="l-header-userReservation__info">
      <div>利用期間（利用日数）：<br>{{$reserve->load_date?->isoFormat('YYYY/MM/DD(ddd)')}}〜{{$reserve->unload_date_plan?->isoFormat('YYYY/MM/DD(ddd)')}}（{{number_format($reserve->num_days)}}日間）</div>
      <div>利用料金（税込）：{{number_format($reserve->price + $reserve->tax + $reserve->season_price + $reserve->season_price_tax)}}円</div>
    </div>
  @endif
</header>

<!-- マイページ等利用日・利用料金が非表示の場合レイアウトが崩れないようにするための調整が必要 -->
<!-- 上記の作業は、名ページに何を表示するか決定後作業 -->
