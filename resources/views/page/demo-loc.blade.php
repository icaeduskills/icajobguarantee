


@extends('layouts.main')
    @section('content')
	<!-- Start of breadcrumb section
		============================================= -->
	<section id="breadcrumb" class="inner-banner relative-position backgroud-style"  style="background-image: url({{ (isset($contentMain->banner_image))?getSizedImage('',$contentMain->banner_image):url('assets/images/inner-banners.jpg') }});">
		<div class="container">
			<div class="row">
				<div class="col-md-9">
					<div class="inner-banner-breadcrumb" >
						<span class="breadcrumbElement"> 
							<a href="{{url('/')}}" > Home </a> 
						</span>
						<span class="breadcrumbElement"> 
							 <i class="fas fa-chevron-right"> </i>
						</span> 
						<span class="breadcrumbElement"> 
							{{(isset($contentMain))?$contentMain->name:"Default Page" }}
						 </span>
					</div>
					<div class="inner-banner-content">
						<div class="inner-banner-title">
							<h1>{{(isset($contentMain))?$contentMain->name:"Default Page" }}</h1>
						</div>
						<div class="inner-banner-description">{!! (isset($contentMain))?$contentMain->description:"Default Description" !!}</div>
					</div>
				</div>
				<div class="col-md-3">
					
				</div>
			</div>
		</div>
	</section>



<section class="location-course-sticky-wrapper">

