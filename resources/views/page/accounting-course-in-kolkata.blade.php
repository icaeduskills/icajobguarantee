@extends('layouts.main')

@section('content')



    <div class="banner-city-page" id="brochure" style="background-image: url('assets/images/kolkata-banner-images.jpg');">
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
                                {{(isset($contentMain)) ? $contentMain->name : "Default Page" }}
                            </span>
                        </div>
                        <div class="banner-city-page-content">
                            <h1>SAP Course in<span> Kolkata</span></h1>
                            <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                                Lorem Ipsum has been
                                the industry's standard dummy.</p>
                            <ul>
                                <li>AI Basics in
                                    Accounting
                                </li>
                                <li>How AI saves time &
                                    reduces errors</li>
                            </ul>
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
                                <p class="text-white rating-wrapper-text">11028 Votes | 13683 Enrolled</p>
                            </div>
                            <div class="col-lg-6">
                                <div class="row">
                                    <div class="col-lg-6 col-6 mb-2">
                                        <div class="partner-logo me-0">
                                            <img src="/assets/images/nsdc-logo.webp" alt="" class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-6 mb-2">
                                        <div class="partner-logo me-0">
                                            <img src="/assets/images/sap-fico-logo.webp" alt="" class="img-fluid">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <a onclick="lead_capture_form_btn(1,'')" href="javascript:;" class="page-white-btn">Placement
                                report</a>
                            <a onclick="lead_capture_form_btn(1,'')" href="javascript:;" class="page-white-btn">Placement
                                report</a>
                            <a onclick="lead_capture_form_btn(1,'')" href="javascript:;" class="page-white-btn">Placement
                                report</a>
                        </div>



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
        <img src="assets/images/ed_cap1.png" class="course-overview-1">
        <img src="assets/images/dots1.png" class="course-overview-2">
        <div class="container">

            <div class="row">
                <div class="col-lg-12">
                    <h2 class="course-overview-heading">Course <span>Overview</span></h2>
                </div>
            </div>



            <div class="course-overview-content">
                <ul>
                    <li>
                        <h3>About SAP Training in Bangalore:</h3>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                    </li>

                    <li>
                        <h3>Industry-Oriented Curriculum:</h3>
                        <p>Learn real-time SAP modules with hands-on practical exposure.</p>
                    </li>

                    <li>
                        <h3>Placement Assistance:</h3>
                        <p>Get 100% placement support with resume building.</p>
                    </li>

                    <li>
                        <h3>Expert Trainers:</h3>
                        <p>Learn from certified professionals with industry experience.</p>
                    </li>

                    <li>
                        <h3>Flexible Learning:</h3>
                        <p>Weekday & weekend batches available.</p>
                    </li>

                    <li>
                        <h3>Certification Support:</h3>
                        <p>Prepare for SAP global certification.</p>
                    </li>
                </ul>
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
                    <h2 class="page-cta-heading">Lorem ipsum dolor sit</h2>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, natus</p>
                    <a href="javascript:;" class="page-white-btn">Get Course Fee & Schedule </a>
                    <a href="javascript:;" class="page-white-btn">Placement report</a>
                </div>
            </div>
        </div>
    </section>


    <section class="subject-demand-wrapper">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12 text-center">
                    <h2 class="page-wrapper-heading mb-5">Demand for SAP Courses in Kolkata</h2>
                </div>
                <div class="col-lg-6">
                    <div class="demand-box">
                        <ul>
                            <li>
                                <img src="assets/img/demand-courses.png" alt="">
                                <h3>S/4HANA Migration</h3>
                                <p>SAP ends maintenance for older ERP versions in 2027. Companies urgently need certified
                                    professionals to complete the migration now.</p>
                            </li>

                            <li>
                                <img src="assets/img/demand-courses.png" alt="">
                                <h3>S/4HANA Migration</h3>
                                <p>SAP ends maintenance for older ERP versions in 2027. Companies urgently need certified
                                    professionals to complete the migration now.</p>
                            </li>

                            <li>
                                <img src="assets/img/demand-courses.png" alt="">
                                <h3>S/4HANA Migration</h3>
                                <p>SAP ends maintenance for older ERP versions in 2027. Companies urgently need certified
                                    professionals to complete the migration now.</p>
                            </li>

                            <li>
                                <img src="assets/img/demand-courses.png" alt="">
                                <h3>S/4HANA Migration</h3>
                                <p>SAP ends maintenance for older ERP versions in 2027. Companies urgently need certified
                                    professionals to complete the migration now.</p>
                            </li>
                        </ul>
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

            <!-- Header -->
            <div class="row">
                <div class="col-12">
                    <h2 class="section-title">Career <strong>Opportunities</strong></h2>
                </div>
            </div>

            <div class="career-opportunities-content">
                <ul>
                    <li>
                        <h6>Full time</h6>
                        <h3>Accounting Executive</h3>
                        <p>Lorem Ipsum is simply dummy text Lorem Ipsum is simply dummy text</p>
                        <h4>₹ 40,000–40,000 <small>Month</small></h4>
                        <p>Delhi, India</p>
                    </li>

                    <li>
                        <h6>Full time</h6>
                        <h3>Senior Accountant</h3>
                        <p>Lorem Ipsum is simply dummy text Lorem Ipsum is simply dummy text</p>
                        <h4>₹ 45,000–55,000 <small>Month</small></h4>
                        <p>Mumbai, India</p>
                    </li>

                    <li>
                        <h6>Full time</h6>
                        <h3>GST Executive</h3>
                        <p>Lorem Ipsum is simply dummy text Lorem Ipsum is simply dummy text</p>
                        <h4>₹ 30,000–38,000 <small>Month</small></h4>
                        <p>Bangalore, India</p>
                    </li>

                    <li>
                        <h6>Full time</h6>
                        <h3>Accounts Manager</h3>
                        <p>Lorem Ipsum is simply dummy text Lorem Ipsum is simply dummy text</p>
                        <h4>₹ 60,000–70,000 <small>Month</small></h4>
                        <p>Delhi, India</p>
                    </li>

                    <li>
                        <h6>Full time</h6>
                        <h3>Payroll Executive</h3>
                        <p>Lorem Ipsum is simply dummy text Lorem Ipsum is simply dummy text</p>
                        <h4>₹ 35,000–42,000 <small>Month</small></h4>
                        <p>Pune, India</p>
                    </li>

                    <li>
                        <h6>Full time</h6>
                        <h3>Tax Consultant</h3>
                        <p>Lorem Ipsum is simply dummy text Lorem Ipsum is simply dummy text</p>
                        <h4>₹ 50,000–65,000 <small>Month</small></h4>
                        <p>Hyderabad, India</p>
                    </li>
                </ul>
            </div>



        </div><!-- /container-fluid -->
    </section>




    <section class="section-salary-insights">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="section-salary-insights-heading mb-5">Salary <span>Insights</span></h2>
                </div>
                <div class="col-lg-6">
                    <div class="list-box">
                        <h2>Course Benefits</h2>
                        <div class="modern-list">
                            <ul>
                                <li>
                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                                </li>

                                <li>
                                    <p>Lorem ipsum dolor sit amet, sed do eiusmod tempor incididunt ut labore.</p>
                                </li>

                                <li>
                                    <p>Lorem ipsum dolor sit amet, ut enim ad minim veniam quis nostrud.</p>
                                </li>

                                <li>
                                    <p>Lorem ipsum dolor sit amet, laboris nisi ut aliquip ex ea commodo consequat.</p>
                                </li>

                                <li>
                                    <p>Lorem ipsum dolor sit amet, duis aute irure dolor in reprehenderit.</p>
                                </li>
                            </ul>
                        </div>
                    </div>

                </div>

                <div class="col-lg-6">

                    <div class="course-benefits-img">
                        <!-- Legend -->
                        <div class="legend">
                            <span><i class="min"></i>Min salary</span>
                            <span><i class="max"></i>Max salary</span>
                        </div>

                        <!-- Chart -->
                        <div class="chart-wrapper">

                            <!-- Y Axis -->
                            <div class="y-axis">
                                <span>₹24L</span>
                                <span>₹20L</span>
                                <span>₹15L</span>
                                <span>₹10L</span>
                                <span>₹5L</span>
                                <span>₹0L</span>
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
                    <h2 class="section-heading">Center <strong>Info</strong></h2>
                    <p class="section-subtext">
                        Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the
                        industry's standard dummy. Lorem Ipsum is simply dummy text of the printing and typesetting
                        industry.
                        Lorem Ipsum has been the industry's
                    </p>
                </div>
            </div>

            <!-- Row 1 -->
            <div class="row">

                <!-- Card 1 -->
                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="center-card">
                        <img src="assets/images/salt-lake-center.jpg" alt="ICA Salt Lake" class="card-img" />
                        <div class="card-overlay"></div>
                        <div class="card-body-custom">
                            <div class="card-title-name">ICA Salt Lake</div>
                            <div class="card-location">
                                <i class="fas fa-map-marker-alt"></i> West Bengal, Kolkata
                            </div>
                            <div class="card-btns">
                                <a href="#" class="btn-brochure"><i class="fas fa-cloud-arrow-down"></i> Brochure</a>
                                <a href="#" class="btn-viewmore">View More <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="center-card">
                        <img src="assets/images/salt-lake-center.jpg" alt="ICA Salt Lake" class="card-img" />
                        <div class="card-overlay"></div>
                        <div class="card-body-custom">
                            <div class="card-title-name">ICA Salt Lake</div>
                            <div class="card-location">
                                <i class="fas fa-map-marker-alt"></i> West Bengal, Kolkata
                            </div>
                            <div class="card-btns">
                                <a href="#" class="btn-brochure"><i class="fas fa-cloud-arrow-down"></i> Brochure</a>
                                <a href="#" class="btn-viewmore">View More <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="center-card">
                        <img src="assets/images/salt-lake-center.jpg" alt="ICA Salt Lake" class="card-img" />
                        <div class="card-overlay"></div>
                        <div class="card-body-custom">
                            <div class="card-title-name">ICA Salt Lake</div>
                            <div class="card-location">
                                <i class="fas fa-map-marker-alt"></i> West Bengal, Kolkata
                            </div>
                            <div class="card-btns">
                                <a href="#" class="btn-brochure"><i class="fas fa-cloud-arrow-down"></i> Brochure</a>
                                <a href="#" class="btn-viewmore">View More <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="center-card">
                        <img src="assets/images/salt-lake-center.jpg" alt="ICA Salt Lake" class="card-img" />
                        <div class="card-overlay"></div>
                        <div class="card-body-custom">
                            <div class="card-title-name">ICA Salt Lake</div>
                            <div class="card-location">
                                <i class="fas fa-map-marker-alt"></i> West Bengal, Kolkata
                            </div>
                            <div class="card-btns">
                                <a href="#" class="btn-brochure"><i class="fas fa-cloud-arrow-down"></i> Brochure</a>
                                <a href="#" class="btn-viewmore">View More <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="center-card">
                        <img src="assets/images/salt-lake-center.jpg" alt="ICA Salt Lake" class="card-img" />
                        <div class="card-overlay"></div>
                        <div class="card-body-custom">
                            <div class="card-title-name">ICA Salt Lake</div>
                            <div class="card-location">
                                <i class="fas fa-map-marker-alt"></i> West Bengal, Kolkata
                            </div>
                            <div class="card-btns">
                                <a href="#" class="btn-brochure"><i class="fas fa-cloud-arrow-down"></i> Brochure</a>
                                <a href="#" class="btn-viewmore">View More <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="center-card">
                        <img src="assets/images/salt-lake-center.jpg" alt="ICA Salt Lake" class="card-img" />
                        <div class="card-overlay"></div>
                        <div class="card-body-custom">
                            <div class="card-title-name">ICA Salt Lake</div>
                            <div class="card-location">
                                <i class="fas fa-map-marker-alt"></i> West Bengal, Kolkata
                            </div>
                            <div class="card-btns">
                                <a href="#" class="btn-brochure"><i class="fas fa-cloud-arrow-down"></i> Brochure</a>
                                <a href="#" class="btn-viewmore">View More <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="center-card">
                        <img src="assets/images/salt-lake-center.jpg" alt="ICA Salt Lake" class="card-img" />
                        <div class="card-overlay"></div>
                        <div class="card-body-custom">
                            <div class="card-title-name">ICA Salt Lake</div>
                            <div class="card-location">
                                <i class="fas fa-map-marker-alt"></i> West Bengal, Kolkata
                            </div>
                            <div class="card-btns">
                                <a href="#" class="btn-brochure"><i class="fas fa-cloud-arrow-down"></i> Brochure</a>
                                <a href="#" class="btn-viewmore">View More <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="center-card">
                        <img src="assets/images/salt-lake-center.jpg" alt="ICA Salt Lake" class="card-img" />
                        <div class="card-overlay"></div>
                        <div class="card-body-custom">
                            <div class="card-title-name">ICA Salt Lake</div>
                            <div class="card-location">
                                <i class="fas fa-map-marker-alt"></i> West Bengal, Kolkata
                            </div>
                            <div class="card-btns">
                                <a href="#" class="btn-brochure"><i class="fas fa-cloud-arrow-down"></i> Brochure</a>
                                <a href="#" class="btn-viewmore">View More <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div><!-- /container -->
    </section>




    <section class="events-section">
        <div class="container">

            <!-- Heading -->
            <div class="row">
                <div class="col-12">
                    <h2 class="section-heading">
                        <span class="bold-word">Events</span> and <span class="bold-word">Activities</span>
                    </h2>
                </div>
            </div>


            <div class="events-activities-post">
                <ul>
                    <li>
                        <img src="assets/images/activities-img-1.jpeg" alt="">
                        <h4>Lorem Ipsum is simply dummy text</h4>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                    </li>

                    <li>
                        <img src="assets/images/activities-img-1.jpeg" alt="">
                        <h4>Lorem Ipsum is simply dummy text</h4>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                    </li>

                    <li>
                        <img src="assets/images/activities-img-1.jpeg" alt="">
                        <h4>Lorem Ipsum is simply dummy text</h4>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                    </li>

                    <li>
                        <img src="assets/images/activities-img-1.jpeg" alt="">
                        <h4>Lorem Ipsum is simply dummy text</h4>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                    </li>

                    <li>
                        <img src="assets/images/activities-img-1.jpeg" alt="">
                        <h4>Lorem Ipsum is simply dummy text</h4>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                    </li>

                    <li>
                        <img src="assets/images/activities-img-1.jpeg" alt="">
                        <h4>Lorem Ipsum is simply dummy text</h4>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                    </li>
                </ul>
            </div>




        </div><!-- /container -->
    </section>



    <div class="section-comments">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="heading text-dark mb-5">What Our <span>Students' Says</span></h2>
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
                                        class="align-self-start profile-comments-img mr-3" alt="Bijay Mandal">
                                    <div class="media-body">
                                        <h5 class="mt-0 mb-0">Bijay Mandal</h5>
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
                        <p>Having seen the markets from inside HDFC Securities, I find this 5-course curriculum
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
                        <p>Institutional research is driven by data, not guesswork. This 5-course program delivers the rigor
                            used by firms like HDFC Securities, integrating Macroeconomics and Fundamental Analysis into a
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
                        <p>This 5-course program is a highly practical toolkit for real-time trading. The Technical Analysis
                            and F&O modules offer a proven framework to spot high-probability trades and manage risk—perfect
                            for anyone ready to trade professionally, not gamble.</p>
                    </div>
                </div>

                <div class="col-lg-12 text-center mt-5">
                    <a onclick="lead_capture_form_btn(1,'')" href="javascript:;" class="btn dfm-btn-2 text-white">Take a
                        FREE Demo Class<i class="ri-arrow-right-up-line"></i></a>
                </div>

            </div>
        </div>
    </div>

    <section class="page-cta-wrapper">
        <img src="{{url('assets/img/page-cta-wrapper-obj.png')}}" class="page-cta-wrapper-obj">
        <img src="{{url('assets/img/page-cta-wrapper-obj2.png')}}" class="page-cta-wrapper-obj2">
        <img src="{{url('assets/img/page-cta-wrapper-obj3.png')}}" class="page-cta-wrapper-obj3">
        <img src="{{url('assets/img/page-cta-wrapper-obj3.png')}}" class="page-cta-wrapper-obj4">
        <img src="{{url('assets/img/page-cta-wrapper-obj3.png')}}" class="page-cta-wrapper-obj5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <h2 class="page-cta-heading">Lorem ipsum dolor sit</h2>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, natus</p>
                    <a href="javascript:;" class="page-white-btn">Get Course Fee & Schedule </a>
                    <a href="javascript:;" class="page-white-btn">Placement report</a>
                </div>
            </div>
        </div>
    </section>

    @include('common.faq')







@endsection

@section('script')

    <!-- ============================================================== -->

    <!-- CHARTS -->

@endsection