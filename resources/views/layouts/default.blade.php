<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
    <head>
        @include('includes.backsite.meta')

        <title>@yield('title') | Schoolmedia - CMS Center</title>

        <!-- Favicon -->
        <link rel="apple-touch-icon" href="{{ asset('/back-design/assets/img/client/apple-touch-icon.png') }}">
        <link rel="shortcut icon" type="image/x-icon" href="{{ asset('/back-design/assets/img/client/favicon.ico') }}">

        <!-- Font -->
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
        <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>


        @stack('before-style')
        <!-- style -->
        @include('includes.backsite.style')

        @stack('after-style')

    </head>
    <body class="bg-light">
        
        @include('sweetalert::alert')
        @include('includes.backsite.header')
            @yield('content')
        @include('includes.backsite.footer')
        
        @stack('before-script')
        
        <!-- script -->
        @include('includes.backsite.script')
        
        @stack('after-script')

    </body>

    <script type="text/javascript" src="//code.jquery.com/jquery-1.11.0.min.js"></script>
        <script type="text/javascript" src="//code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
</html>