@extends('layouts.main')
    @section('content')
	<!-- Start of breadcrumb section
		============================================= -->
	
    <section class="ica-employer-hero">
        <div class="container">
            <div class="row align-items-center">
                <!-- LEFT CONTENT -->
                <div class="col-lg-7">
                        <div class="hero-content">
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
                        <h1 class="hero-title">What Employers Say About <span>Hiring From ICA</span></h1>
                        <p class="hero-description">Companies in accounts, finance, banking, and IT hire people trained at ICA Edu Skills. Here, you can listen to these employers and meet some of our students who now work in good companies.</p>
                        <div class="hero-buttons">
                            <a href="#partner" class="hero-btn hero-btn-primary">
                                Partner With ICA Edu Skills
                                <i class="fa fa-arrow-right"></i>
                            </a>
                            <a href="#stories" class="hero-btn hero-btn-outline">
                                See Success Stories
                                <i class="fa fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- RIGHT IMAGE -->
                <div class="col-lg-5">
                    <div class="hero-image-area">
                        <div class="image-accent"></div>
                        <div class="hero-image-frame">
                            <img src="https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1000&q=85" alt="Professionals working together in an office">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="ica-employer-stats">
        <div class="container">
            <div class="stats-main">
                <div class="stats-grid">
                    <div class="stats-item">
                        <div class="stats-number">70K+</div>
                        <div class="stats-label">
                            Registered Employers
                        </div>
                    </div>
                    <div class="stats-item">
                        <div class="stats-number">30</div>
                        <div class="stats-label">
                            Placement Offices
                        </div>
                    </div>
                    <div class="stats-item">
                        <div class="stats-number">100+</div>
                        <div class="stats-label">
                            Centres Pan-India
                        </div>
                    </div>
                    <div class="stats-item">
                        <div class="stats-number">600K+</div>
                        <div class="stats-label">
                            Students Trained
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <section class="ica-employer-video-section-wrapper">

        <div class="container">

            <!-- Section Heading -->
            <div class="ica-video-heading text-center">
                <span class="ica-video-subtitle">OUR VIDEO GALLERY</span>
                <h2>Hear What Employers Say About ICA</h2>
                <p>Discover how ICA connects skilled students with leading employers and builds successful career opportunities.</p>
            </div>

            <!-- Video Gallery -->
            <div class="row g-4 ica-video-gallery">
                <div class="col-lg-4 col-md-6">
                    <div class="ica-video-card">
                        <a href="https://www.youtube.com/watch?v=NOPvm5Cv7wk" class="ica-video-popup">
                            <div class="ica-video-thumbnail">
                                <img src="https://img.youtube.com/vi/NOPvm5Cv7wk/hqdefault.jpg" alt="ICA Employer Testimonial Video" loading="lazy">
                                <span class="ica-video-play">
                                    <i class="fas fa-play"></i>
                                </span>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="ica-video-card">
                        <a href="https://www.youtube.com/watch?v=VVM0OMckY0g" class="ica-video-popup">
                            <div class="ica-video-thumbnail">
                                <img src="https://img.youtube.com/vi/VVM0OMckY0g/hqdefault.jpg" alt="Employer Testimonial Video 2">
                                <span class="ica-video-play">
                                    <i class="fas fa-play"></i>
                                </span>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="ica-video-card">
                        <a href="https://www.youtube.com/watch?v=M-Yb5EUahss" class="ica-video-popup">
                            <div class="ica-video-thumbnail">
                                <img src="https://img.youtube.com/vi/M-Yb5EUahss/hqdefault.jpg" alt="Employer Testimonial Video 3">
                                <span class="ica-video-play">
                                    <i class="fas fa-play"></i>
                                </span>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="ica-video-card">
                        <a href="https://www.youtube.com/watch?v=1mjMI84xCyA" class="ica-video-popup">
                            <div class="ica-video-thumbnail">
                                <img src="https://img.youtube.com/vi/1mjMI84xCyA/hqdefault.jpg" alt="Employer Testimonial Video 4">
                                <span class="ica-video-play">
                                    <i class="fas fa-play"></i>
                                </span>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="ica-video-card">
                        <a href="https://www.youtube.com/watch?v=VKlkJ_w7J9Y" class="ica-video-popup">
                            <div class="ica-video-thumbnail">
                                <img src="https://img.youtube.com/vi/VKlkJ_w7J9Y/hqdefault.jpg"
                                    alt="Employer Testimonial Video 7">
                                <span class="ica-video-play">
                                    <i class="fas fa-play"></i>
                                </span>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="ica-video-card">
                        <a href="https://www.youtube.com/watch?v=n0FVoBmajpo" class="ica-video-popup">
                            <div class="ica-video-thumbnail">
                                <img src="https://img.youtube.com/vi/n0FVoBmajpo/hqdefault.jpg" alt="Employer Testimonial Video 6">
                                <span class="ica-video-play">
                                    <i class="fas fa-play"></i>
                                </span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <div class="ica-video-bottom text-center">
                <a href="https://www.youtube.com/playlist?list=PLV2UDRlVBMIrVaR_8Tr-bsH5qjp9gKunr"
                target="_blank" rel="noopener">
                    Explore More Videos
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>












	


