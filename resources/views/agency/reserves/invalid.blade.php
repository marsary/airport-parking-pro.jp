<!doctype html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex">
  <title>予約受付</title>
  <link href="{{ asset('css/style.css') }}" rel="stylesheet">
  <style>
    body { font-family: sans-serif; }
    .p-agency-invalid { max-width: 560px; margin: 80px auto; padding: 0 20px; text-align: center; line-height: 1.8; }
    .p-agency-invalid h1 { font-size: 20px; margin-bottom: 16px; }
    .p-agency-invalid__contact { margin-top: 24px; }
  </style>
</head>
<body>
  <div class="p-agency-invalid">
    @if (($reason ?? 'no_agency') === 'unknown_agency')
      <h1>指定された代理店では予約を受け付けていません</h1>
      <p>URLが正しいかご確認ください。</p>
    @else
      <h1>代理店が指定されていません</h1>
      <p>ご利用の代理店から案内されたURLから、予約を開始してください。<br>入力の途中で長時間たった場合も、お手数ですが最初のURLからやり直してください。</p>
    @endif
    <p class="p-agency-invalid__contact">ご不明な点はサン予約センターまでお問い合わせください。<br>TEL.0476-33-1123［受付時間］9:00〜18:00</p>
  </div>
</body>
</html>
