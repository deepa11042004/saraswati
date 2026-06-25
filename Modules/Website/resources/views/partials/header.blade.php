<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="author" content="{{ config('website.name') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SITE TITLE -->
    <title>Saraswati Hospital</title>

    <!-- FAVICON AND TOUCH ICONS  -->
    <link rel="shortcut icon" href="{{ asset('website/assets/images/favicon.ico') }}" type="image/x-icon">
    <link rel="icon" href="{{ asset('website/assets/images/favicon.ico') }}" type="image/x-icon">
    <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('website/assets/images/apple-touch-icon-152x152.png') }}">
    <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('website/assets/images/apple-touch-icon-120x120.png') }}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('website/assets/images/apple-touch-icon-76x76.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('website/assets/images/apple-touch-icon.png') }}">

    <!-- GOOGLE FONTS -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Lato:400,700,900" rel="stylesheet">

    <!-- BOOTSTRAP CSS -->
    <link href="{{ asset('website/assets/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- FONT ICONS -->
    <link href="https://use.fontawesome.com/releases/v5.7.2/css/all.css"
        integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" rel="stylesheet"
        crossorigin="anonymous">
    <link href="{{ asset('website/assets/css/flaticon.css') }}" rel="stylesheet">

    <!-- PLUGINS STYLESHEET -->
    <link href="{{ asset('website/assets/css/menu.css') }}" rel="stylesheet">
    <link id="effect" href="{{ asset('website/assets/css/dropdown-effects/fade-down.css') }}" media="all" rel="stylesheet">
    <link href="{{ asset('website/assets/css/magnific-popup.css') }}" rel="stylesheet">
    <link href="{{ asset('website/assets/css/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('website/assets/css/owl.theme.default.min.css') }}" rel="stylesheet">
    <link href="{{ asset('website/assets/css/animate.css') }}" rel="stylesheet">
    <link href="{{ asset('website/assets/css/jquery.datetimepicker.min.css') }}" rel="stylesheet">

    <!-- TEMPLATE CSS -->
    <link href="{{ asset('website/assets/css/style.css') }}" rel="stylesheet">

    <!-- RESPONSIVE CSS -->
    <link href="{{ asset('website/assets/css/responsive.css') }}" rel="stylesheet">

</head>

<body>
    <!-- PRELOADER SPINNER -->
    <div id="loader-wrapper">
        <div id="loader">
            <div class="loader-inner"></div>
        </div>
    </div>

    <!-- PAGE CONTENT -->
    <div id="page" class="page">

        <!-- HEADER -->
        <header id="header-2" class="header">
            <!-- MOBILE HEADER -->
            <div class="wsmobileheader clearfix">
                <a id="wsnavtoggle" class="wsanimated-arrow"><span></span></a>
                <span class="smllogo">
                    <img src="{{ asset('website/assets/images/logo.jpg') }}" alt="{{ config('website.name') }}" height="40">
                </span>
                <a href="tel:{{ config('website.phone_link') }}" class="callusbtn"><i class="fas fa-phone"></i></a>
            </div>

            <!-- HEADER WIDGETS -->
            <div class="hero-widget clearfix">
                <div class="container">
                    <div class="row d-flex align-items-center">

                        <!-- LOGO IMAGE -->
                        <div class="col-md-4 col-xl-3">
                            <div class="desktoplogo"><a href="{{ route('website.home') }}">
                                    <img src="{{ asset('website/assets/images/logo.jpg') }}" alt="{{ config('website.name') }}" height="40">
                                </a></div>
                        </div>

                        <!-- WIDGETS -->
                        <div class="col-md-8 col-xl-9">
                            <div class="row justify-content-end">
                                <!-- Working Hours Widget -->
                                <div class="col-md-auto col-auto" style="margin-right: 30px;">
                                    <div class="header-widget icon-xs">
                                        <span class="flaticon-092-clock blue-color"></span>
                                        <div class="header-widget-txt">
                                            <p class="txt-400 text-nowrap">{{ config('website.hours_weekday') }}</p>
                                            <p class="black-color text-nowrap">{{ config('website.hours_weekend') }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Location Widget -->
                                <div class="col-md-auto col-auto">
                                    <div class="header-widget icon-xs">
                                        <span class="flaticon-021-hospital-9 blue-color"></span>
                                        <div class="header-widget-txt">
                                            <p class="txt-400 text-nowrap">{{ config('website.address_1') }}</p>
                                            <p class="black-color">{{ config('website.address_2') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> <!-- END WIDGETS -->
                    </div>
                </div>
            </div> <!-- END HEADER WIDGETS -->

            <!-- NAVIGATION MENU -->
            <div class="wsmainfull menu clearfix">
                <div class="wsmainwp clearfix">
                    <!-- LOGO IMAGE -->
                    <div class="desktoplogo"><a href="{{ route('website.home') }}">
                            <img src="{{ asset('website/assets/images/logo.jpg') }}" alt="{{ config('website.name') }}" height="40">
                        </a></div>

                    <!-- MAIN MENU -->
                    <nav class="wsmenu clearfix">
                        <ul class="wsmenu-list" style="gap: 4px;">
                            <!-- PAGES -->
                            <li class="nl-simple" aria-haspopup="true" style="padding: 0 4px;"><a href="{{ route('website.home') }}">Home</a></li>
                            <li class="nl-simple" aria-haspopup="true" style="padding: 0 4px;"><a href="{{ route('website.about') }}">About Us</a></li>
                            <li class="nl-simple" aria-haspopup="true" style="padding: 0 4px;"><a href="{{ route('website.services') }}">Services</a></li>
                            <li class="nl-simple" aria-haspopup="true" style="padding: 0 4px;"><a href="{{ route('website.doctors') }}">Doctors</a></li>
                            <li class="nl-simple" aria-haspopup="true" style="padding: 0 4px;"><a href="{{ route('website.lab') }}">Lab</a></li>
                            <li class="nl-simple" aria-haspopup="true" style="padding: 0 4px;"><a href="{{ route('website.pharmacy') }}">Pharmacy</a></li>
                            <li class="nl-simple" aria-haspopup="true" style="padding: 0 4px;"><a href="{{ route('website.gallery') }}">Gallery</a></li>
                            <li class="nl-simple" aria-haspopup="true" style="padding: 0 4px;"><a href="{{ route('website.contact') }}">Contact Us</a></li>
                            <!-- HIDDEN NAVIGATION MENU BUTTON -->
                            <li class="nl-simple header-btn" aria-haspopup="true"><a class="blue-hover"
                                    href="{{ route('website.appointment') }}">Make an Appointment</a></li>
                        </ul>
                    </nav> <!-- END MAIN MENU -->

                    <!-- NAVIGATION MENU BUTTON -->
                    <div class="header-button">
                        <span class="nl-simple header-btn blue-hover"><a href="{{ route('website.appointment') }}">Make an
                                Appointment</a></span>
                    </div>
                </div>
            </div> <!-- END NAVIGATION MENU -->
        </header> <!-- END HEADER -->