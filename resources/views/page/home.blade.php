@extends('layouts.main')

@section('content')

    <section class="new-hero-banner-wrapper"
        style="background-image: url({{url('assets/img/banner/new-hero-banner-wrapper-bg.webp')}});">
        <img src="{{url('assets/img/banner/animation-obj-1.png')}}" alt="" class="img-fluid animation-obj-1">
        <div class="new-hero-banner-wrapper-right">
            <div class="position-relative">
                <img src="{{url('assets/img/banner/banner-right-ch-img.webp')}}" alt=""
                    class="img-fluid banner-right-ch-img">
                <img src="{{url('assets/img/banner/banner-right-ch-back-img.png')}}" alt=""
                    class="img-fluid banner-right-ch-back-img">
            </div>

            <div class="enrolled-card">
                <h2 class="card__title">600K+ <span>Satisfied Students</span></h2>
                <div class="avatars">
                    <div class="avatar avatar--gray">
                        <img src="{{url('assets/img/banner/profile-img-1.webp')}}" alt="Student 1" />
                    </div>
                    <div class="avatar avatar--teal">
                        <img src="{{url('assets/img/banner/profile-img-2.webp')}}" alt="Student 2" />
                    </div>
                    <div class="avatar avatar--gray">
                        <img src="{{url('assets/img/banner/profile-img-3.webp')}}" alt="Student 3" />
                    </div>
                    <div class="avatar avatar--teal">
                        <img src="{{url('assets/img/banner/profile-img-4.webp')}}" alt="Student 4" />
                    </div>
                    <div class="avatar avatar--teal">
                        <img src="{{url('assets/img/banner/profile-img-5.webp')}}" alt="Student 5" />
                    </div>
                    <div class="avatar avatar--teal">
                        <img src="{{url('assets/img/banner/profile-img-6.webp')}}" alt="Student 6" />
                    </div>
                </div>
            </div>


            <!-- <div class="reviews-card-2">
                                            <div class="rating-bar">
                                                <h2 class="card__title mr-3">Rating: 5</h2>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                            </div>
                                            <h6>11028 Votes | 13683 Enrolled</h6>
                                        </div> -->
            <img src="{{url('assets/img/banner/animation-obj-1.png')}}" alt="" class="img-fluid animation-obj-2">
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <span class="banner-sub-heading">EDUCATION & TRAINING ORGANIZATION</span>
                    <h1 class="banner-heading">Skill Up. <span><img src="{{url('assets/img/banner/content-highlight.png')}}"
                                alt="">Get Hired.</span> Stand Out.
                    </h1>
                    <p class="banner-description">India’s top institute for job-oriented courses in Accounts, GST, Tally &
                        Finance. Get skilled and hired!</p>
                    <ul class="home-banner-list mb-4">
                        <li><i class="fa fa-check"></i>10 Simulation Software</li>
                        <li><i class="fa fa-check"></i>100% Job Guarantee</li>
                        <li><i class="fa fa-check"></i>90% Practical Training </li>
                        <li><i class="fa fa-check"></i>NSDC Certfied Courses</li>
                    </ul>

                    <a href="/courses" class="btn new-page-btn mb-2">
                        <i class="fa fa-book text-white"></i> Explore Courses
                    </a>
                    <a href="javascript:void()" onclick="lead_capture_form_btn(1,'')" class="btn new-page-btn mb-2">
                        Book an appointment <i class="fa fa-arrow-right text-white ml-2"></i>
                    </a>

                </div>
                <div class="col-md-6">

                </div>
            </div>
        </div>
    </section>

    <section class="number-box-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="counter-box mb-2">
                        <div class="icon-bar">
                            <img src="{{url('assets/img/banner/mortarboard.png')}}" alt="">
                        </div>
                        <div class="number-content">
                            <span class="number">600K+</span>
                            <span class="number-text">Satisfied Students</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="counter-box mb-2">
                        <div class="icon-bar">
                            <img src="{{url('assets/img/banner/job-offer.png')}}" alt="">
                        </div>
                        <div class="number-content">
                            <span class="number">30+</span>
                            <span class="number-text">Placement Offices</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="counter-box mb-2">
                        <div class="icon-bar">
                            <img src="{{url('assets/img/banner/businessman.png')}}" alt="">
                        </div>
                        <div class="number-content">
                            <span class="number">70K+</span>
                            <span class="number-text">Registered Employers</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="counter-box mb-2">
                        <div class="icon-bar">
                            <img src="{{url('assets/img/banner/interview.png')}}" alt="">
                        </div>
                        <div class="number-content">
                            <span class="number">10K+</span>
                            <span class="number-text">Campus Interviews</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="new-home-courses-wrapper">
        <img src="{{url('assets/img/banner/h3_course_shape.png')}}" alt="Course" class="img-fluid h3_course_shape">
        <img src="{{url('assets/img/banner/h3_course_shape.png')}}" alt="Course" class="img-fluid h3_course_shape2">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="courses-content">
                        <span class="courses-sub-heading">BROWSE COURSES</span>
                        <h2 class="courses-heading">List of <span><img
                                    src="{{url('assets/img/banner/content-highlight.png')}}" alt="">Course Categories</span>
                        </h2>
                    </div>
                </div>
            </div>

            <div class="row">
                @if($courseTypes)
                    @foreach ($courseTypes as $value)
                        <div class="col-lg-3 col-md-6">
                            <div class="new-courses-card-wrapper">
                                <div class="course-card">
                                    <!-- IMAGE -->
                                    <div class="course-image">

                                        <a href="#" class="course-link">
                                            <img src="{{ (isset($value->featured_image)) ? getSizedImage('', $value->featured_image) : url('/assets/img/course/bc-1.jpg') }}"
                                                alt="Course">
                                        </a>
                                        <span class="tag">
                                            <i class="fa fa-book"></i> Accounting
                                        </span>
                                        <a href="#" class="video-btn">
                                            <i class="fa fa-arrow-right"></i>
                                        </a>
                                    </div>
                                    <!-- CONTENT -->
                                    <div class="course-content">

                                        <!-- RATING -->
                                        <div class="rating-bar">
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <span>(4.8 / 3 Rating)</span>
                                        </div>

                                        <h3 class="title">{{ $value->name }}</h3>
                                        <p class="desc">
                                            {!! substr($value->excerpt, 0, 100) !!}...
                                        </p>
                                        <div class="divider"></div>
                                        <!-- BUTTONS -->
                                        <div class="course-actions">
                                            <a href="javascript:void(0)" class="btn brochure-btn"
                                                onclick="lead_capture_form_btn({{ $value->id }},'')">
                                                <i class="fa fa-download"></i> Brochure
                                            </a>

                                            <a href="{{ URL::to('/category') }}/{{ $value->slug }}" class="btn view-btn">
                                                View More
                                            </a>
                                        </div>
                                    </div>

                                </div>

                            </div>


                        </div>
                    @endforeach
                @endif

            </div>

        </div>
    </section>


    <section class="new-home-about-us-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 my-2">
                    <div class="about-us-image">
                        <img src="{{url('assets/img/banner/h3_about_shape01 2.png')}}" alt="" class="img-fluid back-dot1">
                        <img src="{{url('assets/img/banner/h3_about_shape01 2.png')}}" alt="" class="img-fluid back-dot2">
                        <div class="year-text">
                            <div class="year-text-inner">
                                <span class="year">27</span>
                                <p class="since">Year <br> of Legacy</p>
                            </div>
                        </div>
                        <div class="about-video-play-bar">
                            <img src="{{url('assets/img/about-img-main.webp')}}" alt="" class="img-fluid main-image">
                            <!-- <a href="javascript:void(0)" class="about-video-play-btn"
                                                                                                                                                                        data-video="https://www.youtube.com/embed/WkDyzRz9xn8?autoplay=1">
                                                                                                                                                                        <i class="fa fa-play"></i>
                                                                                                                                                                        <p>Watch Our <br> Video</p>
                                                                                                                                                                    </a> -->

                            <div class="video-lightbox">
                                <div class="video-lightbox-overlay"></div>
                                <div class="video-lightbox-content">
                                    <span class="video-close">&times;</span>
                                    <iframe src=""></iframe>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="col-lg-6 my-2">
                    <div class="about-us-content">
                        <span class="about-us-sub-heading">About Us</span>
                        <h2 class="about-us-heading"><span><img src="{{url('assets/img/banner/content-highlight.png')}}"
                                    alt="">27 years </span>ago one idea changed everything</h2>
                        <h3>Dr. CA Narendra Kumar Shyamsukha (Founder and Chairman) looked at India's job market and
                            observed a gap. India had no shortage of graduates, but a serious shortage of job-ready ones.
                        </h3>

                        <p class="about-us-description">So in 1999, he built ICA Edu Skills in Kolkata, not as just another
                            coaching centre, but as a bridge between education and employment.</p>
                        <p class="about-us-description">Today, that vision has grown into a pan-India network of 100+
                            centres, with over 6 lakh young professionals trained in accounting, finance, GST, taxation, IT,
                            and more. Thousands of them are now working at top MNCs
                        </p>
                        <p class="about-us-description">Dr. Shyamsukha believes that when you give a young person the right
                            skill, you don't just change their career, you change their family's future.</p>
                        <p class="about-us-description">At ICA, that belief drives everything we do.</p>
                        <p class="about-us-description">"Having job-ready skills is the need of the hour."
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="new-home-why-choose-wrapper">
        <div class="why-choose-shape-right">
            <img src="{{url('assets/img/banner/about_1_shape1-1.png')}}" alt="Course" class="img-fluid h3_course_shape">
        </div>

        <div class="container">
            <img src="{{url('assets/img/banner/wcu_1_shape2.png')}}" alt="Course" class="img-fluid wcu-1-shape2">
            <div class="row">
                <div class="col-lg-6">
                    <div class="why-choose-content">
                        <span class="why-choose-sub-heading">GENIUS ADVANTAGE</span>
                        <h2 class="why-choose-heading">Why Choose Us</h2>
                        <div class="row">
                            <div class="col-lg-6 col-md-6">
                                <div class="card">
                                    <div class="card__line"></div>
                                    <div class="card__corner"></div>
                                    <div class="card__badge-col">
                                        <div class="card__badge">1</div>
                                    </div>

                                    <div class="card__body">
                                        <h2 class="card__title">10 Simulation Tools</h2>
                                        <p class="card__text">We have created replicas of accounting softwares and
                                            government portals like GSTN, Tally, TDS, ESI, JET, ITR, and more. You already
                                            practiced on systems that look and feel exactly like the real ones.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <div class="card">
                                    <div class="card__line"></div>
                                    <div class="card__corner"></div>
                                    <div class="card__badge-col">
                                        <div class="card__badge">2</div>
                                    </div>

                                    <div class="card__body">
                                        <h2 class="card__title">Paid Internship</h2>
                                        <p class="card__text">Internship is included in the course to get hands-on
                                            experience and earn while you learn. You get industry exposure which is required
                                            for your job. You start recovering the course fees before completing the course.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <div class="card">
                                    <div class="card__line"></div>
                                    <div class="card__corner"></div>
                                    <div class="card__badge-col">
                                        <div class="card__badge">3</div>
                                    </div>

                                    <div class="card__body">
                                        <h2 class="card__title">100% Job Guarantee</h2>
                                        <p class="card__text">ICA has 30+ placement offices and 70,000+ registered employers
                                            across India to ensure every student enrolled in Job Guarantee is placed after
                                            course completion.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <div class="card">
                                    <div class="card__line"></div>
                                    <div class="card__corner"></div>
                                    <div class="card__badge-col">
                                        <div class="card__badge">4</div>
                                    </div>

                                    <div class="card__body">
                                        <h2 class="card__title">Any Time Job (ATJ) Card</h2>
                                        <p class="card__text">ICA supports their alumni for life. After you get placed, If
                                            you decide to change jobs in 5 or 10 years, simply present this card at our
                                            placement office. We will help you in finding your next role. We always care for
                                            you.</p>
                                    </div>
                                </div>
                            </div>
                        </div>



                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="why-choose-image position-relative">
                        <div class="enrolled-card">
                            <h2 class="card__title">600K+ <span>Satisfied Students</span></h2>
                            <div class="avatars">
                                <div class="avatar avatar--gray">
                                    <img src="{{url('assets/img/banner/profile-img-1.webp')}}" alt="Student 1" />
                                </div>
                                <div class="avatar avatar--teal">
                                    <img src="{{url('assets/img/banner/profile-img-2.webp')}}" alt="Student 2" />
                                </div>
                                <div class="avatar avatar--gray">
                                    <img src="{{url('assets/img/banner/profile-img-3.webp')}}" alt="Student 3" />
                                </div>
                                <div class="avatar avatar--teal">
                                    <img src="{{url('assets/img/banner/profile-img-4.webp')}}" alt="Student 4" />
                                </div>
                                <div class="avatar avatar--teal">
                                    <img src="{{url('assets/img/banner/profile-img-5.webp')}}" alt="Student 5" />
                                </div>
                                <div class="avatar avatar--teal">
                                    <img src="{{url('assets/img/banner/profile-img-6.webp')}}" alt="Student 6" />
                                </div>
                            </div>
                        </div>
                        <img src="{{url('assets/img/banner/why-img.webp')}}" alt="" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </section>









    <div class="new-home-comments-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="comments-content">
                        <span class="comments-sub-heading">TESTIMONIALS</span>
                        <h2 class="comments-heading">What Our <span><img src="{{url('assets/img/banner/white-line.png')}}"
                                    alt="">Students Say</span>
                        </h2>
                    </div>

                    <div class="owl-carousel testimonial-slider">
                        @foreach(getTestimonials() as $value)
                            <div class="item">
                                <div class="card">
                                    <div class="img-box">
                                        <div class="avatar">
                                            <img
                                                src="{{ (isset($value->featured_image)) ? getSizedImage('', $value->featured_image) : 'https://dummyimage.com/140x140' }}">
                                        </div>
                                    </div>
                                    <p class="quote">{!!$value->comment!!}
                                    </p>
                                    <p class="cite">- {{$value->name}}</p>
                                    <p class="cite-dasignation">- {{$value->dasignation}}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>





    </div>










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


    <!-- <section class="events-section">
                                                                                                                                                                                <div class="container">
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
                                                                                                                                                                                </div>
                                                                                                                                                                            </section> -->







    <section class="new-home-makes-us">
        <img src="assets/images/ed_cap1.png" class="course-overview-1">
        <img src="assets/images/dots1.png" class="course-overview-2">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <span class="new-home-makes-us-sub-heading">GENIUS ADVANTAGE</span>
                    <h2 class="new-home-makes-us-heading">What <span><img
                                src="{{url('assets/img/banner/content-highlight.png')}}" alt="">Makes Us</span> the Best
                    </h2>
                </div>
                <div class="col-lg-4 col-md-6 px-2">
                    <div class="my-2">
                        <div class="card">
                            <div class="card-content">
                                <div class="icon-wrap-new">
                                    <img src="{{url('assets/img/banner/research-center.png')}}" alt="" class="img-fluid">
                                </div>
                                <h3>100+ Centers across Pan India</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 px-2">
                    <div class="my-2">
                        <div class="card">
                            <div class="card-content">
                                <div class="icon-wrap-new">
                                    <!-- SAP/Training SVG icon -->
                                    <img src="{{url('assets/img/banner/registered-employee.png')}}" alt="">
                                </div>
                                <h3>70000+ Registered Employers</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 px-2">
                    <div class="my-2">
                        <div class="card">
                            <div class="card-content">
                                <div class="icon-wrap-new">
                                    <img src="{{url('assets/img/banner/institution.png')}}" alt="" class="img-fluid">
                                </div>
                                <h3>No.1+ Accounts & Finance Institute</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 px-2">
                    <div class="my-2">
                        <div class="card">
                            <div class="card-content">
                                <div class="icon-wrap-new">
                                    <img src="{{url('assets/img/banner/distance-learning.png')}}" alt="" class="img-fluid">
                                </div>
                                <h3>Interactive Classes</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 px-2">
                    <div class="my-2">
                        <div class="card">
                            <div class="card-content">
                                <div class="icon-wrap-new">
                                    <!-- SAP/Training SVG icon -->
                                    <img src="{{url('assets/img/banner/practical-training.png')}}" alt="" class="img-fluid">
                                </div>
                                <h3>Practical Training</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 px-2">
                    <div class="my-2">
                        <div class="card">
                            <div class="card-content">
                                <div class="icon-wrap-new">
                                    <img src="{{url('assets/img/banner/job-offer-icon.png')}}" alt="" class="img-fluid">
                                </div>
                                <h3>100% Job Guarantee</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 px-2">
                    <div class="my-2">
                        <div class="card">
                            <div class="card-content">
                                <div class="icon-wrap-new">
                                    <img src="{{url('assets/img/banner/medal.png')}}" alt="" class="img-fluid">
                                </div>
                                <h3>Award Winning</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 px-2">
                    <div class="my-2">
                        <div class="card">
                            <div class="card-content">
                                <div class="icon-wrap-new">
                                    <img src="{{url('assets/img/banner/calendar.png')}}" alt="" class="img-fluid">
                                </div>
                                <h3>Up-to-date</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>






    <div class="section-new-success-stories">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h2 class="section-new-success-stories-heading">Success <span><img
                                src="{{url('assets/img/banner/content-highlight.png')}}" alt="">Stories</span></h2>
                </div>
            </div>

            <div class="owl-carousel success-slider">

                <!-- 8 ITEMS -->
                <!-- Repeat -->
                <div class="item">
                    <div class="video-card" data-video="https://www.youtube.com/embed/WkDyzRz9xn8">
                        <img src="https://img.youtube.com/vi/WkDyzRz9xn8/hqdefault.jpg">

                        <div class="play-wrapper">
                            <div class="button is-play">
                                <span class="button-outer-circle"></span>
                                <span class="button-outer-circle has-scale-animation"></span>
                                <span class="button-outer-circle has-scale-animation has-delay-short"></span>

                                <span class="button-icon">
                                    <svg viewBox="0 0 30 30">
                                        <polygon class="triangle" points="5,0 30,15 5,30"></polygon>
                                        <path class="path" d="M5,0 L30,15 L5,30z"></path>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- duplicate 7 more -->
                <div class="item">
                    <div class="video-card" data-video="https://www.youtube.com/embed/WkDyzRz9xn8"><img
                            src="https://img.youtube.com/vi/WkDyzRz9xn8/hqdefault.jpg">
                        <div class="play-wrapper">
                            <div class="button is-play"><span class="button-outer-circle"></span><span
                                    class="button-outer-circle has-scale-animation"></span><span
                                    class="button-outer-circle has-scale-animation has-delay-short"></span><span
                                    class="button-icon"><svg viewBox="0 0 30 30">
                                        <polygon class="triangle" points="5,0 30,15 5,30"></polygon>
                                        <path class="path" d="M5,0 L30,15 L5,30z"></path>
                                    </svg></span></div>
                        </div>
                    </div>
                </div>
                <div class="item">
                    <div class="video-card" data-video="https://www.youtube.com/embed/WkDyzRz9xn8"><img
                            src="https://img.youtube.com/vi/WkDyzRz9xn8/hqdefault.jpg">
                        <div class="play-wrapper">
                            <div class="button is-play"><span class="button-outer-circle"></span><span
                                    class="button-outer-circle has-scale-animation"></span><span
                                    class="button-outer-circle has-scale-animation has-delay-short"></span><span
                                    class="button-icon"><svg viewBox="0 0 30 30">
                                        <polygon class="triangle" points="5,0 30,15 5,30"></polygon>
                                        <path class="path" d="M5,0 L30,15 L5,30z"></path>
                                    </svg></span></div>
                        </div>
                    </div>
                </div>
                <div class="item">
                    <div class="video-card" data-video="https://www.youtube.com/embed/WkDyzRz9xn8"><img
                            src="https://img.youtube.com/vi/WkDyzRz9xn8/hqdefault.jpg">
                        <div class="play-wrapper">
                            <div class="button is-play"><span class="button-outer-circle"></span><span
                                    class="button-outer-circle has-scale-animation"></span><span
                                    class="button-outer-circle has-scale-animation has-delay-short"></span><span
                                    class="button-icon"><svg viewBox="0 0 30 30">
                                        <polygon class="triangle" points="5,0 30,15 5,30"></polygon>
                                        <path class="path" d="M5,0 L30,15 L5,30z"></path>
                                    </svg></span></div>
                        </div>
                    </div>
                </div>
                <div class="item">
                    <div class="video-card" data-video="https://www.youtube.com/embed/WkDyzRz9xn8"><img
                            src="https://img.youtube.com/vi/WkDyzRz9xn8/hqdefault.jpg">
                        <div class="play-wrapper">
                            <div class="button is-play"><span class="button-outer-circle"></span><span
                                    class="button-outer-circle has-scale-animation"></span><span
                                    class="button-outer-circle has-scale-animation has-delay-short"></span><span
                                    class="button-icon"><svg viewBox="0 0 30 30">
                                        <polygon class="triangle" points="5,0 30,15 5,30"></polygon>
                                        <path class="path" d="M5,0 L30,15 L5,30z"></path>
                                    </svg></span></div>
                        </div>
                    </div>
                </div>
                <div class="item">
                    <div class="video-card" data-video="https://www.youtube.com/embed/WkDyzRz9xn8"><img
                            src="https://img.youtube.com/vi/WkDyzRz9xn8/hqdefault.jpg">
                        <div class="play-wrapper">
                            <div class="button is-play"><span class="button-outer-circle"></span><span
                                    class="button-outer-circle has-scale-animation"></span><span
                                    class="button-outer-circle has-scale-animation has-delay-short"></span><span
                                    class="button-icon"><svg viewBox="0 0 30 30">
                                        <polygon class="triangle" points="5,0 30,15 5,30"></polygon>
                                        <path class="path" d="M5,0 L30,15 L5,30z"></path>
                                    </svg></span></div>
                        </div>
                    </div>
                </div>
                <div class="item">
                    <div class="video-card" data-video="https://www.youtube.com/embed/WkDyzRz9xn8"><img
                            src="https://img.youtube.com/vi/WkDyzRz9xn8/hqdefault.jpg">
                        <div class="play-wrapper">
                            <div class="button is-play"><span class="button-outer-circle"></span><span
                                    class="button-outer-circle has-scale-animation"></span><span
                                    class="button-outer-circle has-scale-animation has-delay-short"></span><span
                                    class="button-icon"><svg viewBox="0 0 30 30">
                                        <polygon class="triangle" points="5,0 30,15 5,30"></polygon>
                                        <path class="path" d="M5,0 L30,15 L5,30z"></path>
                                    </svg></span></div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- LIGHTBOX -->
        <div class="video-lightbox">
            <div class="video-box">
                <span class="close-btn">&times;</span>
                <iframe src="" allowfullscreen></iframe>
            </div>
        </div>
    </div>




@endsection

@section('script')

@endsection