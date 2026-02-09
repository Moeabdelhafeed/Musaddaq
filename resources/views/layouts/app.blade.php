<!DOCTYPE html>
<html lang="{{ session('locale') ?? config('app.locale') }}" dir="{{ session('locale') == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>
    @vite('resources/css/app.css')
    
    @yield('head')
</head>
<body>
    <x-navbar-component />
    <div class="ps-16">
        @yield('content')

    </div>
    

    <script>
        @yield('scripts')
    </script>
    
</body>
</html>
