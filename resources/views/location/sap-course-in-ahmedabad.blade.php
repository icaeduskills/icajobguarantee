@extends('layouts.main')
@section('content')
    <div class="banner-city-page" id="brochure"
        style="background-image: url({{ (isset($contentMain->banner_image)) ? getSizedImage('', $contentMain->banner_image) : url('assets/img/banner/brt-1.jpg') }});">
        <div class="container">
            <div class="row d-flex justify-content-between">
                <div class="col-lg-7">
                    <div class="my-4">
                        <div class="inner-banner-breadcrumb">
                            <span class="breadcrumbElement">
                                <a href="{{url('/')}}"> Home </a>
                            </span>
                            <span class="breadcrumbElement">
                                <i class="fas fa-chevron-right"> </i>
                            </span>
                            <span class="breadcrumbElement">
                                <a href="{{url('/courses')}}"> Courses </a>
                            </span>
                            <span class="breadcrumbElement">
                                <i class="fas fa-chevron-right"> </i>
                            </span>
                            <span class="breadcrumbElement">
                                {{(isset($contentMain)) ? $contentMain->name : "Default Page" }}
                            </span>
                        </div>
                        <div class="banner-city-page-content">
                            <h1><span>{{ $contentMain->name }}</span></h1>
                            {!! $contentMain->excerpt !!}
                        </div>

                        <div class="row mt-5">
                            <div class="col-lg-5">
                                <div class="media rating-wrapper">
                                    <h5 class="mt-0 text-white mr-4">Rating: 5</h5>
                                    <div class="media-body">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                </div>

                                <p class="text-white rating-wrapper-text">
                                    {{ getCourseById($contentMain->course_id)->number_of_rating }}
                                    Votes | {{ getCourseById($contentMain->course_id)->number_of_enrolled }} Enrolled
                                </p>

                            </div>

                            <div class="col-lg-6">
                                <div class="row">
                                    <div class="col-lg-6 col-6 mb-2">
                                        <div class="partner-logo me-0">
                                            <img src="/assets/images/nsdc-logo-1.webp" alt="" class="img-fluid">
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>



                        <!-- <div class="mt-4">

                                                                                                                                                                                                                                                                                                                    <a onclick="lead_capture_form_btn(1,'')" href="javascript:;" class="page-white-btn">Placement

                                                                                                                                                                                                                                                                                                                        report</a>

                                                                                                                                                                                                                                                                                                                    <a onclick="lead_capture_form_btn(1,'')" href="javascript:;" class="page-white-btn">Placement

                                                                                                                                                                                                                                                                                                                        report</a>

                                                                                                                                                                                                                                                                                                                    <a onclick="lead_capture_form_btn(1,'')" href="javascript:;" class="page-white-btn">Placement

                                                                                                                                                                                                                                                                                                                        report</a>

                                                                                                                                                                                                                                                                                                                </div> -->







                    </div>

                </div>

                <div class="col-lg-5">

                    <div class="my-4">

                        <div class="highlighted-content-wrapper text-center" id="banner-form">

                            <div class="ad_banner_form_wrapeer" style="background: #e9e9e9!important;">

                                <div class="register-fomr-title text-center">

                                    <div class="register-fomr-title text-center">

                                        <h4 class="bold-font mb-4" style="color: #00030E!important;"><span>Upcoming</span>
                                            Class Schedule</h4>
                                    </div>
                                </div>

                                <div class="register-form-area text-left">

                                    <form id="index_lead_capture_form" class="contact_form lead_capture_form"
                                        action="{{ url('capture-lead') }}" method="POST">

                                        @csrf

                                        <div class="form_process">

                                            <div class="lead_steps step1 active">

                                                @include('common.leadCaptureFormField')

                                                <div class="form-group disclaimer text-left">

                                                    <p style="margin:0">

                                                        <input
                                                            style="margin-left: 0;width: auto;vertical-align: middle;height: auto;"
                                                            type="checkbox" class="" checked=""> I agree to receive updates

                                                        on <i class="fa fa-whatsapp" style="color: green;"></i> whatsapp.

                                                    </p>

                                                    <p>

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

    </div>



    <section class="city-course-overview" id="about">

        <img src="/assets/images/ed_cap1.png" class="course-overview-1">

        <img src="/assets/images/dots1.png" class="course-overview-2">

        <div class="container">

            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="course-overview-heading">Course <span>Overview</span></h2>
                    <p>Our SAP course in Ahmedabad mirrors the exact financial workflows that accounts and finance teams across Gujarat's pharmaceutical giants, chemical clusters, and GIFT City GCCs execute every single working day from initial company code setup in S/4HANA through to multi-currency closing and management reporting.</p>
                </div>
            </div>
            <div class="course-overview-content">

                {!! $contentMain->overview !!}

            </div>

        </div>

    </section>



    <section class="course_syllabus_wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2 class="course-overview-heading">Course <span>Syllabus</span></h2>
                </div>
            </div>

            <div class="course-syllabus-content">
                <div class="affiliate-market-guide mb65">
                    <div class="affiliate-market-accordion">
                        <div id="accordion" class="panel-group">
                            @foreach($carriculams as $key => $carriculam)
                                @if($carriculam->name)
                                    <div class="panel">
                                        <div class="panel-title" id="heading{{$key}}">
                                            <div class="ac-head">
                                                <button
                                                    class="btn btn-link module_title {{ (count($carriculams) > 1) ? 'collapsed' : ''  }}"
                                                    data-toggle="collapse" data-target="#collapse{{$key}}" aria-expanded="true"
                                                    aria-controls="collapse{{$key}}">
                                                    <span>{{ ($key < "9") ? "0" : ""}}{{$key + 1}}</span> {{$carriculam->name}}
                                                </button>
                                            </div>
                                        </div>

                                        <div id="collapse{{$key}}" class="collapse {{ (count($carriculams) > 1) ? '' : 'show'  }}"
                                            aria-labelledby="heading{{$key}}" data-parent="#accordion">
                                            <div class="panel-body">
                                                @foreach(json_decode($carriculam->lecture) as $key => $lecture)
                                                    <div class="module-lecture">
                                                        <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture {{$key + 1}}
                                                            : </strong> {!! $lecture !!}
                                                    </div>
                                                @endforeach
                                                <div>
                                                    @if($carriculam->benefits)
                                                        <h4 class="benefit-title"> Module Benefit </h4>
                                                        <div class="benefit-content">
                                                            {!! $carriculam->benefits !!}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="page-cta-wrapper">
        <img src="{{url('assets/img/page-cta-wrapper-obj.png')}}" class="page-cta-wrapper-obj">
        <img src="{{url('assets/img/page-cta-wrapper-obj2.png')}}" class="page-cta-wrapper-obj2">
        <img src="{{url('assets/img/page-cta-wrapper-obj3.png')}}" class="page-cta-wrapper-obj3">
        <img src="{{url('assets/img/page-cta-wrapper-obj3.png')}}" class="page-cta-wrapper-obj4">
        <img src="{{url('assets/img/page-cta-wrapper-obj3.png')}}" class="page-cta-wrapper-obj5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <h2 class="page-cta-heading">Ahmedabad's SAP Hiring Window Won't Stay Open Forever</h2>
                    <p>Join the certified professionals already placed at Gujarat's pharma, chemical, and GIFT City companies. Your batch starts soon.</p>
                    <a onclick="lead_capture_form_btn(1,'')" href="javascript:void();" class="page-white-btn">Reserve Your Seat Today</a>
                </div>
            </div>
        </div>
    </section>





    <section class="subject-demand-wrapper">

        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12 text-center">
                    <h2 class="page-wrapper-heading mb-5">Demand for {{ $contentMain->name }}</h2>
                </div>

                <div class="col-lg-6">
                    <div class="demand-box">
                        {!! $contentMain->course_demand !!}
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="{{url('assets/img/demand-img.webp')}}" class="page-cta-wrapper-obj">
                </div>
            </div>
        </div>
    </section>







    <section class="career-section">
        <!-- Decorative scroll icon -->
        <div class="scroll-icon">
            <i class="fas fa-scroll"></i>
        </div>
        <div class="container px-0">
            <div class="row justify-content-center">
                <div class="col-7 text-center">
                    <h2 class="section-title">Career <strong>Opportunities</strong></h2>
                    <p class="mb-4 text-white">Complete an SAP course in Ahmedabad and target roles in pharma, GCCs, and consulting firms across Gujarat.</p>
                </div>
            </div>
            <div class="career-opportunities-content">
                {!! $contentMain->opportunities !!}
            </div>
        </div><!-- /container-fluid -->
    </section>



    <section class="section-city-wrapper">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7 text-center">
                    <h2 class="section-heading mb-3"><strong>SAP</strong> Certification</h2>
                    <p class="mb-4">Complete the course and clear the final assessment to earn a dual certification issued jointly by SAP, NSDC, and ICA Edu Skills. SAP is the world's leading enterprise software company; NSDC is a Government of India body, and together they give your credentials both global recognition and government-backed credibility. HR teams at Ahmedabad's pharma companies, chemical manufacturers, and GIFT City GCCs recognise this certification when shortlisting SAP finance candidates.</p>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-6 text-center">
                    <img src="{{url('assets/images/sap-certificate-2.webp')}}" alt="GST Certification">
                    <h4 class="text-dark mt-4">ICA + NSDC Certificate</h4>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="{{url('assets/images/sap-fico-certificate.webp')}}" alt="GST Certification">
                    <h4 class="text-dark mt-3">SAP FICO End User Certificate</h4>
                </div>
            </div>
        </div>
    </section>






    <section class="section-salary-insights">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="section-salary-insights-heading mb-5">Salary <span>Insights</span></h2>
                </div>

                <div class="col-lg-6">
                    <div class="list-box">
                        <div class="modern-list">
                            {!! $contentMain->insights !!}
                        </div>
                    </div>
                </div>


                <div class="col-lg-6">
                    <div class="course-benefits-img">
                        <div class="legend">
                            <span><i class="min"></i>Min salary</span>
                            <span><i class="max"></i>Max salary</span>
                        </div>

                        <!-- Chart -->
                        <div class="chart-wrapper">
                            <!-- Y Axis -->
                            <div class="y-axis">
                                <span>₹125k</span>
                                <span>₹100k</span>
                                <span>₹75k</span>
                                <span>₹50k</span>
                                <span>₹25k</span>
                                <span>₹0</span>
                            </div>



                            <!-- Bars -->

                            <div class="chart">
                                <div class="item">
                                    <div class="bars">
                                        <div class="bar min fresher-min"></div>
                                        <div class="bar max fresher-max"></div>
                                    </div>
                                    <div class="label">Fresher<br>(0–1 yr)</div>
                                </div>
                                <div class="item">
                                    <div class="bars">
                                        <div class="bar min junior-min"></div>
                                        <div class="bar max junior-max"></div>
                                    </div>
                                    <div class="label">Junior<br>(1–3 yrs)</div>
                                </div>
                                <div class="item">
                                    <div class="bars">
                                        <div class="bar min mid-min"></div>
                                        <div class="bar max mid-max"></div>
                                    </div>
                                    <div class="label">Mid-level<br>(3–7 yrs)</div>
                                </div>
                                <div class="item">
                                    <div class="bars">
                                        <div class="bar min senior-min"></div>
                                        <div class="bar max senior-max"></div>
                                    </div>
                                    <div class="label">Senior<br>(7+ yrs)</div>
                                </div>
                            </div>
                        </div>



                        <!-- Footer -->

                        <div class="note">

                            Monthly salary in ₹ · Ahmedabad market 

                        </div>



                    </div>

                </div>

            </div>

        </div>

    </section>





    <section class="center-info-section">

        <div class="container">



            <!-- Header -->

            <div class="row">

                <div class="col-12">

                    <h2 class="section-heading">Our SAP Training <strong>Institutes in Ahmedabad</strong></h2>

                </div>

            </div>



            <!-- Row 1 -->

            <div class="row">

                @foreach($cityCenters as $value)
                    <!-- Card 1 -->
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
                        <div class="center-card">
                            <img src="{{ ($value->featured_image) ? getSizedImage('', $value->featured_image) : url('assets/img/logo/center-logo.webp') }}"
                                alt="ICA Salt Lake" class="card-img" />

                            <div class="card-overlay"></div>

                            <div class="card-body-custom">
                                <div class="card-title-name">{{ $value->name }}</div>
                                <div class="card-location">
                                    <i class="fas fa-map-marker-alt"></i> {{ getStateById($value->state_id)->name }},
                                    {{ (getCityById($value->city_id) !== null) ? getCityById($value->city_id)->name : '' }}
                                </div>

                                <div class="card-btns">
                                    <a href="javascript:void(0)" onclick="lead_capture_form_btn(1,'{{ $value->name }}')"
                                        class="btn-brochure"><i class="fas fa-cloud-arrow-down"></i> Brochure</a>
                                    <a href="{{ URL::to('/centers') }}/{{ $value->slug }}" class="btn-viewmore">View
                                        More <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>



        </div><!-- /container -->

    </section>



    <section class="events-section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="section-heading">
                        <span class="bold-word">Events</span> and <span class="bold-word">Activities</span>
                    </h2>
                </div>
            </div>
            <div class="events-activities-post">
                {!! $contentMain->activities !!}
            </div>
        </div>
    </section>

    <section class="new-home-alumni-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="new-home-alumni-content">
                        <h2 class="new-home-courses-heading">Our Alumni  <span><img
                                    src="{{url('assets/img/banner/content-highlight.png')}}" alt="">Worked At</span></h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="grid">
                        <!-- Repeat the logo card 20 times (4 rows x 5 cols) -->
                        @foreach(getRecruiters() as $value)
                            <div class="grid__item">
                                <img src="{{ getSizedImage('', $value->featured_image) }}" alt="" class="img-fluid">
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>


    <div class="section-comments">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="heading text-dark mb-5">What Our <span>Students' Says</span></h2>
                </div>

                @foreach($testimonials as $value)
                    <div class="col-lg-4 px-2">
                        <div class="comments-box mb-3">
                            <div class="d-flex justify-content-between">
                                <div class="item">
                                    <div class="media">
                                        <img src="{{ (isset($value->featured_image)) ? getSizedImage('', $value->featured_image) : 'https://dummyimage.com/140x140' }}"
                                            class="align-self-start profile-comments-img mr-3" alt="{{ $value->name }}">
                                        <div class="media-body">
                                            <h5 class="mt-0 mb-0">{{ $value->name }}</h5>
                                        </div>
                                    </div>
                                </div>

                                <div class="item">
                                    <img src="/assets/frontend/stock-market-courses-v1/images/google-img.webp"
                                        class="align-self-start mr-3" alt="..." style="width: 23px;">
                                </div>
                            </div>

                            <div class="mb-4">
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                            </div>

                            <p>{{ strip_tags($value->comment) }}</p>

                        </div>

                    </div>

                @endforeach

            </div>

            <div class="col-lg-12 text-center mt-5">

                <a onclick="lead_capture_form_btn(1,'')" href="javascript:;" class="btn dfm-btn-2 text-white">Take a

                    FREE Demo Class<i class="ri-arrow-right-up-line"></i></a>

            </div>

        </div>

    </div>

            <section class="find-course-location-section"> 
        <div class="container"> 
            <div class="row"> 
                <div class="col-lg-12"> 
                    <div class="find-course-location-heading"> 
                        <h2>Explore More Courses in Your City</h2>
                    </div> 
                </div>
                <div class="col-lg-12"> 
                    <ul> 
                        <li> <a href="https://www.icajobguarantee.com/location/gst-course-ahmedabad" target="_blank">Advanced excel course in Ahmedabad</a> </li> 
                        <li> <a href="https://www.icajobguarantee.com/location/tally-course-in-ahmedabad" target="_blank">Tally course in Ahmedabad</a> </li> 
                        <li> <a href="https://www.icajobguarantee.com/location/mis-course-in-ahmedabad" target="_blank">MIS course in Ahmedabad</a> </li> 
                        <li> <a href="https://www.icajobguarantee.com/location/computer-courses-in-ahmedabad" target="_blank">computer courses in Ahmedabad</a> </li> 
                        <li> <a href="https://www.icajobguarantee.com/location/accounting-course-in-ahmedabad" target="_blank">Accounting course  in Ahmedabad</a> </li> 
						<li> <a href="https://www.icajobguarantee.com/location/power-bi-course-in-ahmedabad" target="_blank">Power BI course in Ahmedabad</a> </li>
						<li> <a href="https://www.icajobguarantee.com/location/gst-course-ahmedabad" target="_blank">GST Course in Ahmedabad</a> </li>
                    </ul> 
                </div> 
            </div> 
        </div> 
    </section>
        

    @include('common.faq')

@endsection

@section('script')

@endsection