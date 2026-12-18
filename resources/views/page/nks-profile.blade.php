<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        {{ isset($contentMain->title) ? $contentMain->title : 'Accounts | Finance | Taxation | Courses | Training Institute' }}
    </title>
    <meta name="DC.title"
        content="{{ isset($contentMain->title) ? $contentMain->title : 'Accounts | Finance | Taxation | Courses | Training Institute' }}" />
    <meta name="geo.region" content="{{ isset($state->region) ? $state->region : '' }}" />
    <meta name="geo.placename" content="{{ isset($contentMain->district) ? $contentMain->district : '' }}" />
    <meta name="geo.position"
        content="{{ isset($contentMain->lat) ? $contentMain->lat . ';' . $contentMain->lng : '' }}" />
    <meta name="ICBM" content="{{ isset($contentMain->lat) ? $contentMain->lat . ',' . $contentMain->lng : '' }}" />
    <meta name="description"
        content="{{ isset($contentMain->meta_description) ? $contentMain->meta_description : 'Accounts | GST | Tally | SAP | Learn accounts, finance, taxation, and banking job guarantee courses. Enroll with India&#039;s No.1 Educational Training Institute.' }}" />
    <meta name="facebook-domain-verification" content="he9zy5upymc72288m3qpcwda5dygul" />
    <link rel="canonical" href="{{url()->current()}}" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="title" content="{{ isset($contentMain->title) ? $contentMain->title : '' }}">
    <meta name="robots" content="{{ isset($contentMain->robots) ? $contentMain->robots : '' }}" />
    <meta name="google-site-verification" content="_Is7-guFC312LQs0E9yYfc90B7NW6Dx--HQZrLtBeLs" />
    <meta property="og:locale" content="en_IN" />
    <meta property="og:site_name" content="ICA Edu Skills" />
    <meta property="og:type" content="website" />
    <meta property="og:title"
        content="{{ isset($contentMain->title) ? $contentMain->title : 'Accounts | Finance | Taxation | Courses | Training Institute | Computerized Accounts Training Institute' }}" />
    <meta property="og:description"
        content="{{ isset($contentMain->meta_description) ? $contentMain->meta_description : 'Accounts | GST | Tally | SAP | Learn accounts, finance, taxation, and banking job guarantee courses. Enroll with India&#039;s No.1 Educational Training Institute.' }}" />
    <meta property="og:url" content="{{url()->current()}}" />
    <meta property="og:image" content="https://www.facebook.com/ICAJobguarantee" />
    <meta property="og:image:secure_url" content="https://www.facebook.com/ICAJobguarantee" />
    <meta property="og:video" content="https://www.youtube.com/channel/UC6WWqdZzUMAsZqTQHRyEj_A" />
    <meta property="og:video:secure_url" content="https://www.youtube.com/channel/UC6WWqdZzUMAsZqTQHRyEj_A" />
    <meta name="twitter:card" content="summary" />
    <meta name="twitter:site" content="@IcaSkills" />
    <meta name="twitter:title"
        content="{{ isset($contentMain->title) ? $contentMain->title : 'Accounts | Finance | Taxation | Courses | Training Institute | Computerized Accounts Training Institute' }}" />
    <meta name="twitter:description"
        content="{{ isset($contentMain->meta_description) ? $contentMain->meta_description : 'Accounts | GST | Tally | SAP | Learn accounts, finance, taxation, and banking job guarantee courses. Enroll with India&#039;s No.1 Educational Training Institute.' }}" />
    <meta name="twitter:creator" content="@IcaSkills" />
    <meta name="twitter:image" content="" />
    <meta name="twitter:label1" content="Written by" />
    <meta name="twitter:data1" content="ica-admin" />
    <meta name="twitter:label2" content="Est. reading time" />


    <meta property="og:type" content="Dr Narendra Kumar Shyamsukha">
    <meta property="og:title" content="Dr Narendra Kumar Shyamsukha | Chairman Of ICA Edu Skills Pvt. Ltd.">
    <meta property="og:image" content="https://www.icajobguarantee.com/assets/images/nks-profile-img/head.webp">
    <meta property="og:image:width" content="400">
    <meta property="og:image:height" content="400">



    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

    <style>
        /* --- GLOBAL & MOBILE STYLES (Mobile-First Approach) --- */

        :root {
            /* Define CSS Variables for colors */
            --primary-blue: #2A6E9B;
            --light-blue: #E9F4FF;
            --white: #ffffff;
            --black: #000000;
            --dark-gray: #333333;
            --social-bg-dark: #121212;
            --icon-circle-bg: #EAEAEA;
            --text-light: #AAAAAA;
            --box-bg-light: #F0F0F0;
        }

        .container {
            max-width: 490px;
            margin: auto;
            overflow: hidden;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #000;
            color: var(--dark-gray);
            line-height: 1.6;
            overflow-x: hidden;
            /* Prevent horizontal scrolling */
        }

        h1,
        h2,
        h3 {
            margin-top: 0;
        }

        /* --- HEADER IMAGE SECTION --- */

        .header-image-container {
            width: 100%;
            height: 350px;
            /* Adjusted height for mobile visual impact */
            overflow: hidden;
            position: relative;
        }

        .header-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.7);
            /* Slightly darken image for text contrast */
        }

        /* Top social icons placeholder (Small white circles) */
        .top-social-bar {
            position: absolute;
            bottom: 20px;
            right: 20px;
            display: flex;
            gap: 10px;
            z-index: 10;
        }

        .top-social-icon {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.3);
            /* Translucent white */
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--white);
            font-size: 0.8em;
            text-decoration: none;
        }

        /* INTRO TEXT OVER IMAGE */
        .intro-text-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            padding: 20px;
            color: var(--white);
            width: 100%;
            box-sizing: border-box;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0));
        }


        .section-name {
            background-color: var(--white);
            padding: 30px 20px;
            margin-top: -1px;
            border-top-right-radius: 37px;
            border-top-left-radius: 37px;
            position: relative;
        }


        .section-name h1 {
            margin: 0;
            font-size: 1.7em;
            color: #002D9F;
        }

        .section-name p {
            margin: 5px 0 0 0;
            font-size: 1em;
            opacity: 0.8;
            color: #002D9F;
        }

        .intro-text-overlay h1 {
            margin: 0;
            font-size: 1.5em;
            /* Adjusted for mobile */
            font-weight: 700;
        }

        .intro-text-overlay p {
            margin: 5px 0 0 0;
            font-size: 0.9em;
            /* Adjusted for mobile */
            opacity: 0.8;
            font-weight: 400;
        }

        /* --- FOUNDER & VISIONARY SECTION --- */

        .section-visionary {
            background-color: var(--light-blue);
            padding: 55px 20px;
        }

        .visionary-title {
            color: var(--primary-blue);
            font-size: 1.4em;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .visionary-subtitle {
            font-size: 1em;
            font-style: italic;
            color: var(--dark-gray);
            margin-bottom: 20px;
            font-weight: 500;
        }

        .visionary-text {
            font-size: 1em;
            margin-bottom: 15px;
            font-weight: 400;
        }

        /* --- GET IN TOUCH SECTION --- */

        .section-contact {
            padding: 30px 20px;
            background-color: var(--white);
        }

        .contact-header {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
        }

        .contact-header img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            margin-right: 15px;
            object-fit: cover;
            border: 2px solid var(--primary-blue);
        }

        .contact-header h2 {
            color: var(--primary-blue);
            font-size: 1.4em;
            margin: 0;
            font-weight: 700;
        }

        .contact-detail {
            margin-bottom: 20px;
        }

        .contact-detail p {
            margin: 0;
            font-size: 0.9em;
            font-weight: 700;
            color: var(--black);
        }

        .contact-detail a {
            display: block;
            font-size: 0.9em;
            color: var(--dark-gray);
            text-decoration: none;
            margin-top: 5px;
            font-weight: 400;
        }

        /* --- AREAS OF EXPERTISE SECTION --- */

        .section-expertise {
            background-color: var(--black);
            padding: 30px 20px;
            color: var(--white);
        }

        .expertise-title {
            font-size: 1.4em;
            margin-bottom: 20px;
            color: var(--white);
            font-weight: 700;
        }

        .expertise-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            /* Two columns for mobile */
            gap: 15px;
            margin-bottom: 30px;
        }

        .expertise-item {
            border-radius: 8px;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            font-size: 0.85em;
            font-weight: 500;
            padding: 10px;
            box-sizing: border-box;
        }

        .businesse-img {
            width: 100%;
            height: auto;
            border-radius: 5px;
            object-fit: cover;
        }


        /* --- HOW CAN I HELP SECTION --- */

        .section-help {
            padding: 30px 20px;
            /* Padding already included in expertise section */
            background-color: var(--black);
            color: var(--white);
            text-align: center;
        }

        .help-title {
            font-size: 2.5em;
            margin-bottom: 25px;
            color: #002d9f;
            font-weight: 800;
        }

        .help-item {
            display: flex;
            align-items: flex-start;
            /* Align text to top if it wraps */
            margin-bottom: 15px;
            font-size: 0.9em;
        }

        .help-icon {
            width: 25px;
            height: 25px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-right: 15px;
            color: var(--black);
            /* Icon color inside circle */
            font-size: 0.7em;
            flex-shrink: 0;
            /* Prevent icon from shrinking */
            margin-top: 3px;
            /* Adjust icon vertical alignment */
        }

        .help-item a,
        .help-item span {
            color: var(--black);
            text-decoration: none;
            word-break: break-word;
            /* Handle long URLs */
            font-weight: 400;
        }

        .help-item strong {
            color: var(--white);
            font-weight: 700;
        }

        /* --- AWARDS & RECOGNITION SECTION --- */

        .section-awards {
            padding: 30px 0;
            /* Padding left/right handled by image padding */
            background-color: var(--black);
        }

        .awards-title {
            font-size: 1.4em;
            color: var(--white);
            text-align: center;
            padding: 0 20px;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .awards-gallery {
            display: flex;
            flex-direction: column;
            gap: 5px;
            /* Spacing between images */
            padding: 0 20px;
            /* Add horizontal padding to images */
        }

        .award-image {
            width: 100%;
            height: auto;
            border-radius: 5px;
            object-fit: cover;
        }

        /* --- SOCIAL MEDIA LINKS SECTION --- */

        .section-social {
            background-color: var(--black);
            padding: 40px 20px 20px 20px;
        }

        .social-link-title {
            font-size: 1.4em;
            color: var(--white);
            margin-bottom: 20px;
            text-align: center;
            font-weight: 700;
        }

        .social-link {
            display: flex;
            align-items: center;
            background-color: var(--white);
            border-radius: 8px;
            margin-bottom: 15px;
            padding: 10px;
            text-decoration: none;
            color: var(--black);
            font-weight: 500;
            box-sizing: border-box;
            /* Include padding in width */
            border: 1px solid #ddd;
            overflow: hidden;
        }

        .social-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-right: 15px;
            font-size: 1.5em;
            color: var(--white);
            flex-shrink: 0;
            /* Prevent icon from shrinking */
        }

        /* Specific icon colors (using placeholder for actual font icons) */
        .icon-instagram {
            background-color: #E1306C;
        }

        .icon-youtube {
            background-color: #FF0000;
        }

        .icon-linkedin {
            background-color: #0A66C2;
        }

        .icon-facebook {
            background-color: #1877F2;
        }

        .icon-link {
            background-color: #000;
        }


        /* --- SCHEDULE A MEETING SECTION --- */

        .section-schedule {
            background-color: var(--black);
            padding: 20px 20px 91px 20px;
            text-align: center;
            color: var(--black);
        }

        .schedule-title {
            font-size: 1.4em;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .schedule-description {
            font-size: 0.9em;
            margin-bottom: 30px;
            color: lightgray;
            font-weight: 400;
        }

        .schedule-button {
            display: inline-block;
            background-color: var(--white);
            color: var(--black);
            padding: 15px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            transition: background-color 0.2s ease;
        }

        .schedule-button:hover {
            background-color: #1a5c88;
            /* Slightly darker blue on hover */
        }

        /* Horizontal Rule in black section */
        .separator {
            border: 0;
            height: 1px;
            background-color: var(--dark-gray);
            margin: 20px 0;
        }

        .section-help {
            background-color: var(--white);
        }

        .buy-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 40px;
            text-decoration: none;
            background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%);
            color: #fff;
            font-size: 16px;
            font-weight: 500;
            transition: 0.3s;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
            margin-bottom: 20px;
            overflow: hidden;
        }

        /* Icon style */
        .buy-btn i {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: white;
            color: #6715cd;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            border: 2px solid #fff;
            box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;
        }

        .buy-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
        }

        .buy-btn:active {
            transform: translateY(0);
        }



        .buy-btn-2 {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 40px;
            text-decoration: none;
            background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%);
            color: #fff;
            font-size: 16px;
            font-weight: 500;
            transition: 0.3s;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
            margin-bottom: 20px;
            overflow: hidden;
            position: fixed;
            left: 28%;
            bottom: 0;
        }

        /* Icon style */
        .buy-btn-2 i {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: white;
            color: #6715cd;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            border: 2px solid #fff;
            box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;
        }

        .buy-btn-2:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
        }

        .buy-btn-2:active {
            transform: translateY(0);
        }

        .custom-social-bar {
            position: fixed;
            top: 50%;
            right: -6px;
            transform: translateY(-50%);
            z-index: 9999;
        }

        .custom-social-bar a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 47px;
            height: 47px;
            margin-bottom: 6px;
            color: #fff;
            font-size: 26px;
            text-decoration: none;
            border-radius: 22px 0 0 21px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            border: 4px solid #fff;
        }

        .custom-social-bar a:hover {
            width: 70px;
        }

        /* Phone */
        .phone-btn {
            background-color: #0a8f08;
        }

        /* WhatsApp */
        .whatsapp-btn {
            background-color: #25D366;
        }

        /* LinkedIn */
        .linkedin-btn {
            background-color: #0077B5;
        }

        .twitter-btn {
            background-color: #000000;
        }


        .tally-wrapper {
            max-width: 1100px;
            margin: 14px 0;
            padding: 0 0px;
        }

        .tally-card {
            background: #deebfd;
            border: 1px solid #98bff5;
            border-radius: 22px;
            padding: 20px 0px;
            display: none;
            align-items: center;
            justify-content: space-between;
        }

        .collapsed {
            display: flex;
        }

        .left {
            display: flex;
            align-items: center;
            gap: 15px;
            width: 55%;
            margin-left: 14px;
        }

        .logo {
            height: 32px;
        }

        .title {
            font-size: 14px;
            font-weight: 600;
            color: #002d9f;
            text-align: left;
        }

        .btn {
            background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%);
            color: #fff;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            margin-right: 15px;
        }

        .btn:hover {
            opacity: 0.9;
        }

        /* Expanded View */
        .expanded {
            flex-direction: column;
            align-items: flex-start;
            gap: 20px;
        }

        .top-row {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo-lg {
            height: 55px;
        }

        .description {
            font-size: 15px;
            line-height: 1.6;
            max-width: 900px;
        }

        .services {
            font-size: 15px;
        }


        .list-disc {
            padding: 11px 10px;
            margin: 0;
            text-align: left;
            list-style: none;
        }

        .list-disc li {
            margin-bottom: 5px;
            color: #2939a5;
            font-size: 16px;
            display: flex;
        }

        .list-disc li i {
            margin-right: 7px;
            font-size: 18px;
        }


        .video-card {
            position: relative;
            width: 100%;
            max-width: 520px;
            aspect-ratio: 16 / 9;
            overflow: hidden;
            border-radius: 16px;
        }

        /* Thumbnail */
        .video-thumb {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* Anchor Play Button */
        .play-btn {
            position: absolute;
            inset: 0;
            display: grid;
            place-items: center;
            background: rgba(0, 0, 0, 0.35);
            text-decoration: none;
            cursor: pointer;
        }

        /* Blue Button */
        .play-btn span {
            width: 72px;
            height: 72px;
            background: #1e5bff;
            border-radius: 50%;
            position: relative;
            animation: pulseBlue 1.5s infinite;
        }

        .play-btn span::before {
            content: "";
            position: absolute;
            top: 50%;
            left: 55%;
            transform: translate(-50%, -50%);
            border-left: 18px solid #fff;
            border-top: 10px solid transparent;
            border-bottom: 10px solid transparent;
        }

        @keyframes pulseBlue {
            0% {
                box-shadow: 0 0 0 0 rgba(30, 91, 255, .6);
            }

            70% {
                box-shadow: 0 0 0 30px rgba(30, 91, 255, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(30, 91, 255, 0);
            }
        }
    </style>
</head>

<body>
    <div class="container">

        <div class="custom-social-bar">
            <a href="tel:9830027970" class="phone-btn" aria-label="Call">
                <i class="ri-phone-fill"></i>
            </a>

            <a href="https://wa.me/9830027970" target="_blank" class="whatsapp-btn" aria-label="WhatsApp">
                <i class="ri-whatsapp-fill"></i>
            </a>

            <a href="https://www.linkedin.com/in/narendrashyamsukha/" target="_blank" class="linkedin-btn" aria-label="LinkedIn">
                <i class="ri-linkedin-fill"></i>
            </a>

            <a href="https://x.com/narendra_ica?s=11&t=hwOw89D3Nfxy-42Xdy9FGA" target="_blank" class="twitter-btn" aria-label="LinkedIn">
                <i class="ri-twitter-x-line"></i>
            </a>
        </div>


        <div class="header-image-container">
            <!-- <div class="top-social-bar">
          <a href="tel:9830027970" target="_blank" class="top-social-icon" title="Call"><i class="fas fa-phone-alt"></i></a>
          <a href="https://www.linkedin.com/in/narendrashyamsukha/" target="_blank" class="top-social-icon" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
          <a href="https://wa.me/9830027970" target="_blank" class="top-social-icon" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
        </div> -->
            <img src="/assets/images/nks-profile-img/head.webp" alt="Dr. Narendra Kumar Shyam Sukha"
                class="header-image">
            <div class="intro-text-overlay">
            </div>
        </div>
        <div class="section-name">
            <h1>Dr CA Narendra Shyamsukha</h1>
            <p>Chairman Of ICA Edu Skills Pvt. Ltd.</p>
        </div>

        <div class="section-visionary">
            <div class="visionary-title">Founder & Visionary</div>
            <div class="visionary-subtitle">Entrepreneur! Chartered Accountant! Educationist</div>
            <p class="visionary-text">
                Dr CA Narendra Kumar Shyamsukha is a prominent Indian entrepreneur, and educationist based in Kolkata.
                He is the Founder and Chairman of ICA Edu Skills Pvt. Ltd., a leading skill development and manpower
                training organization focused on making Indian youth job-ready.
            </p>
            <p class="visionary-text">
                Under his leadership, the company has grown to over 100+ locations across India, upskilling
                approximately 6 lakh (600,000) youths. He has also been instrumental in franchisee building and
                mentoring EdTech startups.
            </p>

            <div class="visionary-title">Vision</div>
            <p class="visionary-text">
                Dr CA N.K Shyamsukha focuses on bridging the gap between education and industry demands by equipping
                young professionals with practical, job-ready skills in areas like accounting, finance, taxation, IT,
                and more, contributing to India's "Skill India" initiative.
            </p>

            <div class="visionary-title">Mission</div>
            <p class="visionary-text">
                The mission is shaping careers of the youth of India through vocational training, and placements to make
                them job ready.
            </p>
        </div>

        <div class="section-contact">
            <div class="contact-header">
                <img src="/assets/images/nks-profile-img/head 1.webp" alt="Profile Picture">
                <h2>Get In Touch</h2>
            </div>
            <hr class="separator">
            <div class="contact-detail">
                <p>Contact Number</p>
                <a href="tel:9830027970" target="_blank">+91-9830027970</a>
            </div>

            <div class="contact-detail">
                <p>Email</p>
                <a href="mailto:shyamsukha@icagroup.in" target="_blank">shyamsukha@icagroup.in</a>
            </div>
            <div class="contact-detail">
                <p>Address</p>
                <a href="https://maps.app.goo.gl/5xHmRXDBF3AM5AZU9" target="_blank">EcoCentre Business Park, 14th Floor,
                    EM Block, Sector V, Salt Lake, Kolkata, West Bengal 700091</a>
            </div>
        </div>

        <div class="section-expertise">
            <div class="expertise-title">Business Verticals I Manage</div>
            <p>ICA Edu Skills offering Job Guaranteed Courses - Skilling / Upskilling Online/Offline - 100+ locations
                pan India in Accounts, Finance, GST, ITR, SAP, Zoho Books, Advance Excel, Digital Marketing, Capital
                Market  Have trained 6 lac + people in {{ $foundationAge }} years.</p>
            <img src="/assets/images/nks-profile-img/img-1.webp" alt="" class="businesse-img">
            <div class="gallery-bar" style="background-color: #deebfd; padding: 15px; border-radius: 5px;">
                <h4 style="text-align: center;font-size: 30px;color: #002d9f;margin-top: 4px;margin-bottom: 23px;">ICA
                    Support Team</h4>
                <!-- <img src="/assets/images/nks-profile-img/nks-img-3.webp" alt="" class="businesse-img"> -->
                <img src="/assets/images/nks-profile-img/img-4.webp" alt="" class="businesse-img"
                    style="margin-bottom: 10px;">
                <img src="/assets/images/nks-profile-img/img-5.webp" alt="" class="businesse-img">
            </div>

        </div>

        <div class="section-help">
            <div class="help-title">How Can I Help</div>

            <div class="tally-wrapper">
                <!-- COLLAPSED -->
                <div class="tally-card collapsed">
                    <div class="left">
                        <span class="title">Empowering University and College for AEDP, skills & internship</span>
                    </div>

                    <button class="btn" onclick="toggleTally(this)">Learn More</button>
                </div>
                <!-- EXPANDED -->
                <div class="tally-card expanded">
                    <div class="top-row">
                        <!-- <img src="tally-logo.png" class="logo-lg" alt="Tally"> -->
                        <h4
                            style="color: #002d9f; margin-left: 15px; font-size: 0.9rem; margin-top: 0; margin-bottom: 0;">
                            Empowering University and College for AEDP, skills & internship</h4>
                        <button class="btn" onclick="toggleTally(this)">Close</button>
                    </div>
                    <div style="border-radius: 2.75rem;">
                        <div
                            style="background-color: #e5e7eb; border-bottom-left-radius: 26px; overflow: hidden; border-bottom-right-radius: 26px; overflow: hidden;">
                            <img src="/assets/images/nks-profile-img/internship-img-empowering.webp"
                                style="width: 100%; height: 100%; object-fit: cover; display: block;"
                                alt="Placeholder image for the card">
                        </div>
                        <div style="padding: 5px 20px; text-align: left;">
                            <h5 style="font-size: 1.3rem;font-weight: 800;color: #0639a5;margin-bottom: 0.75rem;margin-top: 0;letter-spacing: 0px;line-height: 26px;margin-bottom: 14px; margin-top: 25px;">
                                Empowering Degree by making JOB ready using </h5>
                            <h6 style="margin: 0; padding: 0; color: #1004a7; font-size: 1rem; font-weight: 600;">15 Tech tools </h6>
                            <h6 style="margin: 0; padding: 0; color: #1004a7; font-size: 1rem; font-weight: 600;">1 years internship with stipend </h6>
                            <h6 style="margin: 0; padding: 0; color: #1004a7; font-size: 1rem; font-weight: 600;">4 certificates SAP, ZOHO, Cambridge, ICA </h6>
                            <h6 style="margin: 0; padding: 0; color: #1004a7; font-size: 1rem; font-weight: 600;">ICA SmartLab - Simulation of govt sites like GST, ITR, TDS, ESI, PF, MCA</h6>
                            <h6 style="margin-top: 15px; padding: 0; color: #3e3e3e; font-size: 1rem; font-weight: 600;">In field of Finance, Accounts, Taxation, Data Analytics, Digital Matketing.</h6>
                            <img src="/assets/images/nks-profile-img/all-universities-logo.webp" style="width: 100%;height: 100%;object-fit: cover;display: block;border-radius: 7px;box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;" alt="Placeholder image for the card">
                        </div>
                    </div>
                </div>
            </div>

            <div class="tally-wrapper">
                <!-- COLLAPSED -->
                <div class="tally-card collapsed">
                    <div class="left">
                        <span class="title">Save 15 Lac/100 Employee</span>
                    </div>
                    <button class="btn" onclick="toggleTally(this)">Learn More</button>
                </div>
                <!-- EXPANDED -->
                <div class="tally-card expanded">
                    <div class="top-row">
                        <!-- <img src="tally-logo.png" class="logo-lg" alt="Tally"> -->
                        <h4
                            style="color: #002d9f; margin-left: 15px; font-size: 0.9rem; margin-top: 0; margin-bottom: 0;">
                            Save 15 Lac/100 Employee</h4>
                        <button class="btn" onclick="toggleTally(this)">Close</button>
                    </div>
                    <div style="border-radius: 2.75rem;">
                        <div
                            style="background-color: #e5e7eb; border-bottom-left-radius: 26px; overflow: hidden; border-bottom-right-radius: 26px; overflow: hidden;">
                            <img src="/assets/images/nks-profile-img/badge.webp"
                                style="width: 100%; height: 100%; object-fit: cover; display: block;"
                                alt="Placeholder image for the card">
                        </div>
                        <div style="padding: 1.5rem;text-align: center;">
                            <a href="https://youtu.be/lNPojFthyD4" class="buy-btn" target="_blank">
                                <i class="ri-youtube-fill"></i>
                                <span>Tap To Watch</span>
                            </a>
                            <a href="tel:+9147184334" class="buy-btn" target="_blank">
                                <i class="ri-phone-fill"></i>
                                <span>Book 29 min E-Meeting</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tally-wrapper">
                <div class="tally-card collapsed">
                    <div class="left">
                        <span class="title">Get manpower in accounts, Finance & Data analytics, MIS</span>
                    </div>
                    <button class="btn" onclick="toggleTally(this)">Learn More</button>
                </div>
                <!-- EXPANDED -->
                <div class="tally-card expanded">
                    <div class="top-row">
                        <!-- <img src="tally-logo.png" class="logo-lg" alt="Tally"> -->
                        <h4 style="color: #002d9f; margin-left: 15px; font-size: 0.9rem; margin-top: 0; margin-bottom: 0;">Get manpower in accounts, Finance & Data analytics, MIS</h4>
                        <button class="btn" onclick="toggleTally(this)">Close</button>
                    </div>
                    <div style="border-radius: 2.75rem;">
                        <div
                            style="background-color: #e5e7eb; border-bottom-left-radius: 26px; overflow: hidden; border-bottom-right-radius: 26px; overflow: hidden;">
                            <img src="/assets/images/nks-profile-img/india-map.webp"
                                style="width: 100%; height: 100%; object-fit: cover; display: block;"
                                alt="Placeholder image for the card">
                        </div>
                        <h5
                            style="font-size: 1.3rem;font-weight: 600;color: #0639a5;margin-bottom: 0.75rem; margin-top: 42px; letter-spacing: 0px;line-height: 26px; margin-bottom: 27px; margin-left: 30px; margin-right: 30px;">
                            Hire trained manpower in Accounts, Finance, Tax. Expert in Tally, SAP, Zoho, Excel, GST,
                            Accounts Finalisation, ITR in 100+ cities.</h5>
                        <div style="padding: 1.5rem;text-align: center;">
                            <a href="https://tinyurl.com/MPRI001O" class="buy-btn" target="_blank">
                                <i class="ri-links-line"></i>
                                <span>Drop Your Details</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tally-wrapper">
                <!-- COLLAPSED -->
                <div class="tally-card collapsed">
                    <div class="left">
                        <span class="title">Franchise Opportunities</span>
                    </div>

                    <button class="btn" onclick="toggleTally(this)">Learn More</button>
                </div>
                <!-- EXPANDED -->
                <div class="tally-card expanded">
                    <div class="top-row">
                        <!-- <img src="tally-logo.png" class="logo-lg" alt="Tally"> -->
                        <h4
                            style="color: #002d9f; margin-left: 15px; font-size: 0.9rem; margin-top: 0; margin-bottom: 0;">
                            Franchise Opportunities</h4>
                        <button class="btn" onclick="toggleTally(this)">Close</button>
                    </div>
                    <div style="border-radius: 2.75rem;">
                        <div
                            style="background-color: #e5e7eb; border-bottom-left-radius: 26px; overflow: hidden; border-bottom-right-radius: 26px; overflow: hidden;">
                            <img src="/assets/images/nks-profile-img/prosperity-1.webp"
                                style="width: 100%; height: 100%; object-fit: cover; display: block;"
                                alt="Placeholder image for the card">
                        </div>
                        <div style="text-align: center;">
                            <!-- <h5 style="font-size: 1.3rem;font-weight: 600;color: #0639a5;margin-bottom: 0.75rem;margin-top: 0;letter-spacing: 0px;line-height: 26px;margin-bottom: 27px; margin-top: 25px;">
                                Spread Employability by skill training in your town. </h5> -->
                                <h5 style="font-size: 1.3rem;font-weight: 600;color: #0639a5;margin-bottom: 0.75rem;margin-top: 0;letter-spacing: 0px;line-height: 26px;margin-bottom: 27px; margin-top: 25px;">
                                Spread Employability by skill training with BBA & MBA programs <br><br>Skills + Internship + Degree = JOB </h5>
                            <a href="https://www.icajobguarantee.com/franchise-opportunity" class="buy-btn"
                                target="_blank">
                                <i class="ri-links-line"></i>
                                <span>Know More</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tally-wrapper">
                <!-- COLLAPSED -->
                <div class="tally-card collapsed">
                    <div class="left">
                        <span class="title">CSR - Infinite Benefits</span>
                    </div>

                    <button class="btn" onclick="toggleTally(this)">Learn More</button>
                </div>
                <!-- EXPANDED -->
                <div class="tally-card expanded">
                    <div class="top-row">
                        <!-- <img src="tally-logo.png" class="logo-lg" alt="Tally"> -->
                        <h4
                            style="color: #002d9f; margin-left: 15px; font-size: 0.9rem; margin-top: 0; margin-bottom: 0;">
                            CSR - Infinite Benefits</h4>
                        <button class="btn" onclick="toggleTally(this)">Close</button>
                    </div>
                    <div style="border-radius: 2.75rem;">
                        <div
                            style="background-color: #e5e7eb; border-bottom-left-radius: 26px; overflow: hidden; border-bottom-right-radius: 26px; overflow: hidden;">
                            <img src="/assets/images/nks-profile-img/csr-img.webp"
                                style="width: 100%; height: 100%; object-fit: cover; display: block;"
                                alt="Placeholder image for the card">
                        </div>
                        <div style="text-align: center;">
                            <h5
                                style="font-size: 1.3rem;font-weight: 800;color: #0639a5;margin-bottom: 0.75rem;margin-top: 0;letter-spacing: 0px;line-height: 26px;margin-bottom: 27px; margin-top: 25px;">
                                Teach fishing, instead of giving fish</h5>
                            <a href="/assets/images/nks-profile-img/pdf/csr-brochure-vertical-24-12-2025.pdf" download
                                class="buy-btn">
                                <i class="ri-download-cloud-2-line"></i>
                                <span>Download Brochure</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tally-wrapper">
                <!-- COLLAPSED -->
                <div class="tally-card collapsed">
                    <div class="left">
                        <span class="title">Automation of Accountants’ Recruitment</span>
                    </div>

                    <button class="btn" onclick="toggleTally(this)">Learn More</button>
                </div>
                <!-- EXPANDED -->
                <div class="tally-card expanded">
                    <div class="top-row">
                        <!-- <img src="tally-logo.png" class="logo-lg" alt="Tally"> -->
                        <h4
                            style="color: #002d9f; margin-left: 15px; font-size: 0.9rem; margin-top: 0; margin-bottom: 0;">
                            Automation of Accountants’ Recruitment</h4>
                        <button class="btn" onclick="toggleTally(this)">Close</button>
                    </div>
                    <div style="border-radius: 2.75rem;">
                        <div
                            style="background-color: #e5e7eb; border-bottom-left-radius: 26px; overflow: hidden; border-bottom-right-radius: 26px; overflow: hidden;">

                            <div class="video-card" id="videoCard">
                                <img src="/assets/images/nks-profile-img/ca.webp" alt="Video thumbnail"
                                    class="video-thumb">
                                <a href="https://www.youtube.com/embed/AimO8wxsoqE?start=26&autoplay=1&rel=0"
                                    class="play-btn" id="playVideo" aria-label="Play video">
                                    <span></span>
                                </a>
                            </div>


                        </div>
                        <div style="text-align: center;">
                            <h4
                                style="font-size: 1.3rem;font-weight: 800;color: #0639a5;letter-spacing: 0px;line-height: 26px;margin-bottom: 0px;margin-top: 25px;text-align: left; margin-left: 10px;">
                                Employability Test - CA</h4>
                            <h5
                                style="color: #2939a5; margin-top: 12px; font-size: 1rem; margin-bottom: 5px; text-align: left; margin-left: 10px;">
                                Struggling to Identify the Right Candidates?</h5>
                            <p style="color: #2939a5; margin-top: 12px; text-align: left; margin-left: 10px;">In today’s
                                fast-paced recruitment environment, especially in Accounting and Taxation, hiring the
                                right talent can be a challenge.</p>
                            <ul class="list-disc">
                                <li><i class="ri-checkbox-circle-fill"></i>Time-consuming interviews</li>
                                <li><i class="ri-checkbox-circle-fill"></i>Lack of subject matter expertise in
                                    evaluators</li>
                                <li><i class="ri-checkbox-circle-fill"></i>Poor evaluation processes</li>
                                <li><i class="ri-checkbox-circle-fill"></i>Hiring mismatches wasting time resources</li>
                            </ul>
                        </div>
                    </div>
                    <div style="border-radius: 2.75rem;">
                        <div
                            style="background-color: #e5e7eb; border-bottom-left-radius: 26px; overflow: hidden; border-bottom-right-radius: 26px; overflow: hidden;">

                            <div class="video-card" id="videoCard">
                                <img src="/assets/images/nks-profile-img/et-thums.webp" alt="Video thumbnail"
                                    class="video-thumb">
                                <a href="https://www.youtube.com/watch?v=8zXzWFHrHGM" class="play-btn" id="playVideo"
                                    aria-label="Play video">
                                    <span></span>
                                </a>
                            </div>

                        </div>
                        <div style="text-align: center;">
                            <h4
                                style="font-size: 1.3rem;font-weight: 800;color: #0639a5;letter-spacing: 0px;line-height: 26px;margin-bottom: 0px;margin-top: 25px;text-align: left; margin-left: 10px;">
                                Employability Test - Employers</h4>
                            <h5
                                style="color: #2939a5; margin-top: 12px; font-size: 1rem; margin-bottom: 5px; text-align: left; margin-left: 10px;">
                                Introducing ICA’s Employability Test</h5>
                            <p style="color: #2939a5; margin-top: 12px; text-align: left; margin-left: 10px;">A digital,
                                smart assessment platform that simplifies and strengthens the recruitment process for
                                Accounting and Taxation roles.</p>
                            <ul class="list-disc">
                                <li><i class="ri-checkbox-circle-fill"></i>Time-consuming interviews</li>
                                <li><i class="ri-checkbox-circle-fill"></i>Lack of subject matter expertise in
                                    evaluators</li>
                                <li><i class="ri-checkbox-circle-fill"></i>Poor evaluation processes</li>
                                <li><i class="ri-checkbox-circle-fill"></i>Hiring mismatches wasting time resources</li>
                            </ul>
                            <a href="https://www.employabilitytest.com/" target="_blank" class="buy-btn">
                                <i class="ri-arrow-right-up-line"></i>
                                <span>Learn More</span>
                            </a>
                        </div>

                    </div>
                </div>
            </div>

            <div class="tally-wrapper">
                <div class="tally-card collapsed">
                    <div class="left">
                        <span class="title">Train your team</span>
                    </div>

                    <button class="btn" onclick="toggleTally(this)">Learn More</button>
                </div>

                <div class="tally-card expanded">
                    <div class="top-row">
                        <h4 style="color: #002d9f; margin-left: 15px; font-size: 0.9rem; margin-top: 0; margin-bottom: 0;">Train your team</h4>
                        <button class="btn" onclick="toggleTally(this)">Close</button>
                    </div>

                    <div style="border-radius: 2.75rem;">
                        <div
                            style="background-color: #e5e7eb; border-bottom-left-radius: 26px; overflow: hidden; border-bottom-right-radius: 26px; overflow: hidden;">
                            <img src="/assets/images/nks-profile-img/manpower-2.webp"
                                style="width: 100%; height: 100%; object-fit: cover; display: block;"
                                alt="Placeholder image for the card">
                        </div>
                        <div style="text-align: center;">
                            <ul style="text-align: left; color:#002c8b; font-size: 1.1rem;">
                                <li>Improve productivity of your man power upto 33%.</li>
                                <li>Train your man power online.</li>
                            </ul>
                            <a href="tel:7021106826" class="buy-btn" target="_blank">
                                <i class="ri-phone-fill"></i>
                                <span>Tap to Call</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>




            <!-- <div class="tally-wrapper">
                <div class="tally-card collapsed">
                    <div class="left">
                        <span class="title">Get manpower in accounts, Finance & Data analytics, MIS</span>
                    </div>
                    <button class="btn" onclick="toggleTally(this)">Learn More</button>
                </div>
                
                <div class="tally-card expanded">
                    <div class="top-row">
                        
                        <h4 style="color: #002d9f; margin-left: 15px; font-size: 0.9rem; margin-top: 0; margin-bottom: 0;">Get manpower in accounts, Finance & Data analytics, MIS</h4>
                        <button class="btn" onclick="toggleTally(this)">Close</button>
                    </div>
                    <div style="border-radius: 2.75rem;">
                        <div
                            style="background-color: #e5e7eb; border-bottom-left-radius: 26px; overflow: hidden; border-bottom-right-radius: 26px; overflow: hidden;">
                            <img src="/assets/images/nks-profile-img/india-map.webp"
                                style="width: 100%; height: 100%; object-fit: cover; display: block;"
                                alt="Placeholder image for the card">
                        </div>
                        <h5
                            style="font-size: 1.3rem;font-weight: 600;color: #0639a5;margin-bottom: 0.75rem; margin-top: 42px; letter-spacing: 0px;line-height: 26px; margin-bottom: 27px; margin-left: 30px; margin-right: 30px;">
                            Hire trained manpower in Accounts, Finance, Tax. Expert in Tally, SAP, Zoho, Excel, GST,
                            Accounts Finalisation, ITR in 100+ cities.</h5>
                        <div style="padding: 1.5rem;text-align: center;">
                            <a href="https://tinyurl.com/MPRI001O" class="buy-btn" target="_blank">
                                <i class="ri-links-line"></i>
                                <span>Drop Your Details</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div> -->

            


            


            <!-- <div class="tally-wrapper">
                <div class="tally-card collapsed">
                    <div class="left">
                        <span class="title">Helping colleges make students employable with paid internships</span>
                    </div>

                    <button class="btn" onclick="toggleTally(this)">Learn More</button>
                </div>

                <div class="tally-card expanded">
                    <div class="top-row">
                        <h4
                            style="color: #002d9f; margin-left: 15px; font-size: 0.9rem; margin-top: 0; margin-bottom: 0;">
                            Helping colleges make students employable with paid internships</h4>
                        <button class="btn" onclick="toggleTally(this)">Close</button>
                    </div>
                    <div style="border-radius: 2.75rem;">
                        <div
                            style="background-color: #e5e7eb; border-bottom-left-radius: 26px; overflow: hidden; border-bottom-right-radius: 26px; overflow: hidden;">
                            <img src="/assets/images/nks-profile-img/banne1r.webp"
                                style="width: 100%; height: 100%; object-fit: cover; display: block;"
                                alt="Placeholder image for the card">
                        </div>
                        <div style="text-align: center;">
                            <h5
                                style="font-size: 1rem;font-weight: 600;color: #0639a5;margin-bottom: 0.75rem;margin-top: 0;letter-spacing: 0px;line-height: 26px;margin-bottom: 27px; margin-top: 25px; padding: 12px;">
                                We deliver internship embedded UG/ PG program in various universities. Practical
                                training + 1 year paid internship to make students employable. And we do connect them
                                with industry</h5>.
                            <a href="https://www.skillvarsity.in/" class="buy-btn" target="_blank">
                                <i class="ri-links-line"></i>
                                <span>Contact to Know More</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div> -->


            


            


            
            <!-- <div style="border-radius: 2.75rem; border: 2px solid #162a84; background-color: #deebfd; box-shadow: 0 20px 25px -5px #dae4ff, 0 10px 10px -5px #dbe5ff; overflow: hidden;width: 100%; margin-bottom: 16px;">
            <div style="background-color: #e5e7eb; border-top-left-radius: 0.75rem;">
                <img src="/assets/images/nks-profile-img/manpower-2.webp" style="width: 100%; height: 100%; object-fit: cover; display: block;" alt="Placeholder image for the card">
            </div>
            <div style="padding: 1.5rem;text-align: center;">
                
                <ul style="text-align: left; color: #001277; font-size: 1.2rem;">
                    <li>Improve Productivity of your man power upto 33%.</li>
                    <li>Train your man power online.</li>
                </ul>
                <a href="tel:7021106826" class="buy-btn" target="_blank">
                    <i class="ri-phone-fill"></i>
                    <span>Tap To Call</span>
                </a>
            </div>
        </div> -->

            <!-- <div style="border-radius: 2.75rem; border: 2px solid #162a84; background-color: #deebfd; box-shadow: 0 20px 25px -5px #dae4ff, 0 10px 10px -5px #dbe5ff; overflow: hidden;width: 100%; margin-bottom: 16px;">
            <h5 style="font-size: 1.3rem;font-weight: 600;color: #0639a5;margin-bottom: 0.75rem; margin-top: 42px; letter-spacing: 0px;line-height: 26px; margin-bottom: 27px; margin-left: 30px; margin-right: 30px;">Hire trained manpower  in accounts, finance, tax. Expert in Tally, SAP, ZOHO, excel, GST, Accounts Finaisation, ITR in 100+ cities.</h5>
            <div style="background-color: #e5e7eb; border-top-left-radius: 0.75rem;">
                <img src="/assets/images/nks-profile-img/india-map.webp" style="width: 100%; height: 100%; object-fit: cover; display: block;"alt="Placeholder image for the card">
            </div>
            <div style="padding: 1.5rem;text-align: center;">
                <a href="https://tinyurl.com/MPRI001O" class="buy-btn" target="_blank">
                    <i class="ri-links-line"></i>
                    <span>Drop Your Details</span>
                </a>
            </div>
        </div> -->

            <!-- <div style="border-radius: 2.75rem; border: 2px solid #162a84; background-color: #deebfd; box-shadow: 0 20px 25px -5px #dae4ff, 0 10px 10px -5px #dbe5ff; overflow: hidden;width: 100%; margin-bottom: 16px;">
            <div style="background-color: #e5e7eb; border-top-left-radius: 0.75rem;">
                <img src="/assets/images/nks-profile-img/badge.webp" style="width: 100%; height: 100%; object-fit: cover; display: block;" alt="Placeholder image for the card">
            </div>
            <div style="padding: 1.5rem;text-align: center;">
                <a href="https://youtu.be/lNPojFthyD4" class="buy-btn" target="_blank">
                    <i class="ri-youtube-fill"></i>
                    <span>Tap To Watch</span>
                </a>
                <a href="tel:+9147184334" class="buy-btn" target="_blank">
                    <i class="ri-phone-fill"></i>
                    <span>Book 29 min E-Meeting</span>
                </a>
            </div>
        </div> -->

            <!-- <div style="border-radius: 2.75rem; border: 2px solid #162a84; background-color: #deebfd; box-shadow: 0 20px 25px -5px #dae4ff, 0 10px 10px -5px #dbe5ff; overflow: hidden;width: 100%; margin-bottom: 16px;">
            <div style="background-color: #e5e7eb; border-top-left-radius: 0.75rem;">
                <img src="/assets/images/nks-profile-img/prosperity-1.webp" style="width: 100%; height: 100%; object-fit: cover; display: block;" alt="Placeholder image for the card">
            </div>
            <div style="padding: 1.5rem;text-align: center;">
                <h5 style="font-size: 1.3rem;font-weight: 600;color: #0639a5;margin-bottom: 0.75rem;margin-top: 0;letter-spacing: 0px;line-height: 26px;margin-bottom: 27px;">Spread Employability by skill training in your town. </h5>.
                <a href="https://www.icajobguarantee.com/franchise-opportunity" class="buy-btn" target="_blank">
                    <i class="ri-links-line"></i>
                    <span>Know More</span>
                </a>
            </div>
        </div> -->

            <!-- <div style="border-radius: 2.75rem; border: 2px solid #162a84; background-color: #deebfd; box-shadow: 0 20px 25px -5px #dae4ff, 0 10px 10px -5px #dbe5ff; overflow: hidden;width: 100%; margin-bottom: 16px;">
            <div style="background-color: #e5e7eb; border-top-left-radius: 0.75rem;">
                <img src="/assets/images/nks-profile-img/csr-img.webp" style="width: 100%; height: 100%; object-fit: cover; display: block;" alt="Placeholder image for the card">
            </div>
            <div style="padding: 1.5rem;text-align: center;">
                <h5 style="font-size: 1.3rem;font-weight: 800;color: #0639a5;margin-bottom: 0.75rem;margin-top: 0;letter-spacing: 0px;line-height: 26px;margin-bottom: 27px;">Teach fishing, instead of giving fish</h5>
                <a href="/assets/images/nks-profile-img/pdf/csr-brochure-vertical-24-12-2025.pdf" download class="buy-btn">
                    <i class="ri-download-cloud-2-line"></i>
                    <span>Download Brochure</span>
                </a>
            </div>
        </div> -->
        </div>

        <div class="section-awards">
            <div class="awards-title">Awards & Recognition</div>
            <div class="awards-gallery">
                <img src="/assets/images/nks-profile-img/awards6.webp" alt="Award 6" class="award-image">
                <img src="/assets/images/nks-profile-img/awards1.webp" alt="Award 1" class="award-image">
                <img src="/assets/images/nks-profile-img/awards2.webp" alt="Award 2" class="award-image">
                <img src="/assets/images/nks-profile-img/awards3.webp" alt="Award 3" class="award-image">
                <img src="/assets/images/nks-profile-img/awards4.webp" alt="Award 4" class="award-image">
                <img src="/assets/images/nks-profile-img/awards5.webp" alt="Award 5" class="award-image">
                <img src="/assets/images/nks-profile-img/awards7.webp" alt="Award 5" class="award-image">
                <img src="/assets/images/nks-profile-img/awards8.webp" alt="Award 6" class="award-image">
            </div>
        </div>

        <div class="section-social">
            <div class="social-link-title">Social Media Links</div>
            <a href="https://www.instagram.com/icaeduskills/" target="_blank" class="social-link">
                <div class="social-icon icon-instagram"><i class="fab fa-instagram"></i></div>
                @icaeduskills
            </a>

            <!-- <a href="https://youtube.com/@drnarendrakumar" target="_blank" class="social-link">
            <div class="social-icon icon-youtube"><i class="fab fa-x-twitter"></i></div>
            @drnarendrakumar
        </a> -->

            <a href="https://www.facebook.com/ICAJobguarantee" target="_blank" class="social-link">
                <div class="social-icon icon-linkedin"><i class="fab fa-linkedin-in"></i></div>
                @ICAJobguarantee
            </a>

            <a href="https://www.linkedin.com/feed/" target="_blank" class="social-link">
                <div class="social-icon icon-facebook"><i class="fab fa-facebook-f"></i></div>
                @ICA LinkedIn
            </a>
        </div>

        <div class="section-schedule">
            <div class="schedule-title">Schedule A Meeting</div>
            <div class="schedule-description">
                Let's find out how we can help each other in terms of career, growth and planning... in terms
            </div>

            <a href="https://wa.me/9830027970" target="_blank" class="buy-btn">
                <i class="ri-whatsapp-line"></i>
                <span>Schedule via WhatsApp</span>
            </a>
            <br>
            <a href="https://vcard.link/card/DvaP.vcf" class="buy-btn-2">
                <i class="ri-file-download-line"></i>
                <span>Save Contact</span>
            </a>
        </div>
    </div>

    <script>
        function toggleTally(button) {
            const wrapper = button.closest('.tally-wrapper');
            const collapsed = wrapper.querySelector('.collapsed');
            const expanded = wrapper.querySelector('.expanded');

            const isCollapsedVisible = collapsed.style.display !== 'none';

            collapsed.style.display = isCollapsedVisible ? 'none' : 'flex';
            expanded.style.display = isCollapsedVisible ? 'flex' : 'none';
        }


        document.getElementById("videoCard").onclick = function () {
            const videoURL = this.getAttribute("data-video");
            this.innerHTML = `
            <iframe src="${videoURL}"
                frameborder="0"
                allow="autoplay; encrypted-media"
                allowfullscreen
                style="width:100%; height:100%;">
            </iframe>
            `;
        };

    </script>

</body>

</html>