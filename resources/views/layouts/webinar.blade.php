<!DOCTYPE HTML>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="UTF-8">
    <title>Accounts | Finance | Taxation | Courses | Training Institute</title>
    <meta name="title" content="Accounts | Finance | Taxation | Courses | Training Institute">
    <meta name="description" content="Accounts | GST | Tally | SAP | Learn accounts, finance, taxation, and banking job guarantee courses" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Css -->
    <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}">
    <link href="{{ url('assets/css/owl.carousel.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/fontawesome-all.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/flaticon.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/meanmenu.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/video.min.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/lightbox.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/progess.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/animate.min.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/responsive.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/colors/color-7.css') }}" rel="alternate stylesheet" type="text/css" title="color-7"> 
    <style>
        .banner-pagelanding {
            background-size: cover;
            background-position: center;
            padding-bottom: 32px;
            padding-top: 125px;
            position: relative;
        }
        .banner-pagelanding h1 {
            font-size: 47px;
            font-weight: 700;
            color: #fff;
        }
        .banner-pagelanding::after {
            content: '';
            width: 100%;
            height: 100%;
            position: relative;
            left: 0;
            top: 0;
            background: none;
        }
        .countdown-wrapper {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            padding: 20px;
            max-width: 800px;
            width: 100%;
        }
        .event-info {
            grid-column: span 4;
            text-align: center;
            color: #ffffff;
            margin-top: 15px;
            font-size: 1.2rem;
            opacity: 0.9;
        }
        .count-box {
            border-radius: 12px;
            border: 2px solid #fff;
            padding: 9px 10px;
            text-align: center;
            color: #fff;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
        }
        .blink-text {
            animation: softBlink 1s infinite;
        }
        .webinar-content {
            background: #fff;
            padding: 30px;
            border-radius: 20px;
        }
        .webinar-content h2 {
            color: #333;
            font-weight: 800;
        }
    </style>
    @yield('style')
</head>

<body>
    
    @include('layouts.header')
    @yield('content')
    @include('layouts.footer')
    
    
    
</body>

</html>