<section class="ica-company-section" id="companies">

    <div class="container">

        <!-- SECTION HEADER -->

        <div class="company-header">

            <div class="company-eyebrow">
                <i class="fa-solid fa-building-user"></i>
                Our Alumni At Work
            </div>

            <h2 class="company-title">
                Companies that have hired
                <span>ICA talent</span>
            </h2>

            <p class="company-description">
                From global consulting firms and banks to fast-growing
                Indian enterprises, ICA graduates contribute across
                accounts, finance, taxation and ERP roles.
            </p>

        </div>


        <!-- COMPANY LOGO GRID -->

        <div class="company-logo-grid">

            <div class="company-logo-card">
                <img src="https://www.icajobguarantee.com/public/upload/2026-08-06/thumb_pwc-logo.webp"
                     alt="PwC" loading="lazy">
            </div>

            <div class="company-logo-card">
                <img src="https://www.icajobguarantee.com/public/upload/2023-02-20/thumb_amazon-logo.png"
                     alt="Amazon" loading="lazy">
            </div>

            <div class="company-logo-card">
                <img src="https://www.icajobguarantee.com/public/upload/2026-07-31/thumb_accenture-logo.webp"
                     alt="Accenture" loading="lazy">
            </div>

            <div class="company-logo-card">
                <img src="https://www.icajobguarantee.com/public/upload/2026-09-09/thumb_tcs-logo.webp"
                     alt="TCS" loading="lazy">
            </div>

            <div class="company-logo-card">
                <img src="https://www.icajobguarantee.com/public/upload/2026-08-05/thumb_kpmg-logo.webp"
                     alt="KPMG" loading="lazy">
            </div>

            <div class="company-logo-card">
                <img src="https://www.icajobguarantee.com/public/upload/2023-02-20/thumb_capgemini-logo.png"
                     alt="Capgemini" loading="lazy">
            </div>

            <div class="company-logo-card">
                <img src="https://www.icajobguarantee.com/public/upload/2026-09-09/thumb_genpact_logo.webp"
                     alt="Genpact" loading="lazy">
            </div>

            <div class="company-logo-card">
                <img src="https://www.icajobguarantee.com/public/upload/2026-08-05/thumb_cognizant-logo.webp"
                     alt="Cognizant" loading="lazy">
            </div>

            <div class="company-logo-card">
                <img src="https://www.icajobguarantee.com/public/upload/2026-09-07/thumb_ibm-logo.webp"
                     alt="IBM" loading="lazy">
            </div>

            <div class="company-logo-card">
                <img src="https://www.icajobguarantee.com/public/upload/2023-02-20/thumb_itc-logo.png"
                     alt="ITC" loading="lazy">
            </div>

            <div class="company-logo-card">
                <img src="https://www.icajobguarantee.com/public/upload/2023-02-20/thumb_bandhan-bank-logo.png"
                     alt="Bandhan Bank" loading="lazy">
            </div>

            <div class="company-logo-card">
                <img src="https://www.icajobguarantee.com/public/upload/2026-08-05/thumb_tata-motors.webp"
                     alt="Tata Motors" loading="lazy">
            </div>

            <div class="company-logo-card">
                <img src="https://www.icajobguarantee.com/public/upload/2026-07-31/thumb_aditya-birla-group-logo.webp"
                     alt="Aditya Birla Group" loading="lazy">
            </div>

            <div class="company-logo-card">
                <img src="https://www.icajobguarantee.com/public/upload/2026-08-31/thumb_l%26t-logo.webp"
                     alt="Larsen & Toubro" loading="lazy">
            </div>

            <div class="company-logo-card">
                <img src="https://www.icajobguarantee.com/public/upload/2026-09-07/thumb_phillips-logo.webp"
                     alt="Philips" loading="lazy">
            </div>

            <div class="company-logo-card">
                <img src="https://www.icajobguarantee.com/public/upload/2026-09-14/thumb_titan-logo.webp"
                     alt="Titan" loading="lazy">
            </div>

            <div class="company-logo-card">
                <img src="https://www.icajobguarantee.com/public/upload/2026-08-20/thumb_honda-logo.png"
                     alt="Honda" loading="lazy">
            </div>

            <div class="company-logo-card">
                <img src="https://www.icajobguarantee.com/public/upload/2026-09-14/thumb_wns-logo.webp" alt="WNS" loading="lazy">
            </div>
        </div>
    </div>
