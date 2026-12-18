<!DOCTYPE HTML>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="UTF-8">
    <title>{{ isset($contentMain->title) ? $contentMain->title : 'Thank You! Application Submitted | ICA Edu Skills' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, follow">
    <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}">

    <!-- CSS -->
    <link href="{{ url('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/fontawesome-all.css') }}" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Roboto', -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: radial-gradient(120% 90% at 50% 0%, #ecfdf5 0%, #f8fafc 70%, #f1f5f9 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1e293b;
        }

        .thankyou-wrapper {
            width: 100%;
            padding: 40px 15px;
        }

        .thankyou-logo {
            text-align: center;
            margin-bottom: 25px;
        }

        .thankyou-logo img {
            max-height: 52px;
            width: auto;
        }

        .form-success-content {
            background: #ffffff;
            border: 1px solid #d1fae5;
            border-radius: 20px;
            padding: 50px 40px;
            max-width: 620px;
            margin: 0 auto;
            text-align: center;
            box-shadow: 0 14px 40px rgba(16, 185, 129, 0.1);
            transition: all 0.3s ease;
        }

        .form-success-content:hover {
            box-shadow: 0 18px 48px rgba(16, 185, 129, 0.14);
        }

        .success-icon {
            width: 82px;
            height: 82px;
            margin: 0 auto 22px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 38px;
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.35);
            animation: successPulse 2.4s infinite ease-in-out;
        }

        @keyframes successPulse {
            0%, 100% {
                transform: scale(1);
                box-shadow: 0 10px 25px rgba(16, 185, 129, 0.35);
            }
            50% {
                transform: scale(1.06);
                box-shadow: 0 16px 32px rgba(16, 185, 129, 0.45);
            }
        }

        .success-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #ecfdf5;
            color: #059669;
            font-size: 13px;
            font-weight: 700;
            padding: 5px 16px;
            border-radius: 50px;
            border: 1px solid #a7f3d0;
            margin-bottom: 16px;
            letter-spacing: 0.3px;
        }

        .success-title {
            font-size: 26px;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 14px;
            line-height: 1.3;
            letter-spacing: -0.3px;
        }

        .success-desc {
            font-size: 15px;
            color: #475569;
            line-height: 1.6;
            margin: 0 auto 22px;
            max-width: 500px;
        }

        .success-info-box {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 50px;
            padding: 9px 18px;
            font-size: 13px;
            color: #64748b;
            font-weight: 500;
        }

        .success-info-box i {
            color: #10b981;
        }

        @media (max-width: 576px) {
            .form-success-content {
                padding: 35px 22px;
                border-radius: 16px;
            }

            .success-icon {
                width: 70px;
                height: 70px;
                font-size: 32px;
                margin-bottom: 18px;
            }

            .success-title {
                font-size: 22px;
            }

            .success-desc {
                font-size: 14px;
            }

            .thankyou-logo img {
                max-height: 44px;
            }
        }
    </style>
</head>
<body>
    <div class="thankyou-wrapper">
        <div class="thankyou-logo">
            <img src="{{ url('assets/images/logo.png') }}" alt="ICA Edu Skills">
        </div>

        <div class="form-success-content">
            <div class="success-icon">
                <i class="fas fa-check"></i>
            </div>
            <div>
                <span class="success-pill">
                    <i class="fas fa-check-circle"></i> Application Submitted
                </span>
            </div>
            <h1 class="success-title">Thank You! Your Application Has Been Received.</h1>
            <p class="success-desc">
                Our Career Adviser will call you soon to evaluate your profile and suggest the most suitable course options for you.
            </p>
            <div class="success-info-box">
                <i class="fas fa-headset"></i>
                <span>Expect a callback from our admissions team within 24 business hours</span>
            </div>
        </div>
    </div>
</body>
</html>
