<!DOCTYPE html>
<html lang="{{ session('locale') ?? config('app.locale') }}" dir="{{ session('locale') == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    @vite('resources/css/app.css')
</head>
<body class="relative">
    <img src="{{ asset('images/brand/wave.png') }}" alt="bg" class="absolute right-0 bottom-0 w-[300px] object-cover">
    <img src="{{ asset('images/brand/wave.png') }}" alt="bg" class="absolute rotate-180 left-0 top-0 w-[300px] object-cover">
    @yield('content')
</body>
</html>
