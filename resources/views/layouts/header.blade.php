
<!-- Start of Header section
	============================================= -->
	<header class="custom-header-style">
		
		<div id="ica-bday-hanging-note" class="bday-hanging-wrapper" title="Click to view 28th Birthday Celebration Offer!">
			<div class="bday-hanging-threads">
				<div class="bday-thread thread-left"><span class="bday-pin"></span></div>
				<div class="bday-thread thread-right"><span class="bday-pin"></span></div>
			</div>
			<div class="bday-hanging-card" onclick="openBdayCelebrationModal(event)">
				<button type="button" class="bday-note-close" onclick="closeBdayHangingNote(event)" aria-label="Close Note" title="Close Note">
					&times;
				</button>
				<div class="bday-tag-badge">
					<span class="bday-tag-sparkle">✨</span> 28th ANNIVERSARY
				</div>
				<div class="bday-tag-main">
					<div class="bday-tag-num-wrap">
						<span class="bday-tag-crown">👑</span>
						<span class="bday-tag-28">28</span>
					</div>
					<div class="bday-tag-text">
						<strong>GLORIOUS YEARS</strong>
						<span>1999 &bull; 2027</span>
					</div>
				</div>
				<div class="bday-tag-cta">
					<span>🎉 Up to 28% Off</span>
					<i class="fas fa-chevron-right"></i>
				</div>
			</div>
		</div>

		<style>
		
		.bday-hanging-wrapper {
			position: fixed !important;
			top: 0 !important;
			right: 45px !important;
			z-index: 99998 !important;
			display: flex;
			flex-direction: column !important;
			align-items: center !important;
			transform-origin: top center !important;
			animation: bdayHangingSwing 5s ease-in-out infinite !important;
			pointer-events: auto !important;
			cursor: pointer !important;
			user-select: none !important;
		}

		.bday-hanging-wrapper.bday-hidden {
			display: none;
		}

		@keyframes bdayHangingSwing {
			0%, 100% { transform: rotate(0deg); }
			25% { transform: rotate(2.5deg); }
			50% { transform: rotate(-2deg); }
			75% { transform: rotate(1.2deg); }
		}
		

		.bday-hanging-wrapper:hover {
			animation-play-state: paused !important;
			transform: translateY(2px) scale(1.03) !important;
		}

		
		.bday-hanging-threads {
			display: flex !important;
			justify-content: space-between !important;
			width: 65% !important;
			height: 18px !important;
			position: relative !important;
		}

		.bday-thread {
			width: 2px !important;
			height: 100% !important;
			background: linear-gradient(to bottom, #ffe082, #ffd700, #ffb300) !important;
			box-shadow: 0 0 4px rgba(255, 215, 0, 0.6) !important;
			position: relative !important;
		}

		.bday-pin {
			position: absolute !important;
			top: -3px !important;
			left: 50% !important;
			transform: translateX(-50%) !important;
			width: 7px !important;
			height: 7px !important;
			background: radial-gradient(circle at 30% 30%, #fff9c4, #ffb300) !important;
			border-radius: 50% !important;
			box-shadow: 0 1px 3px rgba(0, 0, 0, 0.4) !important;
		}

		
		.bday-hanging-card {
			position: relative !important;
			background: linear-gradient(145deg, #0e2752 0%, #081733 60%, #040c1a 100%) !important;
			border: 1.5px solid #ffd700 !important;
			border-top: 2px solid #fff2a3 !important;
			border-radius: 0 0 16px 16px !important;
			padding: 8px 12px 10px !important;
			min-width: 165px !important;
			text-align: center !important;
			box-shadow: 
				0 10px 25px rgba(0, 0, 0, 0.5),
				0 0 16px rgba(255, 215, 0, 0.35),
				inset 0 1px 0 rgba(255, 255, 255, 0.3) !important;
			color: #ffffff !important;
			transition: all 0.25s ease !important;
		}

		
		.bday-note-close {
			position: absolute !important;
			top: -8px !important;
			right: -8px !important;
			width: 20px !important;
			height: 20px !important;
			background: #ff3366 !important;
			color: #ffffff !important;
			border: 1.5px solid #ffffff !important;
			border-radius: 50% !important;
			font-size: 14px !important;
			font-weight: 900 !important;
			line-height: 1 !important;
			cursor: pointer !important;
			display: flex !important;
			align-items: center !important;
			justify-content: center !important;
			box-shadow: 0 2px 6px rgba(0, 0, 0, 0.35) !important;
			transition: transform 0.2s ease, background 0.2s ease !important;
			padding: 0 !important;
			z-index: 10 !important;
		}

		.bday-note-close:hover {
			background: #d81b60 !important;
			transform: scale(1.15) !important;
		}

		
		.bday-tag-badge {
			font-size: 9px !important;
			font-weight: 800 !important;
			letter-spacing: 0.8px !important;
			color: #ffd700 !important;
			text-transform: uppercase !important;
			margin-bottom: 2px !important;
			display: flex !important;
			align-items: center !important;
			justify-content: center !important;
			gap: 4px !important;
		}

		.bday-tag-sparkle {
			font-size: 10px !important;
			animation: bdaySparkleGlow 2s infinite alternate !important;
		}

		@keyframes bdaySparkleGlow {
			0% { opacity: 0.4; transform: scale(0.8); }
			100% { opacity: 1; transform: scale(1.2); }
		}

		.bday-tag-main {
			display: flex !important;
			align-items: center !important;
			justify-content: center !important;
			gap: 8px !important;
			padding: 2px 0 4px !important;
		}

		.bday-tag-num-wrap {
			position: relative !important;
			line-height: 1 !important;
		}

		.bday-tag-crown {
			position: absolute !important;
			top: -9px !important;
			left: 50% !important;
			transform: translateX(-50%) !important;
			font-size: 11px !important;
		}

		.bday-tag-28 {
			font-size: 28px !important;
			font-weight: 900 !important;
			letter-spacing: -1px !important;
			background: linear-gradient(135deg, #ffffff 0%, #ffe082 40%, #ffd700 70%, #ff8f00 100%) !important;
			-webkit-background-clip: text !important;
			-webkit-text-fill-color: transparent !important;
			filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.5)) !important;
		}

		.bday-tag-text {
			text-align: left !important;
			line-height: 1.1 !important;
		}

		.bday-tag-text strong {
			display: block !important;
			font-size: 11px !important;
			font-weight: 800 !important;
			letter-spacing: 0.5px !important;
			color: #ffffff !important;
		}

		.bday-tag-text span {
			font-size: 9px !important;
			color: rgba(255, 255, 255, 0.75) !important;
			font-weight: 600 !important;
		}

		.bday-tag-cta {
			background: linear-gradient(135deg, #ff9800 0%, #ff5722 100%) !important;
			color: #ffffff !important;
			font-size: 10px !important;
			font-weight: 800 !important;
			padding: 3px 8px !important;
			border-radius: 10px !important;
			display: flex !important;
			align-items: center !important;
			justify-content: center !important;
			gap: 4px !important;
			margin-top: 3px !important;
			box-shadow: 0 2px 6px rgba(255, 87, 34, 0.4) !important;
		}

		.bday-tag-cta i {
			font-size: 8px !important;
			transition: transform 0.2s ease !important;
		}

		.bday-hanging-card:hover .bday-tag-cta i {
			transform: translateX(3px) !important;
		}

		@media (max-width: 767px) {
			.bday-hanging-wrapper {
				right: 12px !important;
				transform: scale(0.88) !important;
			}
		}
		</style>

		<script>
		function closeBdayHangingNote(e) {
			if (e) {
				if (typeof e.stopPropagation === 'function') e.stopPropagation();
				if (typeof e.preventDefault === 'function') e.preventDefault();
				e.cancelBubble = true;
			}
			
			var note = document.getElementById('ica-bday-hanging-note');
			if (note) {
				note.classList.add('bday-hidden');
				note.style.setProperty('display', 'none', 'important');
			}
			try {
				sessionStorage.setItem('ica_bday_hanging_note_closed', 'true');
			} catch(err) {}
			return false;
		}

		function openBdayCelebrationModal(e) {
			if (e) {
				e.preventDefault();
			}
			if (typeof window.showBirthdayPopup === 'function') {
				window.showBirthdayPopup(true);
			} else if (window.jQuery) {
				jQuery('#birthday-popup-form').modal('show');
			}
		}

		(function() {
			try {
				if (sessionStorage.getItem('ica_bday_hanging_note_closed') === 'true') {
					var note = document.getElementById('ica-bday-hanging-note');
					if (note) {
						note.classList.add('bday-hidden');
						note.style.setProperty('display', 'none', 'important');
					}
				}
			} catch(err) {}

			if (window.jQuery) {
				jQuery(document).on('click', '.bday-note-close', function(e) {
					closeBdayHangingNote(e);
				});
			}
		})();
		</script>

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
									<li>
										<a target="_blank" href="https://www.icajobguarantee.com/location">Find by Location</a>
									</li>								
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