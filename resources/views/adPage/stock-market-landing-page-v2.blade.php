<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>
    {{ isset($contentMain->title) ? $contentMain->title : 'Accounts | Finance | Taxation | Courses | Training Institute' }}
  </title>
  <meta name="description"
    content="{{ isset($contentMain->meta_description) ? $contentMain->meta_description : '' }}" />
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
  <link href="{{ url('assets/css/owl.carousel.css') }}" rel="stylesheet">
  <link href="{{ url('assets/css/meanmenu.css') }}" rel="stylesheet">
  <link href="{{ url('assets/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ url('assets/css/video.min.css') }}" rel="stylesheet">
  <link href="{{ url('assets/css/lightbox.css') }}" rel="stylesheet">
  <link href="{{ url('assets/css/progess.css') }}" rel="stylesheet">
  <link href="{{ url('assets/css/animate.min.css') }}" rel="stylesheet">
  <link href="{{ url('assets/css/ads.css') }}" rel="stylesheet">
  <link href="{{ url('assets/frontend/stock-market-courses/css/main.css') }}" rel="stylesheet">
  <link href="{{ url('assets/css/responsive.css') }}" rel="stylesheet">
  <link href="{{ url('assets/css/colors/color-7.css') }}" rel="alternate stylesheet" type="text/css" title="color-7">
  @yield('style')
  <style>
    /* ============================================================
     BRAND TOKENS — matched to icajobguarantee.com/assets/css/style.css
     Primary #393185 indigo, #616dfd periwinkle, Roboto, gradient CTA
     ============================================================ */
    @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap');

    :root {
      --brand: #393185;
      /* ICA primary indigo */
      --brand-2: #616dfd;
      /* ICA periwinkle */
      --grad: linear-gradient(to right, #616dfd 0%, #393185 51%, #616dfd 100%);
      --grad-hover: linear-gradient(to right, #393185 0%, #616dfd 51%, #393185 100%);
      --accent: #616dfd;
      /* alias so existing rules stay on-brand */
      --accent-dk: #393185;
      --green: #1E8E5A;
      /* success / ticks */
      --ink: #333333;
      --muted: #777777;
      --line: #E6E7F2;
      --bg: #F5F5FB;
      --card: #FFFFFF;
      --star: #ffc926;
      --wa: #128C7E;
      --radius: 8px;
      --radius-sm: 4px;
      --shadow: 0 8px 24px rgba(57, 49, 133, .09);
      --shadow-lg: 0 16px 44px rgba(57, 49, 133, .17);
      --wrap: 1200px;
      --form-w: 400px;
      --font: 'Roboto', -apple-system, 'Segoe UI', Arial, sans-serif;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0
    }

    html {
      scroll-behavior: smooth
    }

    body {
      font-family: var(--font);
      color: var(--ink);
      background: var(--bg);
      line-height: 1.5;
      -webkit-font-smoothing: antialiased
    }

    img {
      max-width: 100%;
      display: block
    }

    a {
      color: inherit;
      text-decoration: none
    }

    .btn-grad {
      background: var(--grad);
      background-size: 200% auto;
      color: #fff !important;
      transition: background-position .6s ease
    }

    .btn-grad:hover {
      background-position: right center
    }

    /* ---------- Top bar (white nav, ICA style) ---------- */
    .topbar {
      background: #fff;
      border-bottom: 1px solid var(--line);
      position: sticky;
      top: 0;
      z-index: 40
    }

    .topbar .wrap {
      max-width: var(--wrap);
      margin: 0 auto;
      padding: 10px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px
    }

    .brandline {
      display: flex;
      align-items: center;
      gap: 12px
    }

    .brandline img {
      height: 46px;
      width: auto
    }

    .brandline .mark {
      width: 34px;
      height: 34px;
      border-radius: 6px;
      background: var(--brand);
      color: #fff;
      display: grid;
      place-items: center;
      font-weight: 900;
      font-size: 13px
    }

    .callcta {
      display: flex;
      align-items: center;
      gap: 10px;
      font-weight: 500;
      font-size: 14px;
      color: var(--muted)
    }

    .callcta a {
      padding: 9px 18px;
      border-radius: var(--radius-sm);
      white-space: nowrap;
      font-weight: 700;
      font-size: 14px
    }

    /* ---------- Layout: 2 grids ---------- */
    .shell {
      max-width: var(--wrap);
      margin: 0 auto;
      padding: 26px 20px 60px
    }

    .grid {
      display: grid;
      grid-template-columns: 1fr var(--form-w);
      gap: 34px;
      align-items: start
    }

    /* ---------- LEFT: content ---------- */
    .left>section {
      margin-bottom: 34px
    }

    .eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-size: 12.5px;
      font-weight: 700;
      letter-spacing: .12em;
      text-transform: uppercase;
      color: var(--brand);
      background: #EEF0FF;
      border: 1px solid #D7DBFF;
      padding: 6px 12px;
      border-radius: var(--radius-sm)
    }

    h1 {
      font-size: clamp(28px, 4.6vw, 38px);
      line-height: 1.12;
      letter-spacing: -.5px;
      color: var(--brand);
      margin: 14px 0 10px;
      font-weight: 800
    }

    .subhead {
      font-size: clamp(16px, 2.4vw, 19px);
      color: var(--muted);
      font-weight: 500;
      max-width: 66ch
    }

    .trustbar {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-top: 18px
    }

    .trustbar .pill {
      display: flex;
      align-items: center;
      gap: 7px;
      background: var(--card);
      border: 1px solid var(--line);
      padding: 9px 13px;
      border-radius: 999px;
      font-size: 13.5px;
      font-weight: 600;
      box-shadow: 0 2px 6px rgba(57, 49, 133, .06)
    }

    .trustbar .pill b {
      color: var(--brand)
    }

    .stars {
      color: var(--star);
      letter-spacing: 1px
    }

    /* stat strip */
    .stats {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 12px;
      margin-top: 22px
    }

    .stat {
      background: var(--card);
      border: 1px solid var(--line);
      border-radius: 12px;
      padding: 16px 12px;
      text-align: center;
      box-shadow: 0 2px 6px rgba(57, 49, 133, .06)
    }

    .stat .n {
      font-size: 20px;
      font-weight: 800;
      color: var(--brand);
      line-height: 1.1
    }

    .stat .l {
      font-size: 12px;
      color: var(--muted);
      margin-top: 4px;
      font-weight: 600
    }

    .card {
      background: var(--card);
      border: 1px solid var(--line);
      border-radius: var(--radius);
      padding: 26px;
      box-shadow: var(--shadow)
    }

    h2 {
      font-size: clamp(21px, 3vw, 27px);
      color: var(--brand);
      letter-spacing: -.3px;
      margin-bottom: 6px;
      font-weight: 800
    }

    .sec-sub {
      color: var(--muted);
      font-size: 15px;
      margin-bottom: 20px
    }

    /* learn list */
    .learn {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px 26px;
      margin-top: 4px
    }

    .learn li {
      list-style: none;
      display: flex;
      gap: 11px;
      font-size: 15px;
      align-items: flex-start
    }

    .learn .tick {
      flex: 0 0 22px;
      width: 22px;
      height: 22px;
      border-radius: 50%;
      background: #E7F5EE;
      color: var(--green);
      display: grid;
      place-items: center;
      font-size: 13px;
      font-weight: 800;
      margin-top: 1px
    }

    .nobg {
      margin-top: 18px;
      font-size: 14px;
      color: var(--muted);
      background: var(--bg);
      border: 1px dashed var(--line);
      border-radius: 10px;
      padding: 12px 14px
    }

    .nobg b {
      color: var(--ink)
    }

    /* curriculum accordions */
    .curriculum {
      display: flex;
      flex-direction: column;
      gap: 10px;
      margin-top: 6px
    }

    .course-acc {
      border: 1px solid var(--line);
      border-radius: 12px;
      background: #fff;
      overflow: hidden;
      transition: box-shadow .18s ease
    }

    .course-acc[open] {
      box-shadow: var(--shadow)
    }

    .course-acc summary {
      list-style: none;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 15px 18px
    }

    .course-acc summary::-webkit-details-marker {
      display: none
    }

    .course-acc summary::after {
      content: "+";
      margin-left: auto;
      font-size: 22px;
      font-weight: 700;
      color: var(--accent-dk);
      line-height: 1;
      flex: 0 0 auto
    }

    .course-acc[open] summary::after {
      content: "\2013"
    }

    .c-idx {
      flex: 0 0 40px;
      width: 40px;
      height: 40px;
      border-radius: 10px;
      background: var(--brand);
      color: #fff;
      display: grid;
      place-items: center;
      font-weight: 800;
      font-size: 15px
    }

    .c-name {
      font-size: 16px;
      font-weight: 800;
      color: var(--brand)
    }

    .c-lvl {
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .06em;
      color: var(--brand-2);
      background: #EAF0F8;
      padding: 4px 10px;
      border-radius: 999px
    }

    .modules {
      margin: 0;
      padding: 4px 18px 18px;
      list-style: none;
      counter-reset: m
    }

    .modules li {
      counter-increment: m;
      position: relative;
      padding: 11px 0 11px 40px;
      border-top: 1px solid var(--line)
    }

    .modules li:before {
      content: counter(m, decimal-leading-zero);
      position: absolute;
      left: 0;
      top: 12px;
      font-size: 12px;
      font-weight: 800;
      color: var(--accent-dk)
    }

    .modules li b {
      display: block;
      font-size: 14.5px;
      color: var(--ink);
      margin-bottom: 2px
    }

    .modules li span {
      font-size: 13px;
      color: var(--muted);
      line-height: 1.5
    }

    /* course cards */
    .courses {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
      margin-top: 6px
    }

    /* trainers */
    .trainers {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 16px
    }

    .trainer {
      border: 1px solid var(--line);
      border-radius: 12px;
      padding: 18px;
      background: #fff
    }

    .trainer .av {
      width: 52px;
      height: 52px;
      border-radius: 50%;
      background: var(--brand);
      color: #fff;
      display: grid;
      place-items: center;
      font-weight: 800;
      font-size: 18px;
      margin-bottom: 12px
    }

    .trainer .av-img {
      width: 64px;
      height: 64px;
      border-radius: 50%;
      object-fit: cover;
      object-position: top center;
      margin-bottom: 12px;
      border: 2px solid var(--line);
      background: var(--bg)
    }

    .trainer h4 {
      font-size: 16px;
      color: var(--brand);
      font-weight: 800
    }

    .trainer .role {
      font-size: 12px;
      color: var(--accent-dk);
      font-weight: 700;
      margin: 2px 0 8px
    }

    .trainer p {
      font-size: 13px;
      color: var(--muted)
    }

    /* testimonials */
    .quotes {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px
    }

    .quote {
      border: 1px solid var(--line);
      border-left: 4px solid var(--accent);
      border-radius: 10px;
      padding: 18px;
      background: #fff
    }

    .quote p {
      font-size: 14px;
      color: var(--ink)
    }

    .who-row {
      display: flex;
      align-items: center;
      gap: 11px;
      margin-top: 14px
    }

    .who-img {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      object-fit: cover;
      object-position: top center;
      flex: 0 0 44px;
      border: 2px solid var(--line);
      background: var(--bg)
    }

    .who-mono {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      flex: 0 0 44px;
      background: var(--brand);
      color: #fff;
      display: grid;
      place-items: center;
      font-weight: 800;
      font-size: 15px
    }

    .quote .who {
      font-size: 13px;
      font-weight: 700;
      color: var(--brand)
    }

    .quote .who span {
      display: block;
      font-weight: 500;
      color: var(--muted);
      font-size: 12px
    }

    /* faq */
    .faq details {
      border: 1px solid var(--line);
      border-radius: 10px;
      background: #fff;
      margin-bottom: 10px;
      overflow: hidden
    }

    .faq summary {
      cursor: pointer;
      list-style: none;
      padding: 15px 18px;
      font-weight: 700;
      color: var(--brand);
      font-size: 15px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px
    }

    .faq summary::-webkit-details-marker {
      display: none
    }

    .faq summary::after {
      content: "+";
      font-size: 22px;
      color: var(--accent-dk);
      font-weight: 700;
      line-height: 1
    }

    .faq details[open] summary::after {
      content: "\2013"
    }

    .faq .a {
      padding: 0 18px 16px;
      font-size: 14px;
      color: var(--muted)
    }

    .faq .a strong {
      color: var(--brand)
    }

    .faq-table-wrap {
      overflow-x: auto;
      margin-top: 12px
    }

    .faq-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 13px;
      min-width: 340px
    }

    .faq-table th {
      background: var(--brand);
      color: #fff;
      text-align: left;
      padding: 9px 12px;
      font-weight: 700
    }

    .faq-table td {
      padding: 9px 12px;
      border-bottom: 1px solid var(--line);
      color: var(--ink)
    }

    .faq-table tbody tr:nth-child(odd) {
      background: #F7F7FC
    }

    /* contact */
    .contact {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px
    }

    .contact .item {
      display: flex;
      gap: 12px;
      align-items: flex-start;
      background: #fff;
      border: 1px solid var(--line);
      border-radius: 10px;
      padding: 14px
    }

    .contact .ic {
      width: 36px;
      height: 36px;
      border-radius: 9px;
      background: #EAF0F8;
      color: var(--brand);
      display: grid;
      place-items: center;
      font-size: 16px;
      flex: 0 0 36px
    }

    .contact .item b {
      display: block;
      font-size: 13px;
      color: var(--brand);
      margin-bottom: 2px
    }

    .contact .item span {
      font-size: 13.5px;
      color: var(--muted)
    }

    /* ---------- RIGHT: sticky form ---------- */
    .formcol {
      position: sticky;
      top: 20px;
      padding: 11px;
      box-shadow: 1px 1px 9px #a5a5a5f5;
      overflow: hidden;
      border-radius: 20px;
    }

    .form {
      background: var(--card);
      border: 1px solid var(--line);
      border-radius: var(--radius);
      box-shadow: var(--shadow-lg);
      overflow: hidden
    }

    .form .head {
      background: var(--brand);
      color: #fff;
      padding: 20px 22px
    }

    .form .head h3 {
      font-size: 19px;
      font-weight: 800;
      letter-spacing: -.2px
    }

    .form .head p {
      font-size: 13px;
      color: #C9D6E8;
      margin-top: 4px
    }

    .form .head .rev {
      margin-top: 10px;
      font-size: 12.5px;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 6px
    }

    .form .body {
      padding: 20px 22px 22px
    }

    .field {
      margin-bottom: 13px
    }

    .field label {
      display: block;
      font-size: 12.5px;
      font-weight: 700;
      color: var(--ink);
      margin-bottom: 5px
    }

    .field input,
    .field select {
      width: 100%;
      padding: 11px 13px;
      border: 1.5px solid var(--line);
      border-radius: 9px;
      font-size: 14.5px;
      font-family: inherit;
      color: var(--ink);
      background: #fff;
      transition: border-color .15s, box-shadow .15s
    }

    .field input:focus,
    .field select:focus {
      outline: none;
      border-color: var(--brand);
      box-shadow: 0 0 0 3px rgba(57, 49, 133, .14)
    }

    .phone {
      display: flex
    }

    .phone .cc {
      flex: 0 0 52px;
      display: grid;
      place-items: center;
      background: var(--bg);
      border: 1.5px solid var(--line);
      border-right: none;
      border-radius: 9px 0 0 9px;
      font-size: 14px;
      font-weight: 700;
      color: var(--muted)
    }

    .phone input {
      border-radius: 0 9px 9px 0
    }

    .consent {
      display: flex;
      gap: 9px;
      align-items: flex-start;
      margin: 6px 0 4px
    }

    .consent input {
      margin-top: 3px;
      flex: 0 0 auto
    }

    .consent label {
      font-size: 11.5px;
      color: var(--muted);
      font-weight: 500;
      line-height: 1.45
    }

    .consent a {
      color: var(--brand);
      text-decoration: underline
    }

    .submit {
      width: 100%;
      margin-top: 12px;
      background: var(--grad);
      background-size: 200% auto;
      color: #fff;
      border: none;
      border-radius: var(--radius-sm);
      padding: 15px;
      font-size: 16px;
      font-weight: 700;
      cursor: pointer;
      letter-spacing: .2px;
      transition: background-position .6s ease, transform .12s;
      box-shadow: 0 6px 18px rgba(57, 49, 133, .32)
    }

    .submit:hover {
      background-position: right center
    }

    .submit:active {
      transform: translateY(1px)
    }

    .form .foot {
      text-align: center;
      font-size: 11.5px;
      color: var(--muted);
      margin-top: 11px
    }

    .err {
      color: #C0392B;
      font-size: 11.5px;
      margin-top: 4px;
      display: none
    }

    .field.invalid input,
    .field.invalid select {
      border-color: #C0392B
    }

    .field.invalid .err {
      display: block
    }

    .success {
      display: none;
      padding: 34px 24px;
      text-align: center
    }

    .success .big {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      background: #E7F5EE;
      color: var(--green);
      display: grid;
      place-items: center;
      font-size: 30px;
      margin: 0 auto 14px
    }

    .success h3 {
      color: var(--brand);
      font-size: 20px;
      margin-bottom: 6px
    }

    .success p {
      color: var(--muted);
      font-size: 14px
    }

    /* ---------- Mobile sticky CTA ---------- */
    .mobcta {
      display: none;
      position: fixed;
      left: 0;
      right: 0;
      bottom: 0;
      z-index: 50;
      background: #fff;
      border-top: 1px solid var(--line);
      padding: 11px 16px calc(11px + env(safe-area-inset-bottom));
      box-shadow: 0 -8px 24px rgba(57, 49, 133, .14)
    }

    .mobcta a {
      display: block;
      text-align: center;
      background: var(--grad);
      background-size: 200% auto;
      color: #fff;
      font-weight: 700;
      padding: 14px;
      border-radius: var(--radius-sm);
      font-size: 16px
    }

    /* ---------- footer ---------- */
    footer {
      background: var(--brand);
      color: #B9C6D9;
      text-align: center;
      padding: 22px 20px;
      font-size: 13px
    }

    /* ============================================================
     RESPONSIVE
     ============================================================ */
    @media (max-width:960px) {
      .grid {
        grid-template-columns: 1fr;
        gap: 24px
      }

      /* form moves up, right under the hero, and un-sticks */
      .formcol {
        position: static;
        order: -1
      }

      .stats {
        grid-template-columns: repeat(3, 1fr)
      }

      .courses,
      .learn,
      .trainers,
      .quotes,
      .contact {
        grid-template-columns: 1fr
      }

      .mobcta {
        display: block
      }

      .shell {
        padding-bottom: 90px
      }
    }

    @media (max-width:520px) {
      .topbar .brandline span.txt {
        display: none
      }

      .stats {
        grid-template-columns: repeat(2, 1fr)
      }

      .callcta span.lbl {
        display: none
      }

      .card {
        padding: 20px
      }
    }

    @media (prefers-reduced-motion:reduce) {
      * {
        scroll-behavior: auto;
        transition: none !important
      }
    }

    :focus-visible {
      outline: 3px solid var(--accent);
      outline-offset: 2px;
      border-radius: 6px
    }
  </style>
