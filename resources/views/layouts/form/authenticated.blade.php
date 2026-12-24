<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="UTF-8">
    @include('include.form.gtm.head')
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @if (isset($formAgency))
    <title>{{ $formAgency->form_display_name }}｜{{ $formAgency->form_reception_name }} 予約受付</title>
    <meta name="robots" content="noindex">
    @else
    <title>成田空港駐車場 サンパーキング成田店</title>
    @endif

    <!-- description -->
    <meta name="description" content="" />
    <!-- favicon -->
    <link rel="icon" href="" type="image/svg+xml">

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    {{--  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@300;400;500;600;700&display=swap" rel="preload" as="style" />
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@300;400;500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'" />  --}}
<!--test-->
    <!-- 電卓で使用 -->
    {{--  <link href="https://fonts.googleapis.com/css?family=Reem+Kufi" rel="stylesheet">  --}}

    <!-- css -->
    <link href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}" rel="stylesheet">
    <link href="{{ asset('css/form/style.css') }}" rel="stylesheet">
    <!-- web slides -->
    <!-- CSS WebSlides -->
    <!-- <link rel="stylesheet" type='text/css' media='all' href="/css/webslides.css"> -->
    <!-- Optional - CSS SVG Icons (Font Awesome) -->
    <link rel="stylesheet" type='text/css' media='all' href="{{ asset('css/svg-icons.css') }}">
    <link rel="stylesheet" type='text/css' href="{{ asset('css/app.css') }}">
    @stack('css')
    @if (isset($formAgency))
    @endif

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- base path -->
    <input type="hidden" value="{{url('/')}}" id="base_path" name="base_path">

    <!-- js -->
    <script src="{{ asset('js/request.js') }}" defer></script>
    <script src="{{ asset('js/luxon.min.js') }}" defer></script>
    <script src="{{ asset('js/global.js') }}" defer></script>
  </head>
  <body>
    @include('include.form.gtm.body')
    @include('include.form.header')
    @yield('content')
    @include('include.form.footer')
    @stack('scripts')
  </body>
</html>
