<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">



    <link rel="icon" href="img/icon.png">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}" >
    <link rel="stylesheet" type="text/css" href="{{ asset('css/sidebar.css') }}" >  

    <script src="https://kit.fontawesome.com/c0adbb8084.js" crossorigin="anonymous"></script>
    
</head>
<body>
    <div id="app">

        @include('layouts.includes.nav')
        

        <main class="py-4">
            @yield('content')
        </main>


        @include('layouts.includes.footer')
    </div>




    <script src="{{ asset('js/main.js')}}"></script>
    <script src="{{ asset('js/sidebar.js')}}"></script>
</body>
</html>