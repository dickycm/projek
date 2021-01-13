<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('includes.auth.meta')

        <title>@yield('title') | Schoolmedia - CMS Center</title>

        <!-- Favicon -->
        <link rel="apple-touch-icon" href="{{ asset('/back-design/assets/img/client/apple-touch-icon.png') }}">
        <link rel="shortcut icon" type="image/x-icon" href="{{ asset('/back-design/assets/img/client/favicon.ico') }}">

        <!-- Font -->
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">

        @stack('before-style')
        <!-- style -->
        @include('includes.auth.style')

        @stack('after-style')

    </head>
    <body class="d-flex align-items-center min-h-100">

        @include('sweetalert::alert')
            @yield('content')
            
        @stack('before-script')
        
        <!-- script -->
        @include('includes.auth.script')
        
        @stack('after-script')

    </body>
</html>