</section>




<!-- <section class="section-recruiters-wrapper" id="recruiters">

    <div class="recruiters-container">

        <div class="recruiters-section-head">

            <p class="recruiters-eyebrow">
                In Their Own Words
            </p>

            <h2>
                What recruiters say about
                <span class="recruiters-title-highlight">
                    ICA graduates
                </span>
            </h2>

            <p>
                Direct feedback from the HR leaders and hiring managers
                who work with ICA talent on the ground.
            </p>

        </div>


       

        <div class="recruiters-grid">
            <article class="recruiters-card">
                <span class="recruiters-draft-tag">
                    Awaiting verified quote
                </span>

                <div class="recruiters-quote-mark">
                    &ldquo;
                </div>

                <blockquote>
                    Recruiter feedback on candidate readiness,
                    software skills and day-one performance goes here.
                </blockquote>

                <div class="recruiters-profile">

                    <div class="recruiters-avatar" aria-hidden="true">

                        <img src="https://placehold.co/100x100" alt="" class="img-fluid">

                    </div>

                    <div>
                        <div class="recruiters-name">
                            Recruiter Name
                        </div>

                        <div class="recruiters-designation">
                            Designation, Company
                        </div>
                    </div>

                </div>

            </article>

            <article class="recruiters-card">

                <span class="recruiters-draft-tag">
                    Awaiting verified quote
                </span>

                <div class="recruiters-quote-mark">
                    &ldquo;
                </div>

                <blockquote>
                    Recruiter feedback on candidate readiness,
                    software skills and day-one performance goes here.
                </blockquote>

                <div class="recruiters-profile">

                    <div class="recruiters-avatar" aria-hidden="true">
                        <img src="https://placehold.co/100x100" alt="" class="img-fluid">
                    </div>

                    <div>
                        <div class="recruiters-name">
                            Recruiter Name
                        </div>

                        <div class="recruiters-designation">
                            Designation, Company
                        </div>
                    </div>

                </div>

            </article>

            <article class="recruiters-card">

                <span class="recruiters-draft-tag">
                    Awaiting verified quote
                </span>

                <div class="recruiters-quote-mark">
                    &ldquo;
                </div>

                <blockquote>
                    Recruiter feedback on candidate readiness,
                    software skills and day-one performance goes here.
                </blockquote>

                <div class="recruiters-profile">

                    <div class="recruiters-avatar" aria-hidden="true">
                        <img src="https://placehold.co/100x100" alt="" class="img-fluid">
                    </div>

                    <div>
                        <div class="recruiters-name">
                            Recruiter Name
                        </div>

                        <div class="recruiters-designation">
                            Designation, Company
                        </div>
                    </div>

                </div>

            </article>


        </div>

    </div>

</section> -->