<div class="sticky-container">


    <!-- =====================================================
         SECTION HEADING
    ====================================================== -->

    <div class="section-heading">

        <h2><strong>Explore</strong> Courses by Location</h2>
        <p>Explore popular accounting, finance, taxation and analytics courses available at our locations.</p>
    </div>


    <!-- =====================================================
         STICKY CARDS
    ====================================================== -->

    <div class="sticky-stack">


        <!-- =================================================
             KOLKATA
        ================================================== -->

        <article class="location-card kolkata">
            <div class="location-header">
                <div class="location-name">
                    <div class="location-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <h3>Kolkata</h3>
                        <p>Popular courses in Kolkata</p>
                    </div>
                </div>
                <a href="javascript:void()" onclick="lead_capture_form_btn(1,'')" class="btn btn-center-page mb-2">
                    Book an appointment
                </a>
            </div>


            <div class="location-body">

                <div class="course-heading">

                    <h2>
                        <span>Popular</span>
                        <em>Courses in</em>
                        Kolkata
                    </h2>
                </div>


                <ul class="course-list">

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/gst-course-kolkata" target="_blank">
                                <img src="assets/images/gst-course-in-kolkata.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/advanced-excel-course-in-kolkata" target="_blank">
                                <img src="assets/images/advanced-excel-course-in-kolkata.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/tally-course-in-kolkata" target="_blank">
                                <img src="assets/images/tally-course-in-kolkata.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/sap-course-in-kolkata" target="_blank">
                                <img src="assets/images/sap-course-in-kolkata.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/power-bI-course-in-kolkata" target="_blank">
                                <img src="assets/images/power-bi-course-in-kolkata.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/accounting-course-kolkata" target="_blank">
                                <img src="assets/images/accounting-course-kolkata.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="mis-course-in-kolkata" target="_blank">
                                <img src="assets/images/mis-course-in-kolkata.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/computer-training-centre-in-kolkata" target="_blank">
                                <img src="assets/images/computer-training-centre-in-kolkata.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>
                </ul>

            </div>
        </article>



        <!-- =================================================
             PUNE
        ================================================== -->

        <article class="location-card pune">
            <div class="location-header">
                <div class="location-name">
                    <div class="location-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <h3>Pune</h3>
                        <p>Popular courses in Pune</p>
                    </div>
                </div>
                <a href="javascript:void()" onclick="lead_capture_form_btn(1,'')" class="btn btn-center-page mb-2">
                    Book an appointment
                </a>
            </div>


            <div class="location-body">

                <div class="course-heading">

                    <h2>
                        <span>Popular</span>
                        <em>Courses in</em>
                        Pune
                    </h2>
                </div>


                <ul class="course-list">

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/gst-course-in-pune" target="_blank">
                                <img src="assets/images/gst-course-pune.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/advanced-excel-course-in-pune" target="_blank">
                                <img src="assets/images/advanced-excel-course-in-pune.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/tally-course-in-pune" target="_blank">
                                <img src="assets/images/tally-course-in-pune.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/sap-course-in-pune" target="_blank">
                                <img src="assets/images/sap-course-in-pune.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <!-- <li>
                        <div class="course-item">
                            <a href="#" target="_blank">
                                <img src="assets/images/gst-course-in-kolkata.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li> -->

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/accounting-course-in-pune" target="_blank">
                                <img src="assets/images/accounting-course-in-pune.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/computer-course-in-pune" target="_blank">
                                <img src="assets/images/computer-course-in-pune.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/mis-course-in-pune" target="_blank">
                                <img src="assets/images/mis-course-in-pune.jpg" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                </ul>

            </div>
        </article>



        <!-- =================================================
             MUMBAI
        ================================================== -->

        <article class="location-card mumbai">

            <div class="location-header">

                <div class="location-name">

                    <div class="location-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>

                    <div>
                        <h3>Mumbai</h3>
                        <p>Popular courses in Mumbai</p>
                    </div>

                </div>
                <a href="javascript:void()" onclick="lead_capture_form_btn(1,'')" class="btn btn-center-page mb-2">
                    Book an appointment
                </a>
            </div>


            <div class="location-body">

                <div class="course-heading">

                    <h2>
                        <span>Popular</span>
                        <em>Courses in</em>
                        Mumbai
                    </h2>
                </div>


                <ul class="course-list">

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/gst-course-in-mumbai" target="_blank">
                                <img src="assets/images/gst-classes-mumbai.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/advanced-excel-course-in-chennai" target="_blank">
                                <img src="assets/images/advanced-excel-course-in-mumbai.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/tally-course-in-mumbai" target="_blank">
                                <img src="assets/images/tally-course-in-mumbai.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/sap-course-in-mumbai" target="_blank">
                                <img src="assets/images/sap-course-in-mumbai.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/power-bi-course-in-mumbai" target="_blank">
                                <img src="assets/images/power-bi-course-in-mumbai.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/accounting-course-in-mumbai" target="_blank">
                                <img src="assets/images/accounting-course-in-mumbai.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/computer-classes-in-mumbai" target="_blank">
                                <img src="assets/images/accounting-course-in-mumbai.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/mis-course-in-mumbai" target="_blank">
                                <img src="assets/images/mis-course-in-mumbai.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                </ul>

            </div>
        </article>



        <!-- =================================================
             DELHI
        ================================================== -->

        <article class="location-card delhi">

            <div class="location-header">

                <div class="location-name">

                    <div class="location-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>

                    <div>
                        <h3>Delhi</h3>
                        <p>Popular courses in Delhi</p>
                    </div>

                </div>

                <a href="javascript:void()" onclick="lead_capture_form_btn(1,'')" class="btn btn-center-page mb-2">
                    Book an appointment
                </a>
            </div>


            <div class="location-body">

                <div class="course-heading">

                    <h2>
                        <span>Popular</span>
                        <em>Courses in</em>
                        Delhi
                    </h2>
                </div>


                <ul class="course-list">

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/gst-course-delhi" target="_blank">
                                <img src="assets/images/gst-course-delhi.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/advanced-excel-course-in-delhi" target="_blank">
                                <img src="assets/images/advanced-excel-course-in-delhi.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/tally-course-in-delhi" target="_blank">
                                <img src="assets/images/tally-course-in-delhi.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/sap-course-in-delhi" target="_blank">
                                <img src="assets/images/sap-course-in-delhi.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/power-bi-course-in-delhi" target="_blank">
                                <img src="assets/images/power-bi-course-in-delhi.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/accounting-course-in-delhi" target="_blank">
                                <img src="assets/images/accounting-course-in-delhi.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/best-computer-institute-in-delhi" target="_blank">
                                <img src="assets/images/best-computer-institute-in-delhi.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/mis-course-in-delhi" target="_blank">
                                <img src="assets/images/mis-course-in-delhi.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                </ul>

            </div>
        </article>



        <!-- =================================================
             HYDERABAD
        ================================================== -->

        <article class="location-card hyderabad">
            <div class="location-header">
                <div class="location-name">
                    <div class="location-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <h3>Hyderabad</h3>
                        <p>Popular courses in Hyderabad</p>
                    </div>
                </div>
                <a href="javascript:void()" onclick="lead_capture_form_btn(1,'')" class="btn btn-center-page mb-2">
                    Book an appointment
                </a>
            </div>


            <div class="location-body">

                <div class="course-heading">

                    <h2>
                        <span>Popular</span>
                        <em>Courses in</em>
                        Hyderabad
                    </h2>
                </div>


                <ul class="course-list">

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/gst-course-hyderabad" target="_blank">
                                <img src="assets/images/gst-course-hyderabad.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/advanced-excel-course-in-hyderabad" target="_blank">
                                <img src="assets/images/advanced-excel-course-in-hyderabad.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/tally-course-in-hyderabad" target="_blank">
                                <img src="assets/images/tally-course-in-hyderabad.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/sap-course-in-hyderabad" target="_blank">
                                <img src="assets/images/sap-course-in-hyderabad.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>
                    <!-- <li>
                        <div class="course-item">
                            <a href="#" target="_blank">
                                <img src="assets/images/gst-course-in-kolkata.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li> -->

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/accounting-course-in-hyderabad" target="_blank">
                                <img src="assets/images/accounting-course-in-hyderabad.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>
                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/computer-courses-in-hyderabad" target="_blank">
                                <img src="assets/images/computer-courses-in-hyderabad.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/mis-course-in-hyderabad" target="_blank">
                                <img src="assets/images/mis-course-in-hyderabad.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                </ul>

            </div>
        </article>



        <!-- =================================================
             CHENNAI
        ================================================== -->

        <article class="location-card chennai">

            <div class="location-header">

                <div class="location-name">

                    <div class="location-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>

                    <div>
                        <h3>Chennai</h3>
                        <p>Popular courses in Chennai</p>
                    </div>

                </div>
                <a href="javascript:void()" onclick="lead_capture_form_btn(1,'')" class="btn btn-center-page mb-2">
                    Book an appointment
                </a>
            </div>


            <div class="location-body">

                <div class="course-heading">

                    <h2>
                        <span>Popular</span>
                        <em>Courses in</em>
                        Chennai
                    </h2>
                </div>


                <ul class="course-list">

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/gst-course-chennai" target="_blank">
                                <img src="assets/images/gst-course-chennai.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/advanced-excel-course-in-chennai" target="_blank">
                                <img src="assets/images/advanced-excel-course-in-chennai.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>
                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/tally-course-in-chennai" target="_blank">
                                <img src="assets/images/tally-course-in-chennai.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/sap-course-in-chennai" target="_blank">
                                <img src="assets/images/sap-course-in-chennai.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>
                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/power-bi-course-in-chennai" target="_blank">
                                <img src="assets/images/power-bi-course-in-chennai.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/accounting-course-in-chennai" target="_blank">
                                <img src="assets/images/accounting-course-in-chennai.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>
                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/computer-class-in-chennai" target="_blank">
                                <img src="assets/images/computer-class-in-chennai.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/mis-course-in-chennai" target="_blank">
                                <img src="assets/images/mis-course-in-chennai.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                </ul>

            </div>
        </article>



        <!-- =================================================
             AHMEDABAD
        ================================================== -->

        <article class="location-card ahmedabad">

            <div class="location-header">

                <div class="location-name">

                    <div class="location-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>

                    <div>
                        <h3>Ahmedabad</h3>
                        <p>Popular courses in Ahmedabad</p>
                    </div>

                </div>
                <a href="javascript:void()" onclick="lead_capture_form_btn(1,'')" class="btn btn-center-page mb-2">
                    Book an appointment
                </a>
            </div>


            <div class="location-body">

                <div class="course-heading">

                    <h2>
                        <span>Popular</span>
                        <em>Courses in</em>
                        Ahmedabad
                    </h2>
                </div>


                <ul class="course-list">

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/gst-course-ahmedabad" target="_blank">
                                <img src="assets/images/gst-course-ahmedabad.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/advanced-excel-course-in-ahmedabad" target="_blank">
                                <img src="assets/images/advanced-excel-course-in-ahmedabad.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>
                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/tally-course-in-ahmedabad" target="_blank">
                                <img src="assets/images/tally-course-in-ahmedabad.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/sap-course-in-ahmedabad" target="_blank">
                                <img src="assets/images/sap-course-in-ahmedabad.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>
                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/power-bi-course-in-ahmedabad" target="_blank">
                                <img src="assets/images/power-bi-course-in-ahmedabad.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/accounting-course-in-ahmedabad" target="_blank">
                                <img src="assets/images/accounting-course-in-ahmedabad.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>
                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/computer-courses-in-ahmedabad" target="_blank">
                                <img src="assets/images/computer-courses-in-ahmedabad.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/mis-course-in-ahmedabad" target="_blank">
                                <img src="assets/images/mis-course-in-ahmedabad.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                </ul>

            </div>
        </article>



        <!-- =================================================
             BANGALORE
        ================================================== -->

        <article class="location-card bangalore">
            <div class="location-header">
                <div class="location-name">
                    <div class="location-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <h3>Bangalore</h3>
                        <p>Popular courses in Bangalore</p>
                    </div>
                </div>
                <a href="javascript:void()" onclick="lead_capture_form_btn(1,'')" class="btn btn-center-page mb-2">
                    Book an appointment
                </a>
            </div>


            <div class="location-body">

                <div class="course-heading">

                    <h2>
                        <span>Popular</span>
                        <em>Courses in</em>
                        Bangalore
                    </h2>
                </div>


                <ul class="course-list">

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/gst-course-in-bangalore" target="_blank">
                                <img src="assets/images/gst-course-bangalore.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/advanced-excel-course-in-bangalore" target="_blank">
                                <img src="assets/images/advanced-excel-course-in-bangalore.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>
                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/tally-course-in-bangalore" target="_blank">
                                <img src="assets/images/tally-course-in-bangalore.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/sap-course-in-bangalore" target="_blank">
                                <img src="assets/images/sap-course-in-bangalore.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>
                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/power-bi-course-in-bangalore">
                                <img src="assets/images/power-bi-course-in-bangalore.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/accounting-course-in-bangalore" target="_blank">
                                <img src="assets/images/accounting-course-in-bangalore.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>
                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/computer-classes-in-bangalore" target="_blank">
                                <img src="assets/images/computer-classes-in-bangalore.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="course-item">
                            <a href="https://www.icajobguarantee.com/location/mis-course-in-bangalore" target="_blank">
                                <img src="assets/images/mis-course-in-bangalore.webp" alt="" class="img-fluid">
                            </a>
                        </div>
                    </li>

                </ul>

            </div>
        </article>


    </div>

</div>

</section>
	










    @endsection
@section('script')
<!-- ============================================================== -->
<!-- CHARTS -->
@endsection