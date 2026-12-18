<!DOCTYPE HTML>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="UTF-8">
    <title>{{ $contentMain->title }}</title>
    <meta name="DC.title" content="{{ $contentMain->title }}" />
    <meta name="geo.region" content="{{ $state->region }}" />
    <meta name="geo.placename" content="{{ $contentMain->district }}" />
    <meta name="geo.position" content="{{ $contentMain->lat }}" />
    <meta name="ICBM" content="{{ $contentMain->lat.','.$contentMain->lng }}" />
    <meta name="description" content="{{ $contentMain->meta_description }}" />
    <meta name="facebook-domain-verification" content="he9zy5upymc72288m3qpcwda5dygul" />
    <link rel="canonical" href="{{ $contentMain->canonical }}"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="title" content="{{ $contentMain->title }}">
    <meta name="robots" content="{{ $contentMain->robots }}" />
    <meta name="google-site-verification" content="_Is7-guFC312LQs0E9yYfc90B7NW6Dx--HQZrLtBeLs" />
    <meta property="og:locale" content="en_IN" />
    <meta property="og:site_name" content="ICA Edu Skills" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="{{ $contentMain->title}}" />
    <meta property="og:description" content="{{ $contentMain->meta_description }}" />
    <meta property="og:url" content="{{url()->current()}}" />
    <meta property="og:image" content="https://www.facebook.com/ICAJobguarantee" />
    <meta property="og:image:secure_url" content="https://www.facebook.com/ICAJobguarantee" />
    <meta property="og:video" content="https://www.youtube.com/channel/UC6WWqdZzUMAsZqTQHRyEj_A" />
    <meta property="og:video:secure_url" content="https://www.youtube.com/channel/UC6WWqdZzUMAsZqTQHRyEj_A" />
    <!-- Css -->
    <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}">
    <link href="{{ url('assets/css/owl.carousel.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/fontawesome-all.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/flaticon.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/meanmenu.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/video.min.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/lightbox.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/progess.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/animate.min.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/responsive.css') }}" rel="stylesheet">
    @if(check_device('desktop'))
    <link href="{{ url('assets/css/style.css') }}" rel="stylesheet">
    @else
    <link href="{{ url('assets/css/mobile.css') }}" rel="stylesheet">
    @endif
    <link href="{{ url('assets/css/colors/color-7.css') }}" rel="alternate stylesheet" type="text/css" title="color-7">
    @yield('style')
</head>

<body>
   
<!-- Start of Header section
	============================================= -->
	<header class="custom-header-style">
		<div id="main-menu"  class="main-menu-container header-style-2">
			<div class="header-top">
				<div class="container-fluid">
					<div class="row">
						<div class="col-md-7">
							
						</div>
						<div class="col-md-5 top-right-bar">
							<div class="header-top-bar ul-li">
								<ul>
									<li><a href="mailto:{{get_theme_setting('email')}}" ><i class="fas fa-envelope"></i>{{get_theme_setting('email')}}</a></li>
									<li><a href="{{ url('/contact-us') }}" ><i class="fas fa-phone-square"></i> Call Us</a></li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="main-menu">
				<div class="container">
					<div class="navbar-default">
						<div class="navbar-header float-left">
							<a class="navbar-brand text-uppercase" href="{{ url('/') }}"><img src="{{ url('assets/images/logo.png') }}" alt="ICA Edu Skills"></a>
							<div class="menu-item-has-children ul-li-block enroll-btn header-btn gradient-bg text-center text-uppercase ul-li-block bold-font position-relative course-header-menu" style="margin: 0;">
								<a href="{{ url('/courses') }}"> Courses <i class="fas fa-caret-down" style="color: #fff;"></i></a>
								<ul class="sub-menu desktop-menu">
									@foreach($courseTypes as $key => $value)
									<li data-id="category-{{ $value->slug }}" >
										<a target="_blank" href="{{url('/category')}}/{{$value->slug}}">{{$value->name}}</a>
									</li>
									@endforeach									
								</ul>
								<div class="submenu-courses">
									@foreach($courseTypes as $key => $value)
										<div  id="category-{{ $value->slug }}" class="category-courses-submenu {{ ($key == '0')?'active':'' }}">
											@foreach($value->courses as $course)
											<div class="menu-course" >
												<div class="course-list-img">
													<img src="{{ (isset($course->featured_image))?getSizedImage('thumb',$course->featured_image):URL::to('/assets/img/course/cl-1.jpg') }}" alt="{{ $course->name }}">
												</div>
												<div class="course-content">
													<h6 class="">
														<a href="{{ url('courses')}}/{{ $course->slug }}" target="_blank"> {{ $course->name }} </a> 
													</h6>
													<div class="course-meta mt10 ">
														<span class="course-duration"><a href="#"><i class="fas fa-clock"></i>  {{ $course->duration}} </a></span>
														<span class="course-modules"><a href="#"><i class="fas fa-book"></i> {{ $course->no_of_module}} Modules </a></span>
													</div>
												</div>
											</div>
											@endforeach
										</div>
									@endforeach		
								</div>
							</div>
						</div><!-- /.navbar-header -->						
						
						<!-- Collect the nav links, forms, and other content for toggling -->
						<nav class="navbar-menu float-right">
							<div class="nav-menu ul-li">
								<ul>
									@foreach ($primaryMenu as $key => $menuItem)
										<li class="">
											<a href="{{ url($key) }}" target="_blank">{{ $menuItem }}</a>
										</li>
									@endforeach
								</ul>
							</div>
						</nav>

						<div class="mobile-menu">
							<div class="logo"><a href="{{ url('/') }}"><img src="{{ url('assets/img/logo/logo.png') }}" alt="Logo"></a></div>
							<nav>
								<ul>
									@foreach ($primaryMenu as $key => $menuItem)
										<li class="">
											<a href="{{ url($key) }}">{{ $menuItem }}</a>
										</li>
									@endforeach
								</ul>
							</nav>

						</div>
					</div>
				</div>
			</div>
		</div>
	</header>	