<section class="ica-comparison-section">

    <div class="ica-comparison-container">

        <!-- Section Heading -->
        <div class="ica-comparison-heading">

            <span class="ica-comparison-tag">
                <span></span> THE ICA DIFFERENCE
            </span>

            <h2>
                Why ICA talent performs
                <span>from day one.</span>
            </h2>

            <p>
                ICA training is built around practical, software-led,
                interview-ready learning, so graduates arrive prepared
                for real workplace demands.
            </p>

        </div>


        <!-- Training Highlight -->
        <div class="ica-training-highlight">

            <div class="ica-highlight-content">

                <span class="ica-highlight-label">
                    <i class="fas fa-graduation-cap"></i>
                    OUR TRAINING APPROACH
                </span>

                <div class="ica-highlight-number">
                    90<span>%</span>
                </div>

                <h3>Practical learning. Real workplace skills.</h3>

                <p>At ICA Edu Skills, students practise on software built by our own team. These are practice replicas of accounting software such as Tally, and of govt portals for GST, TDS, ESI, ITR and more. They look and work like the real ones. Students can do the same task many times, make mistakes, and learn from them. So when they join your team, the work is not new to them.</p>

                <div class="ica-highlight-points">

                    <span>
                        <i class="fas fa-check-circle"></i>
                        Project-led learning
                    </span>

                    <span>
                        <i class="fas fa-check-circle"></i>
                        Workplace focused
                    </span>

                </div>

            </div>

            <div class="ica-highlight-icon">
                <i class="ri-macbook-line"></i>
            </div>

        </div>


        <!-- Comparison Table -->
        <div class="ica-table-wrapper">

            <div class="ica-table-heading">

                <div>
                    <span class="ica-table-subtitle">
                        A CLOSER LOOK
                    </span>

                    <h3>How ICA candidates stand apart</h3>
                </div>

                <span class="ica-table-note">
                    <i class="fas fa-chart-line"></i>
                    Training comparison
                </span>

            </div>


            <div class="ica-responsive-table">

                <table class="ica-comparison-table">

                    <thead>
                        <tr>

                            <th class="ica-feature-column">
                                What to look for
                            </th>

                            <th class="ica-candidate-column">
                                <span class="ica-column-icon">
                                    <i class="ri-award-fill"></i>
                                </span>
                                ICA Edu Skill student
                            </th>

                            <th class="ica-typical-column">
                                <span class="ica-column-icon">
                                    <i class="fas fa-user"></i>
                                </span>
                                Most freshers
                            </th>

                        </tr>
                    </thead>


                    <tbody>

                        <!-- 01 -->
                        <tr>

                            <td class="ica-feature-cell">

                                <div class="ica-feature-info">

                                    <span class="ica-feature-number">
                                        01
                                    </span>

                                    <div>
                                        <strong>Practical training</strong>
                                    </div>

                                </div>

                            </td>

                            <td class="ica-candidate-cell">

                                <span class="ica-mobile-label">
                                    ICA CANDIDATE
                                </span>

                                <div class="ica-cell-content">
                                    <i class="fas fa-check-circle"></i>
                                    <strong>
                                        90% practical, with projects
                                    </strong>
                                </div>

                            </td>

                            <td class="ica-typical-cell">

                                <span class="ica-mobile-label">
                                    TYPICAL FRESHER
                                </span>

                                <div class="ica-cell-content">
                                    <i class="fas fa-minus-circle"></i>
                                    <strong>
                                        Mostly theory
                                    </strong>
                                </div>

                            </td>

                        </tr>


                        <!-- 02 -->
                        <tr>

                            <td class="ica-feature-cell">

                                <div class="ica-feature-info">

                                    <span class="ica-feature-number">
                                        02
                                    </span>

                                    <div>
                                        <strong>Office software</strong>
                                    </div>

                                </div>

                            </td>

                            <td class="ica-candidate-cell">

                                <span class="ica-mobile-label">
                                    ICA CANDIDATE
                                </span>

                                <div class="ica-cell-content">
                                    <i class="fas fa-check-circle"></i>
                                    <strong>
                                        Tally, GST portal, SAP, Excel and Zoho
                                    </strong>
                                </div>

                            </td>

                            <td class="ica-typical-cell">

                                <span class="ica-mobile-label">
                                    TYPICAL FRESHER
                                </span>

                                <div class="ica-cell-content">
                                    <i class="fas fa-minus-circle"></i>
                                    <strong>
                                        Little practice
                                    </strong>
                                </div>

                            </td>

                        </tr>


                        <!-- 03 -->
                        <tr>

                            <td class="ica-feature-cell">

                                <div class="ica-feature-info">

                                    <span class="ica-feature-number">
                                        03
                                    </span>

                                    <div>
                                        <strong>Practice on real work</strong>
                                    </div>

                                </div>

                            </td>

                            <td class="ica-candidate-cell">

                                <span class="ica-mobile-label">
                                    ICA CANDIDATE
                                </span>

                                <div class="ica-cell-content">
                                    <i class="fas fa-check-circle"></i>
                                    <strong>
                                        Practice on our own replicas of Tally and the GST, TDS, ESI and ITR portals
                                    </strong>
                                </div>

                            </td>

                            <td class="ica-typical-cell">

                                <span class="ica-mobile-label">
                                    TYPICAL FRESHER
                                </span>

                                <div class="ica-cell-content">
                                    <i class="fas fa-minus-circle"></i>
                                    <strong>
                                        Rarely get this
                                    </strong>
                                </div>

                            </td>

                        </tr>


                        <!-- 04 -->
                        <tr>

                            <td class="ica-feature-cell">

                                <div class="ica-feature-info">

                                    <span class="ica-feature-number">
                                        04
                                    </span>

                                    <div>
                                        <strong>Interview practice</strong>
                                    </div>

                                </div>

                            </td>

                            <td class="ica-candidate-cell">

                                <span class="ica-mobile-label">
                                    ICA CANDIDATE
                                </span>

                                <div class="ica-cell-content">
                                    <i class="fas fa-check-circle"></i>
                                    <strong>
                                        Mock interviews and communication classes
                                    </strong>
                                </div>

                            </td>

                            <td class="ica-typical-cell">

                                <span class="ica-mobile-label">
                                    TYPICAL FRESHER
                                </span>

                                <div class="ica-cell-content">
                                    <i class="fas fa-minus-circle"></i>
                                    <strong>
                                        Prepare on their own
                                    </strong>
                                </div>

                            </td>

                        </tr>


                        <!-- 05 -->
                        <tr>

                            <td class="ica-feature-cell">

                                <div class="ica-feature-info">

                                    <span class="ica-feature-number">
                                        05
                                    </span>

                                    <div>
                                        <strong>Help with jobs</strong>
                                    </div>

                                </div>

                            </td>

                            <td class="ica-candidate-cell">

                                <span class="ica-mobile-label">
                                    ICA CANDIDATE
                                </span>

                                <div class="ica-cell-content">
                                    <i class="fas fa-check-circle"></i>
                                    <strong>
                                        30+ placement offices and ATJ card
                                    </strong>
                                </div>

                            </td>

                            <td class="ica-typical-cell">

                                <span class="ica-mobile-label">
                                    TYPICAL FRESHER
                                </span>

                                <div class="ica-cell-content">
                                    <i class="fas fa-minus-circle"></i>
                                    <strong>
                                        Search on their own
                                    </strong>
                                </div>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>


        <!-- Statistics -->
        <div class="ica-comparison-stats">

            <div class="ica-stat-item">

                <div class="ica-stat-icon">
                    <i class="fas fa-chart-pie"></i>
                </div>

                <div class="ica-stat-content">
                    <strong>90%</strong>
                    <p>Practical, hands-on training</p>
                </div>

            </div>


            <div class="ica-stat-item">

                <div class="ica-stat-icon">
                    <i class="ri-user-follow-fill"></i>
                </div>

                <div class="ica-stat-content">
                    <strong>00%</strong>
                    <p>Graduates placed within target window</p>
                    <small>Replace with verified data</small>
                </div>

            </div>


            <div class="ica-stat-item">

                <div class="ica-stat-icon">
                    <i class="fas fa-star"></i>
                </div>

                <div class="ica-stat-content">
                    <strong>00</strong>
                    <p>Average recruiter satisfaction score</p>
                    <small>Replace with verified data</small>
                </div>

            </div>

        </div>

    </div>