</head>

<body>

  <!-- TOP BAR -->
  <div class="topbar">
    <div class="wrap">
      <a class="brandline" href="https://www.icajobguarantee.com/" aria-label="ICA Edu Skills home">
        <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses-v1/images/logo.png"
          alt="ICA Edu Skills" onerror="this.outerHTML='&lt;span class=&quot;mark&quot;&gt;ICA&lt;/span&gt;'">
      </a>
      <div class="callcta">
        <span class="lbl">Talk to a counsellor</span>
        <a class="btn-grad" href="tel:9007544742">&#9742; 90075 44742</a>
      </div>
    </div>
  </div>

  <div class="shell">
    <div class="grid">

      <!-- ================= LEFT: CONTENT ================= -->
      <div class="left">

        <!-- HERO -->
        <section>
          <span class="eyebrow">&#9733; ICA Edu Skills, Dalhousie, Kolkata</span>
          <h1>Learn to Invest &amp; Trade the Stock Market</h1>
          <p class="subhead">A 5-course program by NISM-certified market experts. From market basics to Futures &amp;
            Options, taught step by step.</p>

          <div class="trustbar">
            <span class="pill"><span class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span> <b>4.8</b> from 6,663
              Google Reviews</span>
            <span class="pill">&#128205; Classroom + Live Online</span>
            <span class="pill">&#128197; Weekly/Weekend Batches</span>
            <span class="pill">&#127891; Placement Assistance</span>
          </div>

          <div class="stats">
            <div class="stat">
              <div class="n">7,651</div>
              <div class="l">Students Trained</div>
            </div>
            <div class="stat">
              <div class="n">Offline + Online</div>
              <div class="l">Modes</div>
            </div>
            <div class="stat">
              <div class="n">Live</div>
              <div class="l">Trading Simulation</div>
            </div>
            <div class="stat">
              <div class="n">Placement</div>
              <div class="l">Assistance</div>
            </div>
            <div class="stat">
              <div class="n">Certificate</div>
              <div class="l">On Completion</div>
            </div>
          </div>
        </section>

        <!-- WHAT YOU WILL LEARN (module-level curriculum) -->
        <section class="card">
          <h2>What You Will Learn</h2>
          <p class="sec-sub">A 5-course curriculum that takes you from market basics to advanced derivatives, module by
            module. Tap any course to see its modules.</p>

          <div class="curriculum">

            <details class="course-acc">
              <summary><span class="c-idx">01</span><span class="c-name">Basics of Stock Market</span><span
                  class="c-lvl">Beginner</span></summary>
              <ol class="modules">
                <li><b>Introduction to the Financial Ecosystem</b><span>FIIs and DIIs, role of SEBI and regulators,
                    exchange, depository and settlement systems, risk vs reward.</span></li>
                <li><b>Primary vs Secondary Markets</b><span>IPO process and listing, rights issues and private
                    placements, market liquidity, Nifty 50 and Sensex.</span></li>
                <li><b>Financial Instruments</b><span>Equity and debt, mutual funds and ETFs, hybrid instruments, index
                    funds for long-term investing.</span></li>
                <li><b>Corporate Actions</b><span>Dividends and payouts, stock splits and bonus issues, buybacks, record
                    date and ex-date logic.</span></li>
                <li><b>Initial Public Offering</b><span>The basics, key participants, pricing and valuation,
                    post-listing risks.</span></li>
                <li><b>The Time Value of Money</b><span>Simple vs compound interest, inflation, present vs future value,
                    Rule of 72 and SIP maths.</span></li>
                <li><b>Practical First Steps</b><span>Demat and trading account opening, market vs limit orders, KYC,
                    short-term vs long-term investing.</span></li>
              </ol>
            </details>

            <details class="course-acc">
              <summary><span class="c-idx">02</span><span class="c-name">Macroeconomics</span><span
                  class="c-lvl">Intermediate</span></summary>
              <ol class="modules">
                <li><b>The Pulse of the Economy</b><span>GDP components, real vs nominal GDP, GDP and total market cap,
                    leading indicators like PMIs.</span></li>
                <li><b>The Silent Force: Inflation &amp; Rates</b><span>CPI, WPI and PPI, impact on profit margins,
                    rates and DCF gravity, real interest rate.</span></li>
                <li><b>The Central Bank Playbook</b><span>Repo, reverse repo and CRR, policy mandates, QE vs QT, yield
                    curve analysis.</span></li>
                <li><b>Government &amp; the Open Economy</b><span>Fiscal stimulus, deficits and crowding out, balance of
                    payments and currency, exchange rate impact.</span></li>
                <li><b>Global Commodities &amp; Geopolitics</b><span>Crude oil dynamics, gold and safe havens, risk-on
                    vs risk-off, US Dollar Index and EM correlation.</span></li>
              </ol>
            </details>

            <details class="course-acc">
              <summary><span class="c-idx">03</span><span class="c-name">Fundamental Analysis</span><span
                  class="c-lvl">Intermediate</span></summary>
              <ol class="modules">
                <li><b>The Macro &amp; Industry Lens</b><span>Economic cycles on sectors, defensive vs cyclical,
                    Porter's Five Forces and moats, brand and network effects.</span></li>
                <li><b>Decoding Financial Statements</b><span>Income statement, balance sheet, cash flow and free cash
                    flow, annual reports and notes.</span></li>
                <li><b>Ratio Analysis</b><span>Profitability (ROE, ROCE), valuation (P/E, P/B, EV/EBITDA), solvency and
                    efficiency ratios.</span></li>
                <li><b>Valuation &amp; Margin of Safety</b><span>Intrinsic value vs market price, relative valuation,
                    simplified DCF modelling, margin of safety.</span></li>
                <li><b>Management &amp; Governance</b><span>Capital allocation, promoter shareholding and pledges,
                    related-party transactions, auditor changes.</span></li>
              </ol>
            </details>

            <details class="course-acc">
              <summary><span class="c-idx">04</span><span class="c-name">Technical Analysis</span><span
                  class="c-lvl">Intermediate</span></summary>
              <ol class="modules">
                <li><b>The Building Blocks</b><span>Dow Theory and price action, line, bar and candlestick charts,
                    scalping to swing timeframes, candle patterns.</span></li>
                <li><b>Market Structure &amp; Trend</b><span>Trend identification, support and resistance, trendlines
                    and channels, volume and price confirmation.</span></li>
                <li><b>Patterns, Indicators &amp; Tools</b><span>Reversal and continuation patterns, RSI and
                    Stochastics, moving averages, MACD, Bollinger Bands, Fibonacci.</span></li>
                <li><b>Execution &amp; Psychology</b><span>Position sizing and risk-to-reward, fixed and trailing stop
                    loss, confluence setups, backtesting and journals.</span></li>
              </ol>
            </details>

            <details class="course-acc">
              <summary><span class="c-idx">05</span><span class="c-name">Futures &amp; Options</span><span
                  class="c-lvl">Advanced</span></summary>
              <ol class="modules">
                <li><b>Foundations of Derivatives</b><span>Futures vs forwards, call and put anatomy, order book and
                    specifications, in-the-money vs out-of-the-money.</span></li>
                <li><b>The Greeks &amp; Pricing Dynamics</b><span>Black-Scholes components, Delta, Gamma, Theta and
                    Vega, historical vs implied volatility, time decay.</span></li>
                <li><b>Trading Strategies</b><span>Bull call and bear put spreads, covered calls, straddles, strangles
                    and Iron Condors, index futures hedging.</span></li>
                <li><b>Risk Management &amp; Modern Trading</b><span>Value at Risk and position sizing, 2026 SEBI
                    unified margins, algo builders, live market simulation project.</span></li>
              </ol>
            </details>

          </div>
          <p class="nobg"><b>For beginners to advanced.</b> No finance or maths background needed. Take a single course
            or the full Stock Market Expert bundle.</p>
        </section>

        <!-- TRAINERS -->
        <section class="card">
          <h2>Learn From Market Experts</h2>
          <p class="sec-sub">NISM-certified professionals with decades on the trading desk.</p>
          <div class="trainers">
            <div class="trainer">
              <img class="av-img"
                src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses-v1/images/trainer-1.png"
                alt="Mr. Ravi Honda" loading="lazy"
                onerror="this.outerHTML='&lt;div class=&quot;av&quot;&gt;RH&lt;/div&gt;'">
              <h4>Mr. Ravi Honda</h4>
              <div class="role">20+ Years Experience</div>
              <p>Equity research and advisory across Sharekhan, Angel Broking, IIFL and Motilal Oswal.</p>
            </div>
            <div class="trainer">
              <img class="av-img"
                src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses-v1/images/trainer-2.png"
                alt="Mr. Anish Gandhi" loading="lazy"
                onerror="this.outerHTML='&lt;div class=&quot;av&quot;&gt;AG&lt;/div&gt;'">
              <h4>Mr. Anish Gandhi</h4>
              <div class="role">23 Years Experience</div>
              <p>Capital markets educator; former VP, Corporate Banking at RBL Bank and HDFC Depository.</p>
            </div>
            <div class="trainer">
              <img class="av-img"
                src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses-v1/images/trainer-3.png"
                alt="Snehasish Bhattacharjee" loading="lazy"
                onerror="this.outerHTML='&lt;div class=&quot;av&quot;&gt;SB&lt;/div&gt;'">
              <h4>Snehasish Bhattacharjee</h4>
              <div class="role">14 Years Experience</div>
              <p>MBA, MCOM, CFA, CWM. NISM and NSE-NCFM certified financial market educator.</p>
            </div>
          </div>
        </section>

        <!-- TESTIMONIALS -->
        <section class="card">
          <h2>What Our Students Say</h2>
          <p class="sec-sub">Verified reviews from learners now working across broking and advisory firms.</p>
          <div class="quotes">
            <div class="quote">
              <p>A true 360-degree approach, combining technical, macro and fundamental analysis into clear, actionable
                strategies. A complete roadmap for a disciplined trading career.</p>
              <div class="who-row">
                <img class="who-img"
                  src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/vikas-srivastava.webp"
                  alt="Vikash Srivastava" loading="lazy"
                  onerror="this.outerHTML='&lt;div class=&quot;who-mono&quot;&gt;VS&lt;/div&gt;'">
                <div class="who">Vikash Srivastava<span>Financial Analyst, Tradebull Securities</span></div>
              </div>
            </div>
            <div class="quote">
              <p>The most complete roadmap I have seen for anyone serious about trading, moving seamlessly from macro
                fundamentals to advanced F&amp;O strategies.</p>
              <div class="who-row">
                <img class="who-img"
                  src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/sayan.webp"
                  alt="Sayan Majumder" loading="lazy"
                  onerror="this.outerHTML='&lt;div class=&quot;who-mono&quot;&gt;SM&lt;/div&gt;'">
                <div class="who">Sayan Majumder<span>Option Trader, Excel Stock Broking</span></div>
              </div>
            </div>
            <div class="quote">
              <p>Professional approach to derivatives. Risk-defined strategies, Greeks and volatility, rather than
                directional gambling. A clear roadmap for trading with discipline.</p>
              <div class="who-row">
                <img class="who-img"
                  src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/alok.webp"
                  alt="Aloke Ghorami" loading="lazy"
                  onerror="this.outerHTML='&lt;div class=&quot;who-mono&quot;&gt;AG&lt;/div&gt;'">
                <div class="who">Aloke Ghorami<span>Option Trader, Excel Stock Broking</span></div>
              </div>
            </div>
            <div class="quote">
              <p>Strong focus on fundamental analysis. It equips you to cut through market noise, read balance sheets
                and assess management quality.</p>
              <div class="who-row">
                <img class="who-img"
                  src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/abhijit-dey.webp"
                  alt="Abhijit Dey" loading="lazy"
                  onerror="this.outerHTML='&lt;div class=&quot;who-mono&quot;&gt;AD&lt;/div&gt;'">
                <div class="who">Abhijit Dey<span>Research Analyst, VC Corporate Advisors</span></div>
              </div>
            </div>
            <div class="quote">
              <p>Coming from inside a capital advisory firm, I found the 5-course structure exceptional. It goes beyond
                trading to build analytical skill, blending macroeconomics and technical analysis for consistent,
                data-driven investing over speculation.</p>
              <div class="who-row">
                <img class="who-img"
                  src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/asish-kr-singh.webp"
                  alt="Ashish Kumar Singh" loading="lazy"
                  onerror="this.outerHTML='&lt;div class=&quot;who-mono&quot;&gt;AS&lt;/div&gt;'">
                <div class="who">Ashish Kumar Singh<span>Mutual Fund Advisor, Shine Capital</span></div>
              </div>
            </div>
            <div class="quote">
              <p>These courses bridge academic theory and real trading by pairing macroeconomics with technical
                analysis, showing how macro shifts actually move the charts rather than treating them as separate
                subjects.</p>
              <div class="who-row">
                <img class="who-img"
                  src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/dhruv-jaiswal.webp"
                  alt="Dhruv Jaiswal" loading="lazy"
                  onerror="this.outerHTML='&lt;div class=&quot;who-mono&quot;&gt;DJ&lt;/div&gt;'">
                <div class="who">Dhruv Jaiswal<span>Financial Analyst, VC Corporate Advisors</span></div>
              </div>
            </div>
            <div class="quote">
              <p>Most traders rely on a single indicator. What stands out here is combining macroeconomics with
                technical analysis, the global why before the chart-based when. Working at Tradebull, I see that value
                every day.</p>
              <div class="who-row">
                <img class="who-img"
                  src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/subrata-dutta.webp"
                  alt="Subrata Dutta" loading="lazy"
                  onerror="this.outerHTML='&lt;div class=&quot;who-mono&quot;&gt;SD&lt;/div&gt;'">
                <div class="who">Subrata Dutta<span>Financial Analyst, Tradebull Securities</span></div>
              </div>
            </div>
            <div class="quote">
              <p>Institutional research runs on data, not guesswork. This program delivers that rigour, integrating
                macroeconomics and fundamental analysis into a professional framework that most retail courses miss.</p>
              <div class="who-row">
                <img class="who-img"
                  src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/shivum-chakraborty-new.webp"
                  alt="Shivum Chakraborty" loading="lazy"
                  onerror="this.outerHTML='&lt;div class=&quot;who-mono&quot;&gt;SC&lt;/div&gt;'">
                <div class="who">Shivum Chakraborty<span>Relationship Manager, Sharekhan</span></div>
              </div>
            </div>
            <div class="quote">
              <p>A highly practical toolkit for real-time trading. The technical analysis and F&amp;O modules give a
                proven framework to spot high-probability trades and manage risk, rather than gamble.</p>
              <div class="who-row">
                <img class="who-img"
                  src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/rohit-biswas.webp"
                  alt="Rohit Biswas" loading="lazy"
                  onerror="this.outerHTML='&lt;div class=&quot;who-mono&quot;&gt;RB&lt;/div&gt;'">
                <div class="who">Rohit Biswas<span>Trader, HDFC Securities</span></div>
              </div>
            </div>
          </div>
        </section>

        <!-- FAQ -->
        <section class="card faq">
          <h2>Frequently Asked Questions</h2>
          <p class="sec-sub">The things learners ask before they book a demo.</p>

          <details>
            <summary>Which course should I start with if I am a total beginner?</summary>
            <div class="a">We highly recommend starting with <strong>Basics of Stock Market</strong>. It builds the
              foundation you will need to understand the more specialized concepts in our Macroeconomics and Analysis
              courses.</div>
          </details>

          <details>
            <summary>Do I need a finance background to enroll?</summary>
            <div class="a">Not at all. Our curriculum is designed to take you from zero to hero. While our Futures &amp;
              Options course is advanced, we provide the necessary prerequisites to ensure no one gets left behind.
            </div>
          </details>

          <details>
            <summary>I am a working professional. Can I do these courses on weekends?</summary>
            <div class="a">Yes. We conduct classes at the ICA Edu Skills Dalhousie center on weekdays as well as
              weekends, based on the requirement of the students.</div>
          </details>

          <details>
            <summary>How are these courses conducted?</summary>
            <div class="a">We conduct offline classes at ICA Edu Skills, Dalhousie center. We also offer a hybrid
              approach, so you can attend classes live online through Zoom or Google Meet.</div>
          </details>

          <details>
            <summary>What is the difference between Fundamental and Technical Analysis?</summary>
            <div class="a"><strong>Fundamental Analysis</strong> helps you decide what to buy by looking at company
              health and value. <strong>Technical Analysis</strong> helps you decide when to buy by studying price
              charts and market psychology.</div>
          </details>

          <details>
            <summary>Why is Macroeconomics included in a trading program?</summary>
            <div class="a">The market does not move in a vacuum. Understanding interest rates, inflation and global
              policy helps you anticipate big-picture shifts before they impact your portfolio.</div>
          </details>

          <details>
            <summary>Will I learn specific trading strategies for F&amp;O?</summary>
            <div class="a">Yes. The Futures &amp; Options course focuses heavily on risk management and hedging
              strategies such as spreads and Iron Condors, to help you navigate high-leverage trading safely.</div>
          </details>

          <details>
            <summary>Do you provide any certifications?</summary>
            <div class="a">Yes. On successful completion of each course and its respective assessment, you receive a
              Certificate of Completion from ICA Edu Skills to showcase your expertise.</div>
          </details>

          <details>
            <summary>Can I enroll in all 5 courses as a bundle?</summary>
            <div class="a">Absolutely. We offer a <strong>Stock Market Expert</strong> bundle that gives you access to
              all five courses.
              <div class="faq-table-wrap">
                <table class="faq-table">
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
                      <td>Charting &amp; Patterns</td>
                    </tr>
                    <tr>
                      <td>Futures &amp; Options</td>
                      <td>Advanced</td>
                      <td>Derivatives &amp; Hedging</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </details>

          <details>
            <summary>What kind of post-course support do you offer?</summary>
            <div class="a">Learning does not end with the last training session. Students get access to our private
              community where instructors and alumni share daily market insights, discusses steps and scenarios. If you complete all
              the modules of Diploma in Financial Markets, you are entitled for placement assistance.</div>
          </details>

          <details>
            <summary>Do I need expensive software to follow the Technical Analysis course?</summary>
            <div class="a">No. We teach using free, industry-standard tools like TradingView. Everything demonstrated in
              the course can be done without a paid subscription.</div>
          </details>
        </section>

        <!-- CONTACT -->
        <section class="card">
          <h2>Visit or Contact Us</h2>
          <div class="contact">
            <div class="item">
              <div class="ic">&#128205;</div>
              <div><b>Center Address</b><span>2nd Floor, 4 Brabourne Rd, near Tea Board Bus Stand, Dalhousie, Lal Bazar,
                  Kolkata 700001</span></div>
            </div>
            <div class="item">
              <div class="ic">&#9742;</div>
              <div><b>Call / WhatsApp</b><span><a href="tel:9007544742">90075 44742</a> &middot; <a
                    href="https://api.whatsapp.com/send?phone=919007544742&amp;text=Hi,%20please%20guide%20me%20on%20stock%20market%20courses">Chat
                    on WhatsApp</a></span></div>
            </div>
          </div>
        </section>

      </div>

      <!-- ================= RIGHT: STICKY FORM ================= -->
      <aside class="formcol">
        <div class="register-fomr-title text-center">
          <div class="register-fomr-title text-center">
            <h2>Book A Demo Class</h3>
          </div>
          <div class="row batch-schedule">
            <div class="col-6 text-center" style="border-right:2px dashed #fff;">
              <h5 style="color: #00030E; font-weight: 700; font-size: 16px!important;">Weekly Batch</h5>
              <h6 style="color: #00030E; font-weight: 700; font-size: 14px!important">01<sup>st</sup> Sep, 2026</h6>
              <p style="color: #00030E; font-size: 14px;">Tue | Thu | Sat</p>
            </div>
            <div class="col-6 text-center" style="border-left:2px dashed #fff;">
              <h5 style="color: #00030E; font-weight: 700; font-size: 16px!important;">Weekend Batch</h5>
              <h6 style="color: #00030E; font-weight: 700; font-size: 14px!important">29<sup>th</sup> Aug, 2026</h6>
              <p style="color: #00030E; font-size: 14px;">Sat | Sun</p>
            </div>
          </div>
        </div>
        <div class="register-form-area text-left">
          <form id="banner_lead_capture_form" class="lead_form" action="{{ url('capture-lead') }}" method="POST">
            <div class="form_process">
              <div class="lead_steps step1 active">
                @include('common.leadCaptureFormField')
                <div class="form-group disclaimer text-left">
                  <p style="margin:0">
                    <input style="margin-left: 0;width: auto;vertical-align: middle;height: auto;" type="checkbox"
                      class="" checked=""> I agree to receive updates on <i class="fa fa-whatsapp"
                      style="color: green;"></i> whatsapp.
                  </p>
                  <p>
                    <input style="margin-left: 0;width: auto;vertical-align: middle;height: auto;" type="checkbox"
                      class="" checked=""> I agree to <a href="/privacy-policy" target="_blank">Privacy Policy</a> &amp;
                    overriding DNC/NDNC request for
                    Call/SMS.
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
      </aside>

    </div>
  </div>

  <!-- MOBILE STICKY CTA -->
  <div class="mobcta"><a href="#leadform">Book Your Free Demo Class</a></div>

  <footer>&copy; 2026 ICA Edu Skills Pvt. Ltd. All rights reserved.</footer>
  @if(get_theme_setting('ajax_submit') == 1)
    @include('common.formSubmitByAjax')
  @else
    @include('common.formSubmitByPageLoad')
  @endif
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
  <script src="{{ url('assets/js/lightbox.js') }}"></script>
  <script src="{{ url('assets/js/jquery.meanmenu.js') }}"></script>
  <script src="{{ url('assets/js/scrollreveal.min.js') }}"></script>
  <script src="{{ url('assets/js/jquery.counterup.min.js') }}"></script>
  <script src="{{ url('assets/js/waypoints.min.js') }}"></script>
  <script src="{{ url('assets/js/jquery-ui.js') }}"></script>
  <script src="{{ url('/assets/frontend/stock-market-courses/js/main.js') }}"></script>
  <script src="{{ url('assets/js/ad-script.js') }}"></script>
</body>

</html>