<!-- Start of Header section
	============================================= -->
    <div class="container" >
		<div class="row justify-content-center mt60" >
			<div class="col-md-6 text-center" >
				<div class="form-success-content">
					<span class="success-icon"> <i class="fas fa-check"></i> </span>
					<h4> Coming Soon </h4>
				</div>
			</div>
		</div>
	</div>

    <footer>
        <section id="footer-area" class="footer-area-section">
            <div class="container">
                <div class="footer-content pb10">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="footer-widget">
                                <div class="footer-logo mb35">
                                    <img src="{{url('assets/images/logo.png')}}" alt="">
                                </div>
                                <div class="footer-about-text">
                                    {!! get_theme_setting('footer_description') !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="footer-widget">
                                <div class="footer-menu ul-li-block">
                                    <h2 class="widget-title">Important Links</h2>
                                    <ul>
                                        @foreach($studentMenu as $key => $menuItem)
                                        <li><a target="_blank" href="{{ $key }}"><i class="fas fa-caret-right"></i>{{ $menuItem }}</a></li>
                                        @endforeach
                                    </ul>

                                </div>

                            </div>

                            <div class="footer-menu ul-li-block">
                                <h2 class="widget-title">Company Info</h2>
                                <ul>
                                    @foreach($footerMenu as $key => $menuItem)
                                    <li><a target="_blank" href="{{ url($key) }}"><i class="fas fa-caret-right"></i>{{ $menuItem }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="footer-social ul-li">
                                <h2 class="widget-title">Social Network</h2>
                                <ul>
                                    <li><a href="{{ get_theme_setting('facebook') }}"><i class="fab fa-facebook-f"></i></a></li>
                                    <li><a href="{{ get_theme_setting('instagram') }}"><i class="fab fa-instagram"></i></a></li>
                                    <li><a href="{{ get_theme_setting('twitter') }}"><i class="fab fa-twitter"></i></a></li>
                                    <li><a href="{{ get_theme_setting('linkedin') }}"><i class="fab fa-linkedin"></i></a></li>
                                    <li><a href="{{ get_theme_setting('youtube') }}"><i class="fab fa-youtube"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div> 

                <!-- /footer-widget-content -->
                <div class="copy-right-menu">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="copy-right-text">
                                <p>{{ get_theme_setting('footer_about') }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="copy-right-menu-item float-right ul-li">
                                <ul>
                                    <li><a href="{{ url('privacy-policy') }}">Privacy & Policy</a></li>
                                    <li><a href="{{ url('terms-conditions') }}">Term Of Service</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </footer>
 
    <script src="{{ url('assets/js/jquery-2.1.4.min.js') }}"></script>
    <script src="{{ url('assets/js/bootstrap.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"></script>
    <script type="text/javascript" src="https://www.googleadservices.com/pagead/conversion_async.js" charset="utf-8"></script>
    <script type="text/javascript" src="https://app.cognocart.com/files/deploy/embed_chatbot_47.js"></script>
    <script src='https://widgets.sociablekit.com/google-reviews/widget.js' async defer></script>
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
    <script src="{{ url('assets/js/script.js') }}"></script>
    
</body>
</html>