</section>




<section class="ica-career-stories-wrapper" id="stories">
    <div class="career-stories-container">

        <!-- Section Heading -->
        <div class="career-stories-heading">
            <div class="career-heading-content">
                <span class="career-eyebrow">CAREERS LAUNCHED</span>
                <h2>From classroom to career, <span>real stories.</span></h2>
                <p>
                    Thousands of ICA students step into professional roles every year.
                    A few of them, in their own words.
                </p>
            </div>
        </div>

        <!-- Student Stories -->
        <div class="career-stories-grid">

            <!-- Story 1 -->
            <article class="career-story-card">
                <div class="career-card-top">
                    <div class="career-student-profile">
                        <img src="https://www.icajobguarantee.com/public/upload/2025-11-17/1-annriya-joji.webp"
                             alt="Annriya Joji" loading="lazy">
                        <div class="career-student-info">
                            <h3>Annriya Joji</h3>
                            <p>ICICI Bank</p>
                        </div>
                    </div>
                    <span class="career-quote-icon">
                        <i class="ri-double-quotes-r"></i>
                    </span>
                </div>

                <div class="career-placement-tag">
                    <i class="ri-checkbox-circle-fill"></i> Placed
                </div>

                <blockquote>
                    The CIA course helped me master accounting essentials, taxation,
                    Tally and GST through hands-on practice. The real-time learning
                    made me confident and job-ready.
                </blockquote>

                <div class="career-card-footer">
                    <span class="career-course-label">CIA</span>
                    <span class="career-story-index">01</span>
                </div>
            </article>

            <!-- Story 2 -->
            <article class="career-story-card">
                <div class="career-card-top">
                    <div class="career-student-profile">
                        <img src="https://www.icajobguarantee.com/public/upload/2025-11-18/nilanjan-maiti.webp"
                             alt="Nilanjan Maiti" loading="lazy">
                        <div class="career-student-info">
                            <h3>Nilanjan Maiti</h3>
                            <p>Bandhan Bank</p>
                        </div>
                    </div>
                    <span class="career-quote-icon">
                        <i class="ri-double-quotes-r"></i>
                    </span>
                </div>

                <div class="career-placement-tag">
                    <i class="ri-checkbox-circle-fill"></i> Placed
                </div>

                <blockquote>
                    The instructors were extremely knowledgeable and always ready
                    to clarify doubts, which made complex accounting principles
                    feel very manageable.
                </blockquote>

                <div class="career-card-footer">
                    <span class="career-course-label">CIA Accounting</span>
                    <span class="career-story-index">02</span>
                </div>
            </article>

            <!-- Story 3 -->
            <article class="career-story-card">
                <div class="career-card-top">
                    <div class="career-student-profile">
                        <img src="https://www.icajobguarantee.com/public/upload/2026-03-10/shreyasi-manna.webp"
                             alt="Shreyasi Manna" loading="lazy">
                        <div class="career-student-info">
                            <h3>Shreyasi Manna</h3>
                            <p>HDFC Bank</p>
                        </div>
                    </div>
                    <span class="career-quote-icon">
                        <i class="ri-double-quotes-r"></i>
                    </span>
                </div>

                <div class="career-placement-tag">
                    <i class="ri-checkbox-circle-fill"></i> Placed
                </div>

                <blockquote>
                    ICA provided practical training in accounting software and GST,
                    along with great guidance from experienced trainers.
                    The right decision for my career.
                </blockquote>

                <div class="career-card-footer">
                    <span class="career-course-label">CIA Accounting</span>
                    <span class="career-story-index">03</span>
                </div>
            </article>

            <!-- Story 4 -->
            <article class="career-story-card">
                <div class="career-card-top">
                    <div class="career-student-profile">
                        <img src="https://www.icajobguarantee.com/public/upload/2025-10-13/anish-chatterjee.webp"
                             alt="Anish Chatterjee" loading="lazy">
                        <div class="career-student-info">
                            <h3>Anish Chatterjee</h3>
                            <p>Capgemini</p>
                        </div>
                    </div>
                    <span class="career-quote-icon">
                        <i class="ri-double-quotes-r"></i>
                    </span>
                </div>

                <div class="career-placement-tag">
                    <i class="ri-checkbox-circle-fill"></i> Placed
                </div>

                <blockquote>
                    A strong foundation in accounting, taxation and finance tools
                    like Tally and GST. The practical approach and real-time
                    training made me confident and job-ready.
                </blockquote>

                <div class="career-card-footer">
                    <span class="career-course-label">CIA</span>
                    <span class="career-story-index">04</span>
                </div>
            </article>

            <!-- Story 5 -->
            <article class="career-story-card">
                <div class="career-card-top">
                    <div class="career-student-profile">
                        <img src="https://www.icajobguarantee.com/public/upload/2024-07-06/sonam-kumari.webp"
                             alt="Sonam Kumari" loading="lazy">
                        <div class="career-student-info">
                            <h3>Sonam Kumari</h3>
                            <p>TCS</p>
                        </div>
                    </div>
                    <span class="career-quote-icon">
                        <i class="ri-double-quotes-r"></i>
                    </span>
                </div>

                <div class="career-placement-tag">
                    <i class="ri-checkbox-circle-fill"></i> Placed
                </div>

                <blockquote>
                    In-depth training on formulas and automation made me a standout.
                    A smart move for anyone wanting to boost their Excel expertise.
                </blockquote>

                <div class="career-card-footer">
                    <span class="career-course-label">Advanced Excel</span>
                    <span class="career-story-index">05</span>
                </div>
            </article>

            <!-- Story 6 -->
            <article class="career-story-card">
                <div class="career-card-top">
                    <div class="career-student-profile">
                        <img src="https://www.icajobguarantee.com/public/upload/2025-05-08/ankita-parvin-more.webp"
                             alt="Ankita Parvin More" loading="lazy">
                        <div class="career-student-info">
                            <h3>Ankita Parvin More</h3>
                            <p>Larsen &amp; Toubro</p>
                        </div>
                    </div>
                    <span class="career-quote-icon">
                        <i class="ri-double-quotes-r"></i>
                    </span>
                </div>

                <div class="career-placement-tag">
                    <i class="ri-checkbox-circle-fill"></i> Placed
                </div>

                <blockquote>
                    The CIA course was intensive and well-structured. The hands-on
                    training with real software tools was amazing, and I got placed
                    right after completing it.
                </blockquote>

                <div class="career-card-footer">
                    <span class="career-course-label">CIA</span>
                    <span class="career-story-index">06</span>
                </div>
            </article>

        </div>

        <!-- Bottom CTA -->
        <div class="career-stories-bottom">
            <p>Your career journey could be the next success story.</p>
            <a href="#contact" class="career-stories-btn">
                Explore ICA Courses <i class="ri-arrow-right-line"></i>
            </a>
        </div>

    </div>
