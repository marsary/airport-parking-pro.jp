<div id="modalAreaOption_{{$mode}}_{{$agency?->id}}" class="l-modal">
  <!-- モーダルのinnerを記述   -->
  <div class="l-modal__inner l-modal--trash">
    <div class="l-modal__head">{{$label}}</div>
    <!-- close button -->
    @if ($mode == 'new')
      <div class="l-modal__close modal_optionClose" onclick="closeCreateModal()">×</div>
    @else
      <div class="l-modal__close modal_optionClose" onclick="closeEditModal({{$agency->id}})">×</div>
    @endif
    <div class="l-modal__content">
      <form action="{{$action}}" method="POST" enctype="multipart/form-data" class="l-flex--column l-flex--sb u-w-full">
        @csrf
        @method($method)
        <!-- <form class="l-grid__right-submitButton l-grid__agency "> -->
        <div>
          <div class="c-title__modal--lv3">代理店情報{{$label}}</div>
          <div class="l-grid__agency--up u-mb2-half">

            <!-- 一段目：代理店コード・SOC用代理店ID -->
            <div class="l-grid--col3 l-grid--cgap2-half">
              <div>
                <label for="code-{{ $agency?->id ?? 'new' }}" class="u-font--md">代理店コード（URLの corp=）</label>
                <input type="text" id="code-{{ $agency?->id ?? 'new' }}" name="record_{{ $agency?->id ?? 0 }}[code]" value="{{old('record_' . ($agency?->id ?? 0) . '.code', $agency?->code)}}">
              </div>
              <div>
                <label for="soc_ag_id1-{{ $agency?->id ?? 'new' }}" class="u-font--md">SOC用代理店ID（ag_id1）</label>
                <input type="text" id="soc_ag_id1-{{ $agency?->id ?? 'new' }}" name="record_{{ $agency?->id ?? 0 }}[soc_ag_id1]" placeholder="例：6033" value="{{ old('record_' . ($agency?->id ?? 0) . '.soc_ag_id1', $agency?->soc_ag_id1) }}">
              </div>
              <div>
                <label for="soc_ag_id2-{{ $agency?->id ?? 'new' }}" class="u-font--md">SOC用代理店ID（ag_id2）</label>
                <input type="text" id="soc_ag_id2-{{ $agency?->id ?? 'new' }}" name="record_{{ $agency?->id ?? 0 }}[soc_ag_id2]" placeholder="例：500" value="{{ old('record_' . ($agency?->id ?? 0) . '.soc_ag_id2', $agency?->soc_ag_id2) }}">
              </div>
            </div>

            <!-- 二段目：社名・支店名 -->
            <div class="l-grid--col3 l-grid--cgap2-half">
              <div>
                <label for="name" class="u-font--md">社名</label>
                <input type="text" id="name" name="record_{{ $agency?->id ?? 0 }}[name]" value="{{old('record_' . ($agency?->id ?? 0) . '.name', $agency?->name)}}">
              </div>
              <div>
                <label for="branch" class="u-font--md">支店名</label>
                <input type="text" id="branch" name="record_{{ $agency?->id ?? 0 }}[branch]" value="{{old('record_' . ($agency?->id ?? 0) . '.branch', $agency?->branch)}}">
              </div>
            </div>

            <!-- 2段目 -->
            <div class="l-grid--col3 l-grid--cgap2-half">
              <div>
                <label for="zip" class="u-font--md">住所 〒</label>
                <input type="text" id="zip" name="record_{{ $agency?->id ?? 0 }}[zip]" value="{{old('record_' . ($agency?->id ?? 0) . '.zip', $agency?->zip)}}">
              </div>
              <div>
                <label for="address1" class="u-font--md">住所1</label>
                <input type="text" id="address1" name="record_{{ $agency?->id ?? 0 }}[address1]" value="{{old('record_' . ($agency?->id ?? 0) . '.address1', $agency?->address1)}}">
              </div>
              <div>
                <label for="address2" class="u-font--md">住所2</label>
                <input type="text" id="address2" name="record_{{ $agency?->id ?? 0 }}[address2]" value="{{old('record_' . ($agency?->id ?? 0) . '.address2', $agency?->address2)}}">
              </div>
            </div>

            <!-- 3段目 -->
            <div style="width: 33%;padding-right:1.25rem;">
              <label for="tel" class="u-font--md">電話番号</label>
              <input type="text" id="tel" name="record_{{ $agency?->id ?? 0 }}[tel]" value="{{old('record_' . ($agency?->id ?? 0) . '.tel', $agency?->tel)}}">
            </div>

            <!-- 4段目 -->
            <div class="l-grid--col3 l-grid--cgap2-half">
              <div>
                <label for="department" class="u-font--md">担当者部署</label>
                <input type="text" id="department" name="record_{{ $agency?->id ?? 0 }}[department]" value="{{old('record_' . ($agency?->id ?? 0) . '.department', $agency?->department)}}">
              </div>
              <div>
                <label for="position" class="u-font--md">担当者役職</label>
                <input type="text" id="position" name="record_{{ $agency?->id ?? 0 }}[position]" value="{{old('record_' . ($agency?->id ?? 0) . '.position', $agency?->position)}}">
              </div>
              <div>
                <label for="person" class="u-font--md">担当者氏名</label>
                <input type="text" id="person" name="record_{{ $agency?->id ?? 0 }}[person]" value="{{old('record_' . ($agency?->id ?? 0) . '.person', $agency?->person)}}">
              </div>
            </div>

            <!-- 5段目 -->
            <div class="l-grid--col3 l-grid--cgap2-half">
              <div>
                <label for="email" class="u-font--md">担当者メールアドレス</label>
                <input type="text" id="email" name="record_{{ $agency?->id ?? 0 }}[email]" value="{{old('record_' . ($agency?->id ?? 0) . '.email', $agency?->email)}}">
              </div>
              <div>
                <label for="payment_site" class="u-font--md">支払いサイト</label>
                <input type="text" id="payment_site" name="record_{{ $agency?->id ?? 0 }}[payment_site]" value="{{old('record_' . ($agency?->id ?? 0) . '.payment_site', $agency?->payment_site)}}">
              </div>
              <div>
                <label for="payment_destination" class="u-font--md">振込先情報</label>
                <input type="text" id="payment_destination" name="record_{{ $agency?->id ?? 0 }}[payment_destination]" value="{{old('record_' . ($agency?->id ?? 0) . '.payment_destination', $agency?->payment_destination)}}">
              </div>
            </div>

            <!-- 6段目 -->
            <div>
              <label for="memo" class="u-font--md">社内共有メモ</label>
              <input type="text" id="memo" name="record_{{ $agency?->id ?? 0 }}[memo]" class="c-form-input--w100" value="{{old('record_' . ($agency?->id ?? 0) . '.memo', $agency?->memo)}}">
            </div>

            <!-- LAST -->
            <div>
              <label for="keyword" class="u-font--md">検索用キーワード</label>
              <input type="text" id="keyword" name="record_{{ $agency?->id ?? 0 }}[keyword]" value="{{old('record_' . ($agency?->id ?? 0) . '.keyword', $agency?->keyword)}}">
            </div>
          </div>

          <!-- 下段 -->
          <div class="l-grid__agency--center l-grid--gap1 u-mb2-half">
              <span class="u-font--md" title="適用：一般の予約と同じく満車の日・時間は予約不可。適用なし：代理店用予約フォームで満車の制約なし">満車適用フラグ</span>
              <div class="c-button-optionSelect">
                <input type="radio" id="restriction_apply_flag1-{{$agency?->id}}" name="record_{{ $agency?->id ?? 0 }}[restriction_apply_flag]" value="1"  {{(string) old('record_' . ($agency?->id ?? 0) . '.restriction_apply_flag', $agency?->restriction_apply_flag ?? 1) === '1' ? "checked":""}}>
                <label for="restriction_apply_flag1-{{$agency?->id}}" class="text-center u-lh38 c-button-optionSelect__radioLabel">適用</label>
              </div>
              <div class="c-button-optionSelect">
                <input type="radio" id="restriction_apply_flag2-{{$agency?->id}}" name="record_{{ $agency?->id ?? 0 }}[restriction_apply_flag]" value="0" {{(string) old('record_' . ($agency?->id ?? 0) . '.restriction_apply_flag', $agency?->restriction_apply_flag ?? 1) === '0' ? "checked":""}}>
                <label for="restriction_apply_flag2-{{$agency?->id}}" class="text-center u-lh38 c-button-optionSelect__radioLabel">適用なし</label>
              </div>
              <div></div>
              <span class="u-font--md" title="税込：代理店料金の1日ごとの金額を税込で登録し、税込の合計から税抜（切り捨て）と消費税（税込−税抜）を出す（SOCと同じ計算）。税抜：これまでどおり税抜で登録し、消費税は10%切り捨て">代理店料金の入力</span>
              <div class="c-button-optionSelect">
                <input type="radio" id="price_tax_included_flg1-{{$agency?->id}}" name="record_{{ $agency?->id ?? 0 }}[price_tax_included_flg]" value="1" {{(string) old('record_' . ($agency?->id ?? 0) . '.price_tax_included_flg', $agency?->price_tax_included_flg ?? 0) === '1' ? "checked":""}}>
                <label for="price_tax_included_flg1-{{$agency?->id}}" class="text-center u-lh38 c-button-optionSelect__radioLabel">税込</label>
              </div>
              <div class="c-button-optionSelect">
                <input type="radio" id="price_tax_included_flg0-{{$agency?->id}}" name="record_{{ $agency?->id ?? 0 }}[price_tax_included_flg]" value="0" {{(string) old('record_' . ($agency?->id ?? 0) . '.price_tax_included_flg', $agency?->price_tax_included_flg ?? 0) === '0' ? "checked":""}}>
                <label for="price_tax_included_flg0-{{$agency?->id}}" class="text-center u-lh38 c-button-optionSelect__radioLabel">税抜</label>
              </div>
              <div></div>
              <span class="u-font--md">月額固定費用</span>
              <div class="c-button-optionSelect">
                <input type="radio" id="monthly_fixed_cost_flag1-{{$agency?->id}}" name="record_{{ $agency?->id ?? 0 }}[monthly_fixed_cost_flag]" value="1"  {{old('record_' . ($agency?->id ?? 0) . '.monthly_fixed_cost_flag', $agency?->monthly_fixed_cost_flag) == 1 ? "checked":""}}>
                <label for="monthly_fixed_cost_flag1-{{$agency?->id}}" class="text-center u-lh38 c-button-optionSelect__radioLabel">支払う</label>
              </div>
              <div class="c-button-optionSelect">
                <input type="radio" id="monthly_fixed_cost_flag2-{{$agency?->id}}" name="record_{{ $agency?->id ?? 0 }}[monthly_fixed_cost_flag]" value="0" {{old('record_' . ($agency?->id ?? 0) . '.monthly_fixed_cost_flag', $agency?->monthly_fixed_cost_flag) == 0 ? "checked":""}}>
                <label for="monthly_fixed_cost_flag2-{{$agency?->id}}" class="text-center u-lh38 c-button-optionSelect__radioLabel">支払わない</label>
              </div>
              <div>
                <input type="text" name="record_{{ $agency?->id ?? 0 }}[monthly_fixed_cost]" class="u-w-auto u-mr025 u-mb0" value="{{old('monthly_fixed_cost', $agency?->monthly_fixed_cost)}}"><span class="u-font--md">円</span>
              </div>

              <span class="u-font--md">インセンティブ</span>
              <div class="c-button-optionSelect">
                <input type="radio" id="incentive_flag1-{{$agency?->id}}" name="record_{{ $agency?->id ?? 0 }}[incentive_flag]" value="1" {{old('record_' . ($agency?->id ?? 0) . '.incentive_flag', $agency?->incentive_flag) == 1 ? "checked":""}}>
                <label for="incentive_flag1-{{$agency?->id}}" class="text-center u-lh38 u-w120 c-button-optionSelect__radioLabel">支払う</label>
              </div>
              <div class="c-button-optionSelect">
                <input type="radio" id="incentive_flag2-{{$agency?->id}}" name="record_{{ $agency?->id ?? 0 }}[incentive_flag]" value="0" {{old('record_' . ($agency?->id ?? 0) . '.incentive_flag', $agency?->incentive_flag) == 0 ? "checked":""}}>
                <label for="incentive_flag2-{{$agency?->id}}" class="text-center u-lh38 u-w120 c-button-optionSelect__radioLabel">支払わない</label>
              </div>
              <div>
                <input type="text" name="record_{{ $agency?->id ?? 0 }}[incentive]" class="u-w-auto u-mr025 u-mb0" value="{{old('record_' . ($agency?->id ?? 0) . '.incentive', $agency?->incentive)}}"><span class="u-font--md">%</span>
              </div>
          </div>

          <div class="l-grid__agency--bottom">
            <div>
              <label for="banner_comment_set" class="u-font--md">バナーコメントの設定</label>
              <input type="text" name="record_{{ $agency?->id ?? 0 }}[banner_comment_set]" id="banner_comment_set" value="{{old('record_' . ($agency?->id ?? 0) . '.banner_comment_set', $agency?->banner_comment_set)}}">
              <label for="title_set" class="u-font--md">タイトルの設定</label>
              <input type="text" name="record_{{ $agency?->id ?? 0 }}[title_set]" id="title_set" class="u-mb0" value="{{old('record_' . ($agency?->id ?? 0) . '.title_set', $agency?->title_set)}}">
            </div>
            <div class="l-flex--column">
              <label for="logo" class="u-font--md">ロゴ画像の登録</label>
              <div class="c-form-input__upload-image u-mb025 p-master-agency-setting__upload-image l-position__upload">
                <img id="logoImageDisplay{{$agency?->id}}"
                  @if (!$agency || !$agency->logo_url)
                    style="display:none; max-width:100px;"
                  @else
                    style="max-width:100px;"
                  @endif
                  src="{{$agency?->logo_url}}"
                >
              </div>
              <button type="button" class="c-button-file u-font--md" id="logoUploadButton{{$agency?->id}}">アップロード</button>
              <input type="file" id="logoFileInput{{$agency?->id}}" name="record_{{ $agency?->id ?? 0 }}[logo_image]" accept="image/*" style="display: none;" value="{{old('record_' . ($agency?->id ?? 0) . '.logo_image')}}">
            </div>
            <div class="l-flex--column">
              <label for="campaign" class="u-font-nowrap u-font--md">キャンペーン画像の登録</label>
              <div class="c-form-input__upload-image u-mb025 p-master-agency-setting__upload-image l-position__upload">
                <img id="campaignImageDisplay{{$agency?->id}}"
                  @if (!$agency || !$agency->campaign_image_url)
                    style="display:none;"
                  @endif
                  src="{{$agency?->campaign_image_url}}"
                >
              </div>
              <button type="button" class="c-button-file u-font--md" id="campaignUploadButton{{$agency?->id}}">アップロード</button>
              <input type="file" id="campaignFileInput{{$agency?->id}}" name="record_{{ $agency?->id ?? 0 }}[campaign_image]" accept="image/*" style="display: none;" value="{{old('record_' . ($agency?->id ?? 0) . '.campaign_image')}}">
            </div>
          </div>

          <!-- 代理店用予約フォームの設定 -->
          @php($rk = 'record_' . ($agency?->id ?? 0))
          @php($aid = $agency?->id ?? 'new')
          <div class="c-title__modal--lv3 u-mt2">代理店用予約フォーム</div>
          <div class="p-agency-form-setting">
            <div class="p-agency-form-setting__row">
              <span class="u-font--md">予約フォーム</span>
              <div class="l-flex" style="gap: 8px;">
                <div class="c-button-optionSelect">
                  <input type="radio" id="reserve_form_flg1-{{$aid}}" name="{{$rk}}[reserve_form_flg]" value="1" {{ old($rk . '.reserve_form_flg', $agency?->reserve_form_flg ?? 0) == 1 ? 'checked' : '' }}>
                  <label for="reserve_form_flg1-{{$aid}}" class="text-center u-lh38 u-w120 c-button-optionSelect__radioLabel">使用する</label>
                </div>
                <div class="c-button-optionSelect">
                  <input type="radio" id="reserve_form_flg0-{{$aid}}" name="{{$rk}}[reserve_form_flg]" value="0" {{ old($rk . '.reserve_form_flg', $agency?->reserve_form_flg ?? 0) == 0 ? 'checked' : '' }}>
                  <label for="reserve_form_flg0-{{$aid}}" class="text-center u-lh38 u-w120 c-button-optionSelect__radioLabel">使用しない</label>
                </div>
              </div>
            </div>
            <div class="p-agency-form-setting__row">
              <span class="u-font--md">受付事業所</span>
              <div class="l-flex" style="gap: 8px;">
                <div class="c-button-optionSelect">
                  <input type="radio" id="premier_flg0-{{$aid}}" name="{{$rk}}[premier_flg]" value="0" {{ old($rk . '.premier_flg', $agency?->premier_flg ?? 0) == 0 ? 'checked' : '' }}>
                  <label for="premier_flg0-{{$aid}}" class="text-center u-lh38 u-w120 c-button-optionSelect__radioLabel">成田店</label>
                </div>
                <div class="c-button-optionSelect">
                  <input type="radio" id="premier_flg1-{{$aid}}" name="{{$rk}}[premier_flg]" value="1" {{ old($rk . '.premier_flg', $agency?->premier_flg ?? 0) == 1 ? 'checked' : '' }}>
                  <label for="premier_flg1-{{$aid}}" class="text-center u-lh38 u-w120 c-button-optionSelect__radioLabel">プレミア</label>
                </div>
              </div>
              <span class="u-font--sm" style="color:#555;">プレミアにすると、予約フォームのロゴの下に「{{ \App\Models\Agency::PREMIER_RECEPTION_NAME }} 予約受付」と表示し、SOCへは事業所ID 5（プレミア）で送ります。予約データ・管理画面は成田店のままです。</span>
            </div>
            @if ($agency?->code)
              <p class="p-agency-form-setting__url">予約フォームのURL：{{ url('/agency/reserves/entry_date') }}?corp={{ $agency->code }}</p>
            @else
              <p class="p-agency-form-setting__url">予約フォームのURLは「…/agency/reserves/entry_date?corp=代理店コード」です。使用する場合は代理店コードを入力してください。</p>
            @endif
            <div class="p-agency-form-setting__grid">
              <div>
                <label for="reception_name-{{$aid}}" class="u-font--md">受付店舗名（空なら受付事業所に合わせて自動。表示名を変えたいときだけ入力）</label>
                <input type="text" id="reception_name-{{$aid}}" name="{{$rk}}[reception_name]" placeholder="{{ \App\Models\Agency::DEFAULT_RECEPTION_NAME }}／{{ \App\Models\Agency::PREMIER_RECEPTION_NAME }}" value="{{ old($rk . '.reception_name', $agency?->reception_name) }}">
              </div>
              <div></div>
            </div>
            <div class="p-agency-form-setting__row">
              <span class="u-font--md">マイレージ入力</span>
              <div class="l-flex" style="gap: 8px;">
                <div class="c-button-optionSelect">
                  <input type="radio" id="mileage_flg1-{{$aid}}" name="{{$rk}}[mileage_flg]" value="1" {{ old($rk . '.mileage_flg', $agency?->mileage_flg ?? 0) == 1 ? 'checked' : '' }}>
                  <label for="mileage_flg1-{{$aid}}" class="text-center u-lh38 u-w120 c-button-optionSelect__radioLabel">表示する</label>
                </div>
                <div class="c-button-optionSelect">
                  <input type="radio" id="mileage_flg0-{{$aid}}" name="{{$rk}}[mileage_flg]" value="0" {{ old($rk . '.mileage_flg', $agency?->mileage_flg ?? 0) == 0 ? 'checked' : '' }}>
                  <label for="mileage_flg0-{{$aid}}" class="text-center u-lh38 u-w120 c-button-optionSelect__radioLabel">表示しない</label>
                </div>
              </div>
            </div>
            <div class="p-agency-form-setting__grid p-agency-form-setting__grid--3">
              <div>
                <label for="mileage_name-{{$aid}}" class="u-font--md">項目名</label>
                <input type="text" id="mileage_name-{{$aid}}" name="{{$rk}}[mileage_name]" placeholder="例：JMBお得意様番号（7桁または9桁の半角数字）" value="{{ old($rk . '.mileage_name', $agency?->mileage_name) }}">
              </div>
              <div>
                <label for="mileage_memo_prefix-{{$aid}}" class="u-font--md">予約メモの接頭辞</label>
                <input type="text" id="mileage_memo_prefix-{{$aid}}" name="{{$rk}}[mileage_memo_prefix]" placeholder="例：JAL（→ JAL:123456789）" value="{{ old($rk . '.mileage_memo_prefix', $agency?->mileage_memo_prefix) }}">
              </div>
              <div>
                <label for="mileage_maxlen-{{$aid}}" class="u-font--md">番号の最大桁数</label>
                <input type="text" id="mileage_maxlen-{{$aid}}" name="{{$rk}}[mileage_maxlen]" placeholder="例：9" value="{{ old($rk . '.mileage_maxlen', $agency?->mileage_maxlen) }}">
              </div>
            </div>
            <div class="p-agency-form-setting__row">
              <span class="u-font--md">ローマ字表記のお名前</span>
              <div class="l-flex" style="gap: 8px;">
                <div class="c-button-optionSelect">
                  <input type="radio" id="mileage_roman_flg1-{{$aid}}" name="{{$rk}}[mileage_roman_flg]" value="1" {{ old($rk . '.mileage_roman_flg', $agency?->mileage_roman_flg ?? 0) == 1 ? 'checked' : '' }}>
                  <label for="mileage_roman_flg1-{{$aid}}" class="text-center u-lh38 u-w120 c-button-optionSelect__radioLabel">入力させる</label>
                </div>
                <div class="c-button-optionSelect">
                  <input type="radio" id="mileage_roman_flg0-{{$aid}}" name="{{$rk}}[mileage_roman_flg]" value="0" {{ old($rk . '.mileage_roman_flg', $agency?->mileage_roman_flg ?? 0) == 0 ? 'checked' : '' }}>
                  <label for="mileage_roman_flg0-{{$aid}}" class="text-center u-lh38 u-w120 c-button-optionSelect__radioLabel">なし</label>
                </div>
              </div>
            </div>
            <div class="p-agency-form-setting__grid">
              <div>
                <label for="mileage_digits-{{$aid}}" class="u-font--md">番号の桁数（数字のみ。カンマ区切りで複数可）</label>
                <input type="text" id="mileage_digits-{{$aid}}" name="{{$rk}}[mileage_digits]" placeholder="例：7,9（空なら英数字で最大桁数まで）" value="{{ old($rk . '.mileage_digits', $agency?->mileage_digits) }}">
              </div>
              <div></div>
            </div>
            <div>
              <label for="mileage_note-{{$aid}}" class="u-font--md">注意書き（入力欄の上に表示）</label>
              <input type="text" id="mileage_note-{{$aid}}" name="{{$rk}}[mileage_note]" class="u-w-full-wide" placeholder="例：オンライン予約ボーナスマイルをご希望の場合は、JMBお得意様番号とローマ字表記のお名前を必ずご入力ください。" value="{{ old($rk . '.mileage_note', $agency?->mileage_note) }}">
            </div>
          </div>
        </div><!-- ./left -->

        <!-- 登録ボタン -->
        <div class="l-flex--center l-grid--gap1 u-mt2 u-mb2 c-button__csv--upload">
          <!-- <button type="submit" class="c-button__submit--dark-gray">新規保存</button> -->
          <button type="submit" id="modal_{{$mode}}_{{$agency?->id}}" class="c-button__submit">保存</button>
          <!-- CSVダウンロードボタンは新規登録の場合非表示 -->
          @if ($mode == 'edit')
            <a href="{{route('manage.master.agencies.download', [$agency->id])}}" download="" class="c-button__submit--dark-gray" style="text-decoration: none;">CSVダウンロード</a>
          @endif
        </div>
      </form>
    </div><!-- ./l-modal__content -->

    <!-- データ削除ボタン -->
    @if ($mode == 'edit')
      <form id="delete_{{$agency->id}}_form" action="{{route('manage.master.agencies.destroy', [$agency->id])}}" method="post">
        @csrf
        @method('DELETE')
      </form>
      <div class="l-modal__trashButton" onclick="deleteAgency({{$agency->id}})">
        <img src="{{asset('images/svg/trash.svg')}}" alt="ゴミ箱" width="100%" class="l-modal--trashButton">
      </div>
    @endif
  </div><!-- ./l-modal inner -->
  <!-- 閉じる・追加ボタン -->
</div>
