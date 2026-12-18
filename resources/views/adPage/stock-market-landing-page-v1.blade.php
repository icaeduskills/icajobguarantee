<!DOCTYPE HTML>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <title>
        {{ isset($contentMain->title) ? $contentMain->title : 'Accounts | Finance | Taxation | Courses | Training Institute' }}
    </title>
    <meta name="description" content="{{ isset($contentMain->meta_description) ? $contentMain->meta_description : '' }}" />
    <link rel="canonical" href="{{url()->current()}}" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="title" content="{{ isset($contentMain->title) ? $contentMain->title : '' }}">
    <meta name="robots" content="{{ isset($contentMain->robots) ? $contentMain->robots : '' }}" />
    <meta name="google-site-verification" content="_Is7-guFC312LQs0E9yYfc90B7NW6Dx--HQZrLtBeLs" />
    <meta property="og:locale" content="en_US" />
    <meta property="og:site_name" content="ICA Edu Skills" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="{{ isset($contentMain->title) ? $contentMain->title : '' }}" />
    <meta property="og:description"
        content="{{ isset($contentMain->meta_description) ? $contentMain->meta_description : '' }}" />
    <meta property="og:url" content="https://www.icajobguarantee.com/" />
    <meta property="og:image" content="https://www.facebook.com/ICAJobguarantee" />
    <meta property="og:image:secure_url" content="https://www.facebook.com/ICAJobguarantee" />
    <meta property="og:video" content="https://www.youtube.com/channel/UC6WWqdZzUMAsZqTQHRyEj_A" />
    <meta property="og:video:secure_url" content="https://www.youtube.com/channel/UC6WWqdZzUMAsZqTQHRyEj_A" />
    <meta name="twitter:card" content="summary" />
    <meta name="twitter:site" content="@IcaSkills" />
    <meta name="twitter:title" content="{{ isset($contentMain->title) ? $contentMain->title : '' }}" />
    <meta name="twitter:description"
        content="{{ isset($contentMain->meta_description) ? $contentMain->meta_description : '' }}" />
    <meta name="twitter:creator" content="@IcaSkills" />
    <meta name="twitter:image" content="" />
    <meta name="twitter:label1" content="Written by" />
    <meta name="twitter:data1" content="ica-admin" />
    <meta name="twitter:label2" content="Est. reading time" />
    <meta name="twitter:data2" content="1 minute" />
    <!-- Css -->
    <link href="https://www.icajobguarantee.com/assets/css/fontawesome-all.css" rel="stylesheet">
    <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet" />
    <link href="{{ url('assets/css/owl.carousel.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/meanmenu.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/progess.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/animate.min.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/ads.css') }}" rel="stylesheet">
    <link href="{{ url('assets/frontend/stock-market-courses-v1/css/main.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet" />
    <link href="{{ url('assets/css/responsive.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/colors/color-7.css') }}" rel="alternate stylesheet" type="text/css" title="color-7">
    @yield('style')

    <!-- Google Tag Manager -->

    <script>(function (w, d, s, l, i) {
            w[l] = w[l] || []; w[l].push({
                'gtm.start':
                    new Date().getTime(), event: 'gtm.js'
            }); var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : ''; j.async = true; j.src =
                    'https://www.googletagmanager.com/gtm.js?id=' + i + dl; f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-MS3B79K');</script>
    <!-- End Google Tag Manager -->
</head>


<nav class="navbar">
    <div class="navbar-container container">
        <input type="checkbox" id="menu-toggle">

        <div class="hamburger-lines">
            <span class="line line1"></span>
            <span class="line line2"></span>
            <span class="line line3"></span>
        </div>

        <a href="#" class="logo">
            <img src="/assets/frontend/stock-market-courses-v1/images/logo.png" alt="Logo">
        </a>

        <ul class="menu-items">
            <li><a href="#home">Home</a></li>
            <li><a href="#courses">Courses</a></li>
            <li><a href="#trainers">Trainers</a></li>
            <li><a href="#testimonials">Testimonials</a></li>
            <li><a href="#gallery">Gallery</a></li>
            <li><a href="#faq">FAQs</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </div>
</nav>




<div class="dfm-main-banner"
    style="background-image: url('/assets/frontend/stock-market-courses-v1/images/banner-bg.webp');" id="home">
    <img src="/assets/frontend/stock-market-courses-v1/images/wave.svg" alt="" class="banner-obj-1">
    <!-- <img src="/assets/frontend/stock-market-courses-v1/images/calculator.svg" alt="" class="banner-obj-2">
      <img src="/assets/frontend/stock-market-courses-v1/images/balance-2.svg" alt="" class="banner-obj-3"> -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="mb-4">Trade Like a Pro. Trade with Discipline.</h1>
                <h2 class="h2 text-white">A Premium 5-Course Program by NISM-Certified Industry Experts</h2>

                <div class="review-section mt-3">
                    <div class="review-bar mb-2">
                        <i class="fa fa-star text-warning"></i>
                        <i class="fa fa-star text-warning"></i>
                        <i class="fa fa-star text-warning"></i>
                        <i class="fa fa-star text-warning"></i>
                        <i class="fa fa-star text-warning"></i>
                        <h6 class="text-white d-inline me-3">4.8 from 7447 Google Reviews</h6>
                    </div>
                </div>

                <div class="challenges-box">
                    <h3>Are you facing challenges in</h3>
                    <div class="facing-challenges-bar">
                        <h4 class="facing-challenges-text"></h4>
                        <div class="typing-source">
                            <p>Picking up the right stock for intraday and swing trading?</p>
                            <p>Analysing Open interest, Option Chain, and Put Call Ratio?</p>
                            <p>Deciding entry point, exit point, and stop loss for a trade?</p>
                            <p>Analyzing global macro trends for actionable insights?</p>
                        </div>
                    </div>
                </div>

                <p class="text-white mb-2 mt-5 h5">You are not alone; many people encounter similar challenges.</p>

                <p>Over the past eight years, we have trained numerous aspiring students, working professionals,
                    self-employed individuals, and housewives to achieve financial stability.</p>
                <!-- <a href="#" class="btn dfm-btn-1 mb-5">Enroll Now<i class="ri-arrow-right-up-line"></i></a> -->
                <!-- <a href="#banner-form" class="btn dfm-btn-2 mb-5 text-white">Take a FREE Demo Class<i class="ri-arrow-right-up-line"></i></a> -->
            </div>

            <div class="col-xl-4 my-4 text-center">
                <div class="highlighted-content-wrapper text-center" id="banner-form">
                    <div class="ad_banner_form_wrapeer" style="background: #e9e9e9!important;">
                        <div class="register-fomr-title text-center">
                            <div class="register-fomr-title text-center">
                                <h4 class="bold-font mb-5" style="color: #00030E!important;"><span>Upcoming</span> Class
                                    Schedule</h4>
                            </div>
                        </div>
                        <div class="register-form-area text-left">
                            <form id="banner_lead_capture_form" class="lead_form" action="{{ url('capture-lead') }}"
                                method="POST" enctype="multipart/form-data">
                                <div class="form_process">
                                    <div class="lead_steps step1 active">
                                        @include('common.leadCaptureFormField')
                                        <div class="form-group disclaimer text-left">
                                            <p style="margin:0; color: #282020; font-size: 12px;">
                                                <input
                                                    style="margin-left: 0;width: auto;vertical-align: middle;height: auto;"
                                                    type="checkbox" class="" checked=""> I agree to receive updates on
                                                <i class="fa fa-whatsapp" style="color: green;"></i> whatsapp.
                                            </p>
                                            <p style="color: #282020; font-size: 12px;">
                                                <input
                                                    style="margin-left: 0;width: auto;vertical-align: middle;height: auto;"
                                                    type="checkbox" class="" checked=""> I agree to <a
                                                    href="/privacy-policy" target="_blank">Privacy Policy</a> &amp;
                                                overriding DNC/NDNC request for Call/SMS.
                                            </p>
                                        </div>
                                    </div>
                                    @include('common.leadCaptureFormOtpField')
                                </div>
                                <div class="form_success" style="display:none">
                                    <div class="form-success-content">
                                        <span class="success-icon"> <i class="fas fa-check"></i> </span>
                                        <h4> Thank You! Your Application Submitted Successfully </h4>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>




        </div>
    </div>
</div>

<div class="dfm-section-feature" id="features">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6 my-2">
                <div class="feature-box">
                    <h4>Students</h4>
                    <p>7447</p>
                    <img src="/assets/frontend/stock-market-courses/images/page-icon2.svg" alt="" class="feature-icon">
                </div>
            </div>
            <div class="col-lg-3 col-md-6 my-2">
                <div class="feature-box">
                    <h4>Classes</h4>
                    <p>Offline | Online</p>
                    <img src="/assets/frontend/stock-market-courses/images/page-icon2.svg" alt="" class="feature-icon">
                </div>
            </div>
            <div class="col-lg-3 col-md-6 my-2">
                <div class="feature-box">
                    <h4>Trading</h4>
                    <p>Simulation</p>
                    <img src="/assets/frontend/stock-market-courses/images/page-icon2.svg" alt="" class="feature-icon">
                </div>
            </div>
            <div class="col-lg-3 col-md-6 my-2">
                <div class="feature-box">
                    <h4>Placement</h4>
                    <p>Assistance</p>
                    <img src="/assets/frontend/stock-market-courses/images/page-icon2.svg" alt="" class="feature-icon">
                </div>
            </div>
        </div>
    </div>
</div>



<div class="section-high-accurate"
    style="background-image: url('/assets/frontend/stock-market-courses-v1/images/accurate-img.jpg');">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-12 my-3 text-center">
                <!-- <h2 class="pre-heading">Comprehensive</h2> -->
                <h3>What you will <span>learn</span></h3>
            </div>
            <div class="col-lg-4 my-2 px-2">
                <div class="accurate-box">
                    <h2>01</h2>
                    <div class="media mb-5 mt-2">
                        <img src="/assets/frontend/stock-market-courses-v1/images/basics-stock-market.png"
                            class="align-self-center mr-3" style="width: 60px;" alt="...">
                        <div class="media-body">
                            <h5 class="mt-3">Basics of the Stock Market</h5>
                        </div>
                    </div>
                    <p>Understand IPOs, Nifty/Sensex indices, and SIP math. Learn to use Demat accounts, dividends, and
                        limit orders to build long-term wealth through investing.</p>
                </div>
            </div>
            <div class="col-lg-4 my-2 px-2">
                <div class="accurate-box">
                    <h2>02</h2>
                    <div class="media mb-5 mt-2">
                        <img src="/assets/frontend/stock-market-courses-v1/images/speculate.png"
                            class="align-self-center mr-3" style="width: 60px;" alt="...">
                        <div class="media-body">
                            <h5 class="mt-3">Macroeconomics</h5>
                        </div>
                    </div>
                    <p>Track GDP growth, inflation (CPI), and interest rates to predict market trends. Learn central
                        bank policies, fiscal debt, and crude oil impacts.</p>
                </div>
            </div>
            <div class="col-lg-4 my-2 px-2">
                <div class="accurate-box">
                    <h2>03</h2>
                    <div class="media mb-5 mt-2">
                        <img src="/assets/frontend/stock-market-courses-v1/images/analytic.png"
                            class="align-self-center mr-3" style="width: 60px;" alt="...">
                        <div class="media-body">
                            <h5 class="mt-3">Fundamental Analysis</h5>
                        </div>
                    </div>
                    <p>Analyze financial statements, P/E ratios, and ROE to find moats. Use intrinsic valuation and
                        management checks to invest with a margin of safety.</p>
                </div>
            </div>
            <div class="col-lg-4 my-2 px-2">
                <div class="accurate-box">
                    <h2>04</h2>
                    <div class="media mb-5 mt-2">
                        <img src="/assets/frontend/stock-market-courses-v1/images/technical-analysiss.png"
                            class="align-self-center mr-3" style="width: 60px;" alt="...">
                        <div class="media-body">
                            <h5 class="mt-3">Technical Analysis</h5>
                        </div>
                    </div>
                    <p>Learn technical analysis: candlestick patterns, RSI, and support/resistance. Use moving averages
                        and risk management to build a trading strategy.</p>
                </div>
            </div>
            <div class="col-lg-4 my-2 px-2">
                <div class="accurate-box">
                    <h2>05</h2>
                    <div class="media mb-5 mt-2">
                        <img src="/assets/frontend/stock-market-courses-v1/images/futures-options.png"
                            class="align-self-center mr-3" style="width: 60px;" alt="...">
                        <div class="media-body">
                            <h5 class="mt-3">Futures & Options</h5>
                        </div>
                    </div>
                    <p>Understand F&O, Option Greeks, and IV. Learn Bull Call Spreads, Iron Condors, and risk management
                        using SEBI frameworks to trade with confidence.</p>
                </div>
            </div>
            <div class="col-lg-12 text-center mt-5">
                <a href="#banner-form" class="btn dfm-btn-2 text-white">Download Detailed Brochure<i
                        class="ri-arrow-right-up-line"></i></a>
            </div>
        </div>
    </div>
</div>


<section class="section-curriculum" id="courses">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="text-center mb-5">
                    <h3>Popular <span>Stock Market Courses</span></h3>
                </div>
                <!-- Placeholder -->
                <div class="sticky-placeholder"></div>
                <!-- Sticky Navigation -->
                <div class="curriculum-sticky">
                    <ul class="nav nav-pills d-flex justify-content-xl-center">

                        <li class="nav-item">
                            <button class="nav-link active" data-toggle="pill" data-target="#pills-profile">
                                Technical Analysis
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-toggle="pill" data-target="#pills-4">
                                Futures & Options
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-toggle="pill" data-target="#pills-contact">
                                Fundamental Analysis
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-toggle="pill" data-target="#pills-home">
                                Basics of Stock Market
                            </button>
                        </li>
                        <li class="nav-item mr-0">
                            <button class="nav-link" data-toggle="pill" data-target="#pills-5">
                                Macroeconomics
                            </button>
                        </li>



                    </ul>
                </div>
                <!-- Content -->
                <div class="tab-content">
                    <div class="tab-pane fade" id="pills-home">
                        <div class="row justify-content-center">
                            <div class="col-lg-12 my-3 text-center">
                                <h2 class="heading">Basics of <span>Stock Market</span></h2>
                            </div>
                            <div class="col-lg-6 my-2 px-2">
                                <div class="accurate-box">
                                    <h6>1<span>st<br>Module</span></h6>
                                    <div class="media mb-4 mt-2">
                                        <img src="/assets/frontend/stock-market-courses-v1/images/module-icon.png"
                                            style="width: 60px;" class="align-self-center mr-3" alt="...">
                                        <div class="media-body">
                                            <h5 class="mt-3">Introduction to the Financial Ecosystem</h5>
                                        </div>
                                    </div>
                                    <ul>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Retail and Institutional
                                            Participants (FIIs/DIIs)</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Role of SEBI and Market
                                            Regulators</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Exchange, Depository, and Bank
                                            Settlement Systems</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Risk vs. Reward Investment
                                            Trade-offs</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 my-2 px-2">
                                <div class="accurate-box">
                                    <h6>2<span>nd<br>Module</span></h6>
                                    <div class="media mb-4 mt-2">
                                        <img src="/assets/frontend/stock-market-courses-v1/images/module-icon.png"
                                            style="width: 60px;" class="align-self-center mr-3" alt="...">
                                        <div class="media-body">
                                            <h5 class="mt-3">Primary vs. Secondary Markets</h5>
                                        </div>
                                    </div>
                                    <ul>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>IPO Process: Prospectus,
                                            Bidding, and Listing</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Rights Issues and Private
                                            Placements</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Secondary Market Liquidity and
                                            Resale</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Market Indices: Nifty 50 and
                                            Sensex</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 my-2 px-2">
                                <div class="accurate-box">
                                    <h6>3<span>rd<br>Module</span></h6>
                                    <div class="media mb-4 mt-2">
                                        <img src="/assets/frontend/stock-market-courses-v1/images/module-icon.png"
                                            style="width: 60px;" class="align-self-center mr-3" alt="...">
                                        <div class="media-body">
                                            <h5 class="mt-3">Financial Instruments</h5>
                                        </div>
                                    </div>
                                    <ul>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Equity Stocks and Debt
                                            Bonds/Debentures</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Mutual Funds and Exchange Traded
                                            Funds (ETFs)</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Hybrid and Balanced Financial
                                            Instruments</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Index Funds for Long-term
                                            Investing</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 my-2 px-2">
                                <div class="accurate-box">
                                    <h6>4<span>th <br>Module</span></h6>
                                    <div class="media mb-4 mt-2">
                                        <img src="/assets/frontend/stock-market-courses-v1/images/module-icon.png"
                                            style="width: 60px;" class="align-self-center mr-3" alt="...">
                                        <div class="media-body">
                                            <h5 class="mt-3">Corporate Actions</h5>
                                        </div>
                                    </div>
                                    <ul>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Dividend Yield and Payout
                                            Structures</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Stock Splits and Bonus Issue
                                            Mechanics</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Share Buybacks and Liquidity
                                            Impact</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Record Date and Ex-Date Logic
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 my-2 px-2">
                                <div class="accurate-box">
                                    <h6>5<span>th<br>Module</span></h6>
                                    <div class="media mb-4 mt-2">
                                        <img src="/assets/frontend/stock-market-courses-v1/images/module-icon.png"
                                            style="width: 60px;" class="align-self-center mr-3" alt="...">
                                        <div class="media-body">
                                            <h5 class="mt-3">Initial Public Offering</h5>
                                        </div>
                                    </div>
                                    <ul>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>The Basics</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Key Participants</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Pricing & Valuation</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Post Listings & Risks</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 my-2 px-2">
                                <div class="accurate-box">
                                    <h6>6<span>th<br>Module</span></h6>
                                    <div class="media mb-4 mt-2">
                                        <img src="/assets/frontend/stock-market-courses-v1/images/module-icon.png"
                                            style="width: 60px;" class="align-self-center mr-3" alt="...">
                                        <div class="media-body">
                                            <h5 class="mt-3">The Time Value of Money</h5>
                                        </div>
                                    </div>
                                    <ul>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Simple vs. Compound Interest
                                            Calculations</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Inflation and Purchasing Power
                                            Erosion</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Present Value (PV) vs. Future
                                            Value (FV)</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>The Rule of 72 and SIP
                                            Mathematics</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 my-2 px-2">
                                <div class="accurate-box">
                                    <h6>7<span>th<br>Module</span></h6>
                                    <div class="media mb-4 mt-2">
                                        <img src="/assets/frontend/stock-market-courses-v1/images/module-icon.png"
                                            style="width: 60px;" class="align-self-center mr-3" alt="...">
                                        <div class="media-body">
                                            <h5 class="mt-3">Practical "First Steps"</h5>
                                        </div>
                                    </div>
                                    <ul>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Demat and Trading Account
                                            Opening Process</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Market Orders vs. Limit Orders
                                        </li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>KYC Documentation and
                                            Requirements</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Short-term Trading vs. Long-term
                                            Investing</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade show active" id="pills-profile">
                        <div class="row justify-content-center">
                            <div class="col-lg-12 my-3 text-center">
                                <h2 class="heading">Technical <span>Analysis</span></h2>
                            </div>
                            <div class="col-lg-6 my-2 px-2">
                                <div class="accurate-box">
                                    <h6>1<span>st<br>Module</span></h6>
                                    <div class="media mb-4 mt-2">
                                        <img src="/assets/frontend/stock-market-courses-v1/images/module-icon.png"
                                            style="width: 60px;" class="align-self-center mr-3" alt="...">
                                        <div class="media-body">
                                            <h5 class="mt-3">The Building Blocks</h5>
                                        </div>
                                    </div>
                                    <ul>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Dow Theory and Price Action
                                            Philosophy</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Line, Bar, and Japanese
                                            Candlestick Charts</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Scalping, Day Trading, and Swing
                                            Timeframes</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Single and Multi-Candle Price
                                            Patterns</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 my-2 px-2">
                                <div class="accurate-box">
                                    <h6>2<span>nd<br>Module</span></h6>
                                    <div class="media mb-4 mt-2">
                                        <img src="/assets/frontend/stock-market-courses-v1/images/module-icon.png"
                                            style="width: 60px;" class="align-self-center mr-3" alt="...">
                                        <div class="media-body">
                                            <h5 class="mt-3">Market Structure & Trend</h5>
                                        </div>
                                    </div>
                                    <ul>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Trend Identification and Higher
                                            High/Low Structures</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Price Action: Horizontal Support
                                            and Resistance Levels</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Trendlines, Channels, and Role
                                            Reversal Levels</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Volume Analysis and Price
                                            Confirmation</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 my-2 px-2">
                                <div class="accurate-box">
                                    <h6>3<span>rd<br>Module</span></h6>
                                    <div class="media mb-4 mt-2">
                                        <img src="/assets/frontend/stock-market-courses-v1/images/module-icon.png"
                                            style="width: 60px;" class="align-self-center mr-3" alt="...">
                                        <div class="media-body">
                                            <h5 class="mt-3">Chart Patterns, Indicators & Tools</h5>
                                        </div>
                                    </div>
                                    <ul>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Candlesticks -
                                            Reversal,Continuation and Bilateral Chart Patterns</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Leading Indicators: RSI,
                                            Stochastics and Golden/Death Cross Signals</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Lagging Indicators: Moving
                                            Averages (SMA, EMA), MACD, BB</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Fibonacci Retracements</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 my-2 px-2">
                                <div class="accurate-box">
                                    <h6>4<span>th <br>Module</span></h6>
                                    <div class="media mb-4 mt-2">
                                        <img src="/assets/frontend/stock-market-courses-v1/images/module-icon.png"
                                            style="width: 60px;" class="align-self-center mr-3" alt="...">
                                        <div class="media-body">
                                            <h5 class="mt-3">Execution & Psychology</h5>
                                        </div>
                                    </div>
                                    <ul>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Position Sizing and
                                            Risk-to-Reward Ratios</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Fixed and Trailing Stop Loss
                                            Placement</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Confluence Trading and High
                                            Probability Setups</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Backtesting Methodology and
                                            Trading Journals</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="pills-contact">
                        <div class="row justify-content-center">
                            <div class="col-lg-12 my-3 text-center">
                                <h2 class="heading">Fundamental <span>Analysis</span></h2>
                            </div>
                            <div class="col-lg-6 my-2 px-2">
                                <div class="accurate-box">
                                    <h6>1<span>st<br>Module</span></h6>
                                    <div class="media mb-4 mt-2">
                                        <img src="/assets/frontend/stock-market-courses-v1/images/module-icon.png"
                                            style="width: 60px;" class="align-self-center mr-3" alt="...">
                                        <div class="media-body">
                                            <h5 class="mt-3">The Macro & Industry Lens</h5>
                                        </div>
                                    </div>
                                    <ul>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Economic Cycle Impact on Sectors
                                        </li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Defensive vs. Cyclical Sector
                                            Analysis</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Porter’s Five Forces and
                                            Business Moats</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Brand Power and Network Effects
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 my-2 px-2">
                                <div class="accurate-box">
                                    <h6>2<span>nd<br>Module</span></h6>
                                    <div class="media mb-4 mt-2">
                                        <img src="/assets/frontend/stock-market-courses-v1/images/module-icon.png"
                                            style="width: 60px;" class="align-self-center mr-3" alt="...">
                                        <div class="media-body">
                                            <h5 class="mt-3">Decoding Financial Statements</h5>
                                        </div>
                                    </div>
                                    <ul>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Income Statement: Revenue,
                                            EBITDA, and Net Profit</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Balance Sheet: Assets vs.
                                            Liabilities</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Cash Flow Statement and Free
                                            Cash Flow (FCF)</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Annual Reports and Notes to
                                            Accounts Analysis</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 my-2 px-2">
                                <div class="accurate-box">
                                    <h6>3<span>rd<br>Module</span></h6>
                                    <div class="media mb-4 mt-2">
                                        <img src="/assets/frontend/stock-market-courses-v1/images/module-icon.png"
                                            style="width: 60px;" class="align-self-center mr-3" alt="...">
                                        <div class="media-body">
                                            <h5 class="mt-3">Ratio Analysis</h5>
                                        </div>
                                    </div>
                                    <ul>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Profitability Ratios: ROE and
                                            ROCE</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Valuation Ratios: P/E, P/B, and
                                            EV/EBITDA</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Solvency Ratios: Debt-to-Equity
                                            and Interest Coverage</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Efficiency Ratios: Inventory
                                            Turnover and Days Sales Outstanding</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 my-2 px-2">
                                <div class="accurate-box">
                                    <h6>4<span>th <br>Module</span></h6>
                                    <div class="media mb-4 mt-2">
                                        <img src="/assets/frontend/stock-market-courses-v1/images/module-icon.png"
                                            style="width: 60px;" class="align-self-center mr-3" alt="...">
                                        <div class="media-body">
                                            <h5 class="mt-3">Valuation & The Margin of Safety</h5>
                                        </div>
                                    </div>
                                    <ul>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Intrinsic Value vs. Market Price
                                            Analysis</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Relative Valuation against Peers
                                            and Historical Averages</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Simplified Discounted Cash Flow
                                            (DCF) Modeling</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Margin of Safety and Calculation
                                            Error Protection</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 my-2 px-2">
                                <div class="accurate-box">
                                    <h6>5<span>th<br>Module</span></h6>
                                    <div class="media mb-4 mt-2">
                                        <img src="/assets/frontend/stock-market-courses-v1/images/module-icon.png"
                                            style="width: 60px;" class="align-self-center mr-3" alt="...">
                                        <div class="media-body">
                                            <h5 class="mt-3">Management & Corporate Governance</h5>
                                        </div>
                                    </div>
                                    <ul>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Capital Allocation: Dividends,
                                            Buybacks, and Reinvestment</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Promoter Shareholding and
                                            Pledged Share Patterns</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Related-Party Transactions and
                                            Integrity Checks</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Auditor Changes and Corporate
                                            Governance Standards</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="pills-4">
                        <div class="row justify-content-center">
                            <div class="col-lg-12 my-3 text-center">
                                <h2 class="heading">Futures <span>& Options</span></h2>
                            </div>
                            <div class="col-lg-6 my-2 px-2">
                                <div class="accurate-box">
                                    <h6>1<span>st<br>Module</span></h6>
                                    <div class="media mb-4 mt-2">
                                        <img src="/assets/frontend/stock-market-courses-v1/images/module-icon.png"
                                            style="width: 60px;" class="align-self-center mr-3" alt="...">
                                        <div class="media-body">
                                            <h5 class="mt-3">Foundations of Derivatives</h5>
                                        </div>
                                    </div>
                                    <ul>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Futures vs. Forwards Contract
                                            Mechanics</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Call and Put Option Anatomy</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Market Order Book and
                                            Specifications</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>In-the-Money and
                                            Out-of-the-Money Analysis</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 my-2 px-2">
                                <div class="accurate-box">
                                    <h6>2<span>nd<br>Module</span></h6>
                                    <div class="media mb-4 mt-2">
                                        <img src="/assets/frontend/stock-market-courses-v1/images/module-icon.png"
                                            style="width: 60px;" class="align-self-center mr-3" alt="...">
                                        <div class="media-body">
                                            <h5 class="mt-3">The "Greeks" & Pricing Dynamics</h5>
                                        </div>
                                    </div>
                                    <ul>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Black-Scholes Model Pricing
                                            Components</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Delta, Gamma, Theta, and Vega
                                        </li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Historical vs. Implied
                                            Volatility (IV)</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Time Decay and Volatility
                                            Sensitivity</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 my-2 px-2">
                                <div class="accurate-box">
                                    <h6>3<span>rd<br>Module</span></h6>
                                    <div class="media mb-4 mt-2">
                                        <img src="/assets/frontend/stock-market-courses-v1/images/module-icon.png"
                                            style="width: 60px;" class="align-self-center mr-3" alt="...">
                                        <div class="media-body">
                                            <h5 class="mt-3">Trading Strategies</h5>
                                        </div>
                                    </div>
                                    <ul>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Bull Call and Bear Put Spreads
                                        </li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Income Generation via Covered
                                            Calls</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Straddles, Strangles, and Iron
                                            Condors</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Index Futures for Portfolio
                                            Hedging</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 my-2 px-2">
                                <div class="accurate-box">
                                    <h6>4<span>th <br>Module</span></h6>
                                    <div class="media mb-4 mt-2">
                                        <img src="/assets/frontend/stock-market-courses-v1/images/module-icon.png"
                                            style="width: 60px;" class="align-self-center mr-3" alt="...">
                                        <div class="media-body">
                                            <h5 class="mt-3">Risk Management & Modern Trading</h5>
                                        </div>
                                    </div>
                                    <ul>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Value at Risk (VaR) and Position
                                            Sizing</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>2026 SEBI Unified Margin
                                            Frameworks</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Algorithmic Strategy Builders
                                            and Backtesting</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Live Market Portfolio Simulation
                                            Project</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="pills-5">
                        <div class="row justify-content-center">
                            <div class="col-lg-12 my-3 text-center">
                                <h2 class="heading">Macroeconomics</h2>
                            </div>
                            <div class="col-lg-6 my-2 px-2">
                                <div class="accurate-box">
                                    <h6>1<span>st<br>Module</span></h6>
                                    <div class="media mb-4 mt-2">
                                        <img src="/assets/frontend/stock-market-courses-v1/images/module-icon.png"
                                            style="width: 60px;" class="align-self-center mr-3" alt="...">
                                        <div class="media-body">
                                            <h5 class="mt-3">The Pulse of the Economy (GDP & Growth)</h5>
                                        </div>
                                    </div>
                                    <ul>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>GDP Components (C + I + G + NX)
                                        </li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Real vs. Nominal GDP and
                                            Inflation Adjustments</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Correlation between GDP and
                                            Total Market Cap</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Leading Indicators: PMIs and
                                            Housing Starts</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 my-2 px-2">
                                <div class="accurate-box">
                                    <h6>2<span>nd<br>Module</span></h6>
                                    <div class="media mb-4 mt-2">
                                        <img src="/assets/frontend/stock-market-courses-v1/images/module-icon.png"
                                            style="width: 60px;" class="align-self-center mr-3" alt="...">
                                        <div class="media-body">
                                            <h5 class="mt-3">The Silent Force (Inflation & Interest Rates)</h5>
                                        </div>
                                    </div>
                                    <ul>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>CPI, WPI, and PPI Price Indices
                                        </li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Impact of Rising Prices on
                                            Corporate Profit Margins</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Interest Rates and Discounted
                                            Cash Flow (DCF) Gravity</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Real Interest Rate Calculations
                                            (Nominal - Inflation)</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 my-2 px-2">
                                <div class="accurate-box">
                                    <h6>3<span>rd<br>Module</span></h6>
                                    <div class="media mb-4 mt-2">
                                        <img src="/assets/frontend/stock-market-courses-v1/images/module-icon.png"
                                            style="width: 60px;" class="align-self-center mr-3" alt="...">
                                        <div class="media-body">
                                            <h5 class="mt-3">The Central Bank Playbook (Monetary Policy)</h5>
                                        </div>
                                    </div>
                                    <ul>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Monetary Policy Tools: Repo,
                                            Reverse Repo, and CRR</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Price Stability and Maximum
                                            Employment Mandates</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Quantitative Easing (QE) vs.
                                            Quantitative Tightening (QT)</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Yield Curve Analysis: 10-Year
                                            and 2-Year Treasury Spreads</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 my-2 px-2">
                                <div class="accurate-box">
                                    <h6>4<span>th <br>Module</span></h6>
                                    <div class="media mb-4 mt-2">
                                        <img src="/assets/frontend/stock-market-courses-v1/images/module-icon.png"
                                            style="width: 60px;" class="align-self-center mr-3" alt="...">
                                        <div class="media-body">
                                            <h5 class="mt-3">Government & The Open Economy (Fiscal & Global)</h5>
                                        </div>
                                    </div>
                                    <ul>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Fiscal Policy Stimulus and
                                            Private Sector Impact</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Budget Deficits and Private
                                            Investment Crowding Out</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Balance of Payments (BoP) and
                                            Currency Valuation</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Exchange Rate Impact on Export
                                            and Import Sectors</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 my-2 px-2">
                                <div class="accurate-box">
                                    <h6>5<span>th <br>Module</span></h6>
                                    <div class="media mb-4 mt-2">
                                        <img src="/assets/frontend/stock-market-courses-v1/images/module-icon.png"
                                            style="width: 60px;" class="align-self-center mr-3" alt="...">
                                        <div class="media-body">
                                            <h5 class="mt-3">Global Commodities & Geopolitics</h5>
                                        </div>
                                    </div>
                                    <ul>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Crude Oil Dynamics and Emerging
                                            Market Inflation</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>Gold and Safe Haven Asset
                                            Analysis</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>"Risk-On" vs. "Risk-Off" Market
                                            Sentiment</li>
                                        <li><i class="ri-checkbox-circle-fill mr-2"></i>US Dollar Index (DXY) and
                                            Emerging Market Correlation</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 text-center mt-5">
                <a href="#banner-form" class="btn dfm-btn-2 text-white">Download Detailed Brochure<i
                        class="ri-arrow-right-up-line"></i></a>
            </div>
        </div>

    </div>
</section>


<div class="section-experts-wrapper" id="trainers">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h2>Learn from the Market Experts</h2>
            </div>
            <div class="col-lg-4">
                <div class="experts-box">
                    <img src="/assets/frontend/stock-market-courses-v1/images/trainer-1.png" alt="" class="img-fluid">
                    <h3>Mr. Ravi Honda</h3>
                    <p><span>Industry Experience:</span> With over 20 years of domain expertise across different
                        sectors. Worked in Equity research & Advisory with Training & Education, in Sharekhan Ltd, Angel
                        Broking, IIFL & Motilal Oswal Ltd.</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="experts-box">
                    <img src="/assets/frontend/stock-market-courses-v1/images/trainer-2.png" alt="" class="img-fluid">
                    <h3>Mr. Anish Gandhi</h3>
                    <p><span>Industry Experience:</span> Capital Markets educator having 23 years of experience in stock
                        broking and trading. Worked in Depository Services of HDFC Bank Limited and as Vice President in
                        Corporate Banking of RBL Bank.</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="experts-box">
                    <img src="/assets/frontend/stock-market-courses-v1/images/trainer-3.png" alt="" class="img-fluid">
                    <h3>Snehasish Bhattacharjee</h3>
                    <p><span>Industry Experience:</span> Having 14 years of experience in academics and stock broking
                        firms. MBA PGDM MCOM & CFA, CWM. NISM & NSE-NCFM Certified professional and financial market
                        educator.</p>
                </div>
            </div>
            <div class="col-lg-12 text-center mt-5">
                <a href="#banner-form" class="btn dfm-btn-2 mb-5 text-white">Take a FREE Demo Class<i
                        class="ri-arrow-right-up-line"></i></a>
            </div>
        </div>
    </div>
</div>



<div class="section-comments"
    style="background-image: url('/assets/frontend/stock-market-courses-v1/images/clients-bg.jpg');" id="testimonials">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h2 class="heading mb-5">What Our <span>Students' Says</span></h2>
            </div>
            <div class="col-lg-4 px-2">
                <div class="comments-box mb-3">
                    <div class="d-flex justify-content-between">
                        <div class="item">
                            <div class="media">
                                <img src="/assets/frontend/stock-market-courses/images/vikas-srivastava.webp"
                                    class="align-self-start profile-comments-img mr-3" alt="Vikash Srivastava">
                                <div class="media-body">
                                    <h5 class="mt-0 mb-0">Vikash Srivastava</h5>
                                    <h6 class="mt-0 mb-0">Financial Analyst, Tradebull Securities</h6>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <img src="/assets/frontend/stock-market-courses-v1/images/google-img.webp"
                                class="align-self-start mr-3" alt="..." style="width: 23px;">
                        </div>
                    </div>
                    <div class="mb-4">
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-checkbox-circle-fill text-primary"></i>
                    </div>
                    <p>What impressed me most is the program’s 360-degree approach—combining technical analysis, macro
                        insights, and fundamental analysis into clear, actionable strategies. It offers a complete
                        roadmap for building a disciplined trading career</p>
                </div>

                <div class="comments-box mb-3">
                    <div class="d-flex justify-content-between">
                        <div class="item">
                            <div class="media">
                                <img src="/assets/frontend/stock-market-courses/images/sayan.webp"
                                    class="align-self-start profile-comments-img mr-3" alt="Sayan Majumder">
                                <div class="media-body">
                                    <h5 class="mt-0 mb-0">Sayan Majumder</h5>
                                    <h6 class="mt-0 mb-0">Option Trader, Excel Stock Broking</h6>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <img src="/assets/frontend/stock-market-courses-v1/images/google-img.webp"
                                class="align-self-start mr-3" alt="..." style="width: 23px;">
                        </div>
                    </div>
                    <div class="mb-4">
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-checkbox-circle-fill text-primary"></i>
                    </div>
                    <p>Unlike most surface-level programs, this 5-course track delivers a true market-ready
                        journey—seamlessly moving from macro fundamentals to advanced F&O strategies. It’s the most
                        complete roadmap I’ve seen for anyone serious about trading at a professional level.</p>
                </div>

                <div class="comments-box mb-3">
                    <div class="d-flex justify-content-between">
                        <div class="item">
                            <div class="media">
                                <img src="/assets/frontend/stock-market-courses/images/alok.webp"
                                    class="align-self-start profile-comments-img mr-3" alt="Aloke Ghorami">
                                <div class="media-body">
                                    <h5 class="mt-0 mb-0">Aloke Ghorami</h5>
                                    <h6 class="mt-0 mb-0">Option Trader, Excel Stock Broking</h6>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <img src="/assets/frontend/stock-market-courses-v1/images/google-img.webp"
                                class="align-self-start mr-3" alt="..." style="width: 23px;">
                        </div>
                    </div>
                    <div class="mb-4">
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-checkbox-circle-fill text-primary"></i>
                    </div>
                    <p>This program stands out for its professional approach to derivatives trading. It seamlessly
                        integrates Technical Analysis with Futures & Options, focusing on risk-defined strategies,
                        Greeks, and volatility—rather than directional gambling. A clear roadmap for trading with
                        discipline and a professional mindset.</p>
                </div>
            </div>

            <div class="col-lg-4 px-2">
                <div class="comments-box mb-3">
                    <div class="d-flex justify-content-between">
                        <div class="item">
                            <div class="media">
                                <img src="/assets/frontend/stock-market-courses/images/abhijit-dey.webp"
                                    class="align-self-start profile-comments-img mr-3" alt="Abhijit Dey">
                                <div class="media-body">
                                    <h5 class="mt-0 mb-0">Abhijit Dey</h5>
                                    <h6 class="mt-0 mb-0">Research Analyst, VC Corporate Advisors</h6>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <img src="/assets/frontend/stock-market-courses-v1/images/google-img.webp"
                                class="align-self-start mr-3" alt="..." style="width: 23px;">
                        </div>
                    </div>
                    <div class="mb-4">
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-checkbox-circle-fill text-primary"></i>
                    </div>
                    <p>Successful investing isn’t about chasing hot tips—it’s about understanding intrinsic value. This
                        curriculum’s strong focus on Fundamental Analysis equips students to cut through market noise,
                        analyze balance sheets, assess management quality, and build a solid foundation for
                        Macroeconomics, equity advisory</p>
                </div>

                <div class="comments-box mb-3">
                    <div class="d-flex justify-content-between">
                        <div class="item">
                            <div class="media">
                                <img src="/assets/frontend/stock-market-courses/images/asish-kr-singh.webp"
                                    class="align-self-start profile-comments-img mr-3" alt="Ashish Kumar Singh">
                                <div class="media-body">
                                    <h5 class="mt-0 mb-0">Ashish Kumar Singh</h5>
                                    <h6 class="mt-0 mb-0">Mutual Fund Advisor, Shine Capital</h6>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <img src="/assets/frontend/stock-market-courses-v1/images/google-img.webp"
                                class="align-self-start mr-3" alt="..." style="width: 23px;">
                        </div>
                    </div>
                    <div class="mb-4">
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-checkbox-circle-fill text-primary"></i>
                    </div>
                    <p>Having seen the markets from inside Shine Capital Advisors, I find this 5-course curriculum
                        exceptionally structured. It goes beyond trading to build strong analytical skills by
                        integrating Macroeconomics and Technical Analysis—ideal for anyone aiming for consistent,
                        data-driven investing over speculation.</p>
                </div>

                <div class="comments-box mb-3">
                    <div class="d-flex justify-content-between">
                        <div class="item">
                            <div class="media">
                                <img src="/assets/frontend/stock-market-courses/images/dhruv-jaiswal.webp"
                                    class="align-self-start profile-comments-img mr-3" alt="Dhruv Jaiswal">
                                <div class="media-body">
                                    <h5 class="mt-0 mb-0">Dhruv Jaiswal</h5>
                                    <h6 class="mt-0 mb-0">Financial Anlyst, VC Corporate Advisors</h6>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <img src="/assets/frontend/stock-market-courses-v1/images/google-img.webp"
                                class="align-self-start mr-3" alt="..." style="width: 23px;">
                        </div>
                    </div>
                    <div class="mb-4">
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-checkbox-circle-fill text-primary"></i>
                    </div>
                    <p>These courses effectively bridge academic theory and real-world trading by integrating
                        Macroeconomics with Technical Analysis. Instead of treating them separately, the program shows
                        how macro shifts impact market charts.</p>
                </div>
            </div>

            <div class="col-lg-4 px-2">
                <div class="comments-box mb-3">
                    <div class="d-flex justify-content-between">
                        <div class="item">
                            <div class="media">
                                <img src="/assets/frontend/stock-market-courses/images/subrata-dutta.webp"
                                    class="align-self-start profile-comments-img mr-3" alt="Subrata Dutta">
                                <div class="media-body">
                                    <h5 class="mt-0 mb-0">Subrata Dutta</h5>
                                    <h6 class="mt-0 mb-0">Financial Analyst, Tradebull Securities</h6>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <img src="/assets/frontend/stock-market-courses-v1/images/google-img.webp"
                                class="align-self-start mr-3" alt="..." style="width: 23px;">
                        </div>
                    </div>
                    <div class="mb-4">
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-checkbox-circle-fill text-primary"></i>
                    </div>
                    <p>Most traders struggle by relying on a single indicator. What stands out about this program is its
                        integration of Macroeconomics with Technical Analysis—teaching the global why before the
                        chart-based when. Working at Tradebulls, I see the value of this structured approach every day.
                    </p>
                </div>

                <div class="comments-box mb-3">
                    <div class="d-flex justify-content-between">
                        <div class="item">
                            <div class="media">
                                <img src="/assets/frontend/stock-market-courses/images/shivum-chakraborty-new.webp"
                                    class="align-self-start profile-comments-img mr-3" alt="Shivum Chakraborty">
                                <div class="media-body">
                                    <h5 class="mt-0 mb-0">Shivum Chakraborty</h5>
                                    <h6 class="mt-0 mb-0">Relation Manager, Sharekhan</h6>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <img src="/assets/frontend/stock-market-courses-v1/images/google-img.webp"
                                class="align-self-start mr-3" alt="..." style="width: 23px;">
                        </div>
                    </div>
                    <div class="mb-4">
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-checkbox-circle-fill text-primary"></i>
                    </div>
                    <p>Institutional research is driven by data, not guesswork. This 5-course program delivers the rigor
                        used by firms like Sharekhan, integrating Macroeconomics and Fundamental Analysis into a
                        professional framework that most retail courses miss. It’s a clear roadmap to understanding how
                        big players evaluate the market.</p>
                </div>

                <div class="comments-box mb-3">
                    <div class="d-flex justify-content-between">
                        <div class="item">
                            <div class="media">
                                <img src="/assets/frontend/stock-market-courses/images/rohit-biswas.webp"
                                    class="align-self-start profile-comments-img mr-3" alt="Rohit Biswas">
                                <div class="media-body">
                                    <h5 class="mt-0 mb-0">Rohit Biswas</h5>
                                    <h6 class="mt-0 mb-0">Trader, HDFC Securrities</h6>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <img src="/assets/frontend/stock-market-courses-v1/images/google-img.webp"
                                class="align-self-start mr-3" alt="..." style="width: 23px;">
                        </div>
                    </div>
                    <div class="mb-4">
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-star-s-fill text-warning"></i>
                        <i class="ri-checkbox-circle-fill text-primary"></i>
                    </div>
                    <p>This 5-course program is a highly practical toolkit for real-time trading. The Technical Analysis
                        and F&O modules offer a proven framework to spot high-probability trades and manage risk—perfect
                        for anyone ready to trade professionally, not gamble.</p>
                </div>
            </div>

            <div class="col-lg-12 text-center mt-5">
                <a href="#banner-form" class="btn dfm-btn-2 text-white">Take a FREE Demo Class<i
                        class="ri-arrow-right-up-line"></i></a>
            </div>

        </div>
    </div>
</div>



<section class="section-video-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h2>Trainer’s Spotlight</h2>
                <div class='embed-container'><iframe src='https://www.youtube.com/embed/BtCkoHqqpbw' frameborder='0'
                        allowfullscreen></iframe></div>
            </div>
            <div class="col-lg-12 text-center mt-5">
                <a href="#banner-form" class="btn dfm-btn-2 mb-5 text-white">Take a FREE Demo Class<i
                        class="ri-arrow-right-up-line"></i></a>
            </div>
        </div>
    </div>
</section>





<section class="section-dfm-landing-gallery" id="gallery">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center mb-5">
                <h2 class="text-white h1">Gallery</h2>
            </div>
            <div class="col-lg-4 col-md-6 col-12 gallery-item">
                <a href="/assets/frontend/stock-market-courses-v1/images/g-1.webp" data-lightbox="dfm-gallery"
                    data-title="Gallery Image 1">
                    <div class="gallery-card">
                        <img src="/assets/frontend/stock-market-courses-v1/images/g-1.webp" alt="">
                    </div>
                </a>
            </div>

            <div class="col-lg-4 col-md-6 col-12 gallery-item">
                <a href="/assets/frontend/stock-market-courses-v1/images/g-2.webp" data-lightbox="dfm-gallery"
                    data-title="Gallery Image 2">
                    <div class="gallery-card">
                        <img src="/assets/frontend/stock-market-courses-v1/images/g-2.webp" alt="">
                    </div>
                </a>
            </div>

            <div class="col-lg-4 col-md-6 col-12 gallery-item">
                <a href="/assets/frontend/stock-market-courses-v1/images/g-3.webp" data-lightbox="dfm-gallery"
                    data-title="Gallery Image 3">
                    <div class="gallery-card">
                        <img src="/assets/frontend/stock-market-courses-v1/images/g-3.webp" alt="">
                    </div>
                </a>
            </div>

            <div class="col-lg-4 col-md-6 col-12 gallery-item">
                <a href="/assets/frontend/stock-market-courses-v1/images/g-4.webp" data-lightbox="dfm-gallery"
                    data-title="Gallery Image 4">
                    <div class="gallery-card">
                        <img src="/assets/frontend/stock-market-courses-v1/images/g-4.webp" alt="">
                    </div>
                </a>
            </div>

            <div class="col-lg-4 col-md-6 col-12 gallery-item">
                <a href="/assets/frontend/stock-market-courses-v1/images/g-5.webp" data-lightbox="dfm-gallery"
                    data-title="Gallery Image 5">
                    <div class="gallery-card">
                        <img src="/assets/frontend/stock-market-courses-v1/images/g-5.webp" alt="">
                    </div>
                </a>
            </div>

            <div class="col-lg-4 col-md-6 col-12 gallery-item">
                <a href="/assets/frontend/stock-market-courses-v1/images/g-6.webp" data-lightbox="dfm-gallery"
                    data-title="Gallery Image 6">
                    <div class="gallery-card">
                        <img src="/assets/frontend/stock-market-courses-v1/images/g-6.webp" alt="">
                    </div>
                </a>
            </div>

            <div class="col-lg-12 text-center mt-5">
                <a href="#banner-form" class="btn dfm-btn-2 mb-5 text-white">Take a FREE Demo Class<i
                        class="ri-arrow-right-up-line"></i></a>
            </div>

        </div>
    </div>
</section>



<div class="section section-dfm-landing-faq" id="faq">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">

                <h2 class="faq-title text-center">Frequently Asked Questions</h2>

                <div id="faqAccordion">

                    <!-- FAQ 1 -->
                    <div class="faq-card">
                        <div class="faq-header">
                            <button class="faq-btn" data-toggle="collapse" data-target="#faqOne" aria-expanded="true">
                                Which course should I start with if I’m a total beginner?
                                <span class="faq-icon">+</span>
                            </button>
                        </div>

                        <div id="faqOne" class="collapse show" data-parent="#faqAccordion">
                            <div class="faq-body">
                                We highly recommend starting with <strong>Basics of Stock Market</strong>. It builds the
                                foundation you’ll need to understand the more specialized concepts in our Macroeconomics
                                and Analysis courses.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 2 -->
                    <div class="faq-card">
                        <div class="faq-header">
                            <button class="faq-btn collapsed" data-toggle="collapse" data-target="#faqTwo">
                                Do I need a finance background to enroll?
                                <span class="faq-icon">+</span>
                            </button>
                        </div>

                        <div id="faqTwo" class="collapse" data-parent="#faqAccordion">
                            <div class="faq-body">
                                Not at all. Our curriculum is designed to take you from "zero to hero." While our
                                Futures & Options course is advanced, we provide the necessary prerequisites to ensure
                                no one gets left behind.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 3 -->
                    <div class="faq-card">
                        <div class="faq-header">
                            <button class="faq-btn collapsed" data-toggle="collapse" data-target="#faqThree">
                                I am a working professional. Can I do these courses on weekends?
                                <span class="faq-icon">+</span>
                            </button>
                        </div>

                        <div id="faqThree" class="collapse" data-parent="#faqAccordion">
                            <div class="faq-body">
                                Yes, we conduct classes at ICA Edu Skills Dalhousie Center weekly as well as on weekends
                                based on the requirement of the students.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 4 -->
                    <div class="faq-card">
                        <div class="faq-header">
                            <button class="faq-btn collapsed" data-toggle="collapse" data-target="#faqFour">
                                How are these courses conducted?
                                <span class="faq-icon">+</span>
                            </button>
                        </div>

                        <div id="faqFour" class="collapse" data-parent="#faqAccordion">
                            <div class="faq-body">
                                We conduct offline classes at ICA Edu Skills, Dalhousie center. We also offer a hybrid
                                approach — you can attend classes live online through ZOOM or Google Meet.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 5 -->
                    <div class="faq-card">
                        <div class="faq-header">
                            <button class="faq-btn collapsed" data-toggle="collapse" data-target="#faqFive">
                                What is the difference between Fundamental and Technical Analysis?
                                <span class="faq-icon">+</span>
                            </button>
                        </div>

                        <div id="faqFive" class="collapse" data-parent="#faqAccordion">
                            <div class="faq-body">
                                <strong>Fundamental Analysis</strong> helps you decide what to buy by looking at company
                                health and value.<br>
                                <strong>Technical Analysis</strong> helps you decide when to buy by studying price
                                charts and market psychology.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 6 -->
                    <div class="faq-card">
                        <div class="faq-header">
                            <button class="faq-btn collapsed" data-toggle="collapse" data-target="#faqSix">
                                Why is Macroeconomics included in a trading program?
                                <span class="faq-icon">+</span>
                            </button>
                        </div>

                        <div id="faqSix" class="collapse" data-parent="#faqAccordion">
                            <div class="faq-body">
                                The market doesn't move in a vacuum. Understanding interest rates, inflation, and global
                                policy helps you anticipate big-picture shifts before they impact your portfolio.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 7 -->
                    <div class="faq-card">
                        <div class="faq-header">
                            <button class="faq-btn collapsed" data-toggle="collapse" data-target="#faqSeven">
                                Will I learn specific trading strategies for F&O?
                                <span class="faq-icon">+</span>
                            </button>
                        </div>

                        <div id="faqSeven" class="collapse" data-parent="#faqAccordion">
                            <div class="faq-body">
                                Yes. The Futures & Options course focuses heavily on risk management and hedging
                                strategies such as spreads and Iron Condors to help you navigate high-leverage trading
                                safely.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 8 -->
                    <div class="faq-card">
                        <div class="faq-header">
                            <button class="faq-btn collapsed" data-toggle="collapse" data-target="#faqEight">
                                Do you provide any certifications?
                                <span class="faq-icon">+</span>
                            </button>
                        </div>

                        <div id="faqEight" class="collapse" data-parent="#faqAccordion">
                            <div class="faq-body">
                                Yes. Upon successful completion of each course and its respective assessment, you will
                                receive a Certificate of Completion from ICA Edu Skills to showcase your expertise.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 9 -->
                    <div class="faq-card">
                        <div class="faq-header">
                            <button class="faq-btn collapsed" data-toggle="collapse" data-target="#faqNine">
                                Can I enroll in all 5 courses as a bundle?
                                <span class="faq-icon">+</span>
                            </button>
                        </div>

                        <div id="faqNine" class="collapse" data-parent="#faqAccordion">
                            <div class="faq-body">
                                Absolutely. We offer a <strong>"Stock Market Expert"</strong> bundle that gives you
                                access to all five courses.
                                <br><br>

                                <div class="table-wrapper">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Course</th>
                                                    <th>Level</th>
                                                    <th>Focus</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr>
                                                    <td>Basics of Stock Market</td>
                                                    <td>Beginner</td>
                                                    <td>Market Mechanics</td>
                                                </tr>

                                                <tr>
                                                    <td>Macroeconomics</td>
                                                    <td>Intermediate</td>
                                                    <td>Global Indicators</td>
                                                </tr>

                                                <tr>
                                                    <td>Fundamental Analysis</td>
                                                    <td>Intermediate</td>
                                                    <td>Business Valuation</td>
                                                </tr>

                                                <tr>
                                                    <td>Technical Analysis</td>
                                                    <td>Intermediate</td>
                                                    <td>Charting & Patterns</td>
                                                </tr>

                                                <tr>
                                                    <td>Futures & Options</td>
                                                    <td>Advanced</td>
                                                    <td>Derivatives & Hedging</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- FAQ 10 -->
                    <div class="faq-card">
                        <div class="faq-header">
                            <button class="faq-btn collapsed" data-toggle="collapse" data-target="#faqTen">
                                What kind of post-course support do you offer?
                                <span class="faq-icon">+</span>
                            </button>
                        </div>

                        <div id="faqTen" class="collapse" data-parent="#faqAccordion">
                            <div class="faq-body">
                                Learning doesn't end with the last training session. Students get access to our private
                                community where instructors and alumni share daily market insights and trade ideas.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 11 -->
                    <div class="faq-card">
                        <div class="faq-header">
                            <button class="faq-btn collapsed" data-toggle="collapse" data-target="#faqEleven">
                                Do I need expensive software to follow the Technical Analysis course?
                                <span class="faq-icon">+</span>
                            </button>
                        </div>

                        <div id="faqEleven" class="collapse" data-parent="#faqAccordion">
                            <div class="faq-body">
                                No. We teach using free, industry-standard tools like TradingView. Everything
                                demonstrated in the course can be done without a paid subscription.
                            </div>
                        </div>
                    </div>

                </div>

            </div>
            <div class="col-lg-12 text-center mt-5">
                <a href="#banner-form" class="btn dfm-btn-2 text-white">Download Detailed Brochure<i
                        class="ri-arrow-right-up-line"></i></a>
            </div>
        </div>
    </div>
</div>


<div class="section-footer-contact"
    style="background-image: url('/assets/frontend/stock-market-courses-v1/images/footer-contact.jpg');" id="contact">
    <div class="container">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 px-0">
                    <div class="content-bar">
                        <h2>CONTACT US</h2>
                        <h3>Get in Touch</h3>
                        <p>We value your feedback and inquiries. Please feel free to get in touch with us. We are here
                            to assist you in any way we can.</p>

                        <div class="media mb-2">
                            <img src="/assets/frontend/stock-market-courses-v1/images/location-icon.png"
                                class="align-self-center mr-3" style="width: 45px;" alt="...">
                            <div class="media-body">
                                <span class="text-white">2nd Floor, 4, Brabourne Rd Radha Bazar, near Tea board Bus
                                    Stand, Dalhousie, Lal Bazar, Kolkata, West Bengal 700001</span>
                            </div>
                        </div>

                        <div class="media mb-2 d-flex align-items-center">
                            <img src="/assets/frontend/stock-market-courses-v1/images/call-icon.png"
                                class="align-self-center mr-3" style="width: 45px;" alt="...">
                            <div class="media-body">
                                <a href="tel:9007544742" target="_blank">9007544742</a>
                            </div>
                        </div>

                        <div class="media mb-2 d-flex align-items-center">
                            <img src="/assets/frontend/stock-market-courses-v1/images/whatsapp-icon.png"
                                class="align-self-center mr-3" style="width: 45px;" alt="...">
                            <div class="media-body">
                                <a href="https://api.whatsapp.com/send?phone=919007544742&text=Hi...Please%20guide%20me%20on%20stock%20trading%20courses"
                                    target="_blank">9007544742</a>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-lg-6 px-0">
                    <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses-v1/images/map.webp"
                        width="100%" height="432" style="border:0;" loading="lazy" />
                </div>
            </div>
        </div>
    </div>
</div>

<div class="bottom-apply-bar">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="media d-flex align-items-center">
                    <img src="/assets/frontend/stock-market-courses-v1/images/trading-icon.webp"
                        class="mr-3 d-none d-lg-block" alt="...">
                    <div class="media-body">
                        <h6 class="mt-0 h5">Stop Guessing; Learn what actually works.</h6>
                        <!-- <p class="mb-0 d-none d-lg-block text-white"></p> -->
                    </div>
                </div>
            </div>
            <div class="col-lg-4 d-flex justify-content-end">
                <a href="#banner-form" class="dfm-btn-3">
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                    Take a FREE Demo Class
                </a>
            </div>
        </div>
    </div>
</div>


<footer>
    <section id="dfm-footer-area" class="dfm-footer-area">
        <div class="container">
            <div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="copy-right-text text-center">
                            <p class="text-secondary">© 2026 - ICA Edu Skills Pvt. Ltd. All rights reserved</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</footer>

<script>
    let globalUrl = "{{ env("APP_URL") }}"
    let isEnableOtp = {{ (get_theme_setting('enable_otp') == "1") ? $contentMain->enable_otp : get_theme_setting('enable_otp') }}
        let isAjaxSubmit = "{{ get_theme_setting('ajax_submit') }}"
</script>
<script src="{{ url('assets/js/jquery-2.1.4.min.js') }}"></script>
<script src="{{ url('assets/js/bootstrap.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"></script>
<script src="{{ url('assets/js/popper.min.js') }}"></script>
<script src="{{ url('assets/js/owl.carousel.min.js') }}"></script>
<script src="{{ url('assets/js/jarallax.js') }}"></script>
<script src="{{ url('assets/js/jquery.magnific-popup.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
<script src="{{ url('assets/js/jquery.meanmenu.js') }}"></script>
<script src="{{ url('assets/js/scrollreveal.min.js') }}"></script>
<script src="{{ url('assets/js/jquery.counterup.min.js') }}"></script>
<script src="{{ url('assets/js/waypoints.min.js') }}"></script>
<script src="{{ url('assets/js/jquery-ui.js') }}"></script>
<script src="{{ url('assets/js/ad-script.js') }}"></script>
<script src="{{ url('/assets/frontend/stock-market-courses-v1/js/main.js') }}"></script>

</body>

</html>