</section>




<section class="ica-partner-cta-wrapper" id="partner">
    <div class="ica-partner-container">

        <div class="ica-partner-content">

            <div class="ica-partner-eyebrow">
                <span class="eyebrow-icon">
                    <i class="ri-service-fill"></i>
                </span>
                <span>EMPLOYER PARTNERSHIP</span>
            </div>

            <h2>
                Looking to hire
                <span>job-ready talent?</span>
            </h2>

            <p class="ica-partner-description">Connect with the ICA placement team to access a pipeline of trained accounting, finance, taxation and ERP professionals, ready to contribute from day one.</p>

            <div class="ica-partner-buttons">
                <a href="https://www.icajobguarantee.com/contact-us"
                   class="ica-partner-btn ica-btn-primary">
                    Partner With ICA
                    <i class="ri-arrow-right-line"></i>
                </a>

                <a href="https://www.icajobguarantee.com/placements"
                   class="ica-partner-btn ica-btn-outline">
                    Connect With Our Placement Team
                    <i class="ri-arrow-right-line"></i>
                </a>
            </div>

            <div class="ica-partner-email">
                <span class="email-icon">
                    <i class="ri-mail-fill"></i>
                </span>
                <p>
                    Prefer email? Write to
                    <a href="mailto:info@icajobguarantee.com">
                        info@icajobguarantee.com
                    </a>
                </p>
            </div>

        </div>

        <!-- Right Visual -->
        <div class="ica-partner-visual">

            <div class="visual-circle visual-circle-one"></div>
            <div class="visual-circle visual-circle-two"></div>

            <div class="visual-dots"></div>

            <div class="visual-main-circle">
                <div class="visual-inner-circle">
                    <i class="ri-team-fill"></i>
                </div>
            </div>

            <!-- Floating Card 1 -->
            <div class="visual-card visual-card-top">
                <span class="visual-card-icon">
                    <i class="ri-user-2-fill"></i>
                </span>
                <div>
                    <strong>Skilled Talent</strong>
                    <small>Workplace-ready professionals</small>
                </div>
            </div>

            <!-- Floating Card 2 -->
            <div class="visual-card visual-card-bottom">
                <span class="visual-card-icon">
                    <i class="ri-briefcase-2-fill"></i>
                </span>
                <div>
                    <strong>Industry Focused</strong>
                    <small>Practical skills for real roles</small>
                </div>
            </div>

            <!-- Decorative Connection -->
            <div class="visual-connection">
                <span class="connection-dot"></span>
                <span class="connection-line"></span>
                <span class="connection-dot"></span>
            </div>

            <div class="visual-bottom-text">
                <p>Building connections.<br>Creating careers.</p>
            </div>

        </div>

    </div>
</section>








    @endsection
@section('script')
<!-- ============================================================== -->
<!-- CHARTS -->
@endsection