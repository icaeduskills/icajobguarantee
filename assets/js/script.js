let pincode;

(function () {
	"use strict";
	var Genius = {
		init: function () {
			this.Basic.init();
		},
		Basic: {
			init: function () {
				this.loadPincode();
				this.menuBar();
				this.onePageNav();
				this.quickScroll2();
				this.courseSlide();
				this.fourGridSlide();
				this.threeGridSlide();
				this.datePicker();
				this.bannerParalax();
				this.serviceSlide();
				this.placementSlide();
				this.testimonialSlide();
				this.videoPopup();
				this.sharePopup();
				this.sponsorSlide();
				this.blogsSlide();
				this.bestproductSlide();
				this.faqTAB();
				this.contactMAP();
				this.rateReview();
				this.categorySlide();
				this.testi_2Slide();
				this.teacher2SLIDE();
				this.teacher3SLIDE();
				this.buttonSlide();
				this.testimonialSlide_3();
				this.categorySlide_3();
				this.advance3SLIDE();
				this.productRange();
				this.searchBAR();
				this.mobileMenu();
				this.mainSlide();
				this.countDown();
				this.switchOpen();
				this.quickScroll();
				this.ReadMoreLess();
			},
			loadPincode: function () {
				jQuery(window).on('load', function () {
				});
			},

			menuBar: function () {
				jQuery(window).on('scroll', function () {
					if (jQuery(window).scrollTop() > 50) {
						jQuery('.main-menu-container').addClass('menu-bg-overlay')
					} else {
						jQuery('.main-menu-container').removeClass('menu-bg-overlay')
					}
					if (jQuery(window).scrollTop() > 450) {
						jQuery('.page-inside-menu').show()
						jQuery('.event-details-header').addClass("stickey-header")
					} else {
						jQuery('.page-inside-menu').hide()
						jQuery('.event-details-header').removeClass("stickey-header")
					}
				})
			},

			onePageNav: function () {
				jQuery(window).on('scroll', function () {
					if (jQuery(window).scrollTop() > 20) {
						jQuery('.header_3').addClass('full-width-menu')
					} else {
						jQuery('.header_3').removeClass('full-width-menu')
					}
				})
			},

			quickScroll2: function () {
				$('.quick-menu').on("click", "a", function () {
					if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && location.hostname == this.hostname) {
						var target = $(this.hash);
						target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
						if (target.length) {
							$('html, body').animate({
								scrollTop: target.offset().top - 65
							}, 1000);
							return false;
						}
					}
				});
			},

			getGeoLocation: function () {
				if (navigator.geolocation) {
					navigator.geolocation.getCurrentPosition(showPosition);
				}
			},
			counterUp: function () {
				$('.counter-count').counterUp({
					delay: 50,
					time: 2000,
				});
			},
			mainSlide: function () {
				$('#slider-item').owlCarousel({
					loop: true,
					margin: 0,
					responsiveClass: true,
					nav: true,
					dots: true,
					autoplay: false,
					navText: ["<i class='fas fa-chevron-left'></i>", "<i class='fas fa-chevron-right'></i>"],
					smartSpeed: 1000,
					responsive: {
						0: {
							items: 1,
						},
						400: {
							items: 1,
						},
						600: {
							items: 1,
						},
						700: {
							items: 1,
						},
						800: {
							items: 1,
						},
						1000: {
							items: 1,
						}
					},
				})
			},
			oneGridSlide: function () {
				$('#one-grid-slide').owlCarousel({
					loop: true,
					margin: 0,
					responsiveClass: true,
					nav: true,
					dots: true,
					autoplay: false,
					navText: ["<i class='fas fa-chevron-left'></i>", "<i class='fas fa-chevron-right'></i>"],
					smartSpeed: 1000,
				})
			},

			fourGridSlide: function () {
				$('.four-grid-slide').owlCarousel({
					loop: true,
					margin: 30,
					responsiveClass: true,
					nav: true,
					dots: false,
					autoplay: false,
					navText: ["<i class='fas fa-chevron-left'></i>", "<i class='fas fa-chevron-right'></i>"],
					smartSpeed: 1000,
					responsive: {
						0: {
							items: 2,
							margin: 5,
						},
						400: {
							items: 2,
							margin: 5,
						},

						600: {
							items: 2,
							margin: 5,
						},
						700: {
							items: 3,
						},
						800: {
							items: 5,
							margin: 5,
						},
						1000: {
							items: 5,
							margin: 5,
						}
					},
				})
			},

			threeGridSlide: function () {
				$('.tree-grid-slide').owlCarousel({
					loop: true,
					margin: 30,
					responsiveClass: true,
					nav: true,
					dots: false,
					autoplay: false,
					navText: ["<i class='fas fa-chevron-left'></i>", "<i class='fas fa-chevron-right'></i>"],
					smartSpeed: 1000,
					responsive: {
						0: {
							items: 1,
						},
						400: {
							items: 1,
						},
						600: {
							items: 1,
						},

						700: {
							items: 3,
						},
						800: {
							items: 3,
						},

						1000: {
							items: 3,
						}
					},
				})
			},

			/* Start Of course slide
			================================================*/
			courseSlide: function () {

				$('#course-slide-item').owlCarousel({

					loop: true,

					margin: 10,

					dots: false,

					autoplay: true,

					nav: true,

					navText: ["<i class='fas fa-chevron-left'></i>", "<i class='fas fa-chevron-right'></i>"],

					responsiveClass: true,

					responsive: {

						0: {

							items: 1.2,

							margin: 2,

						},

						400: {

							items: 1.2,

							margin: 2,

						},

						600: {

							items: 1.2,

							margin: 2,

						},

						700: {

							items: 2.2,

						},

						800: {

							items: 3.2,

						},

						1000: {

							items: 3.2,

						}

					}

				})

			},

			datePicker: function () {
				$("#datepicker").datepicker();
			},

			bannerParalax: function () {
				jQuery('.jarallax').jarallax({
					speed: 0.5,
				});
			},

			serviceSlide: function () {
				$('#service-slide-item').owlCarousel({
					margin: 85,
					responsiveClass: true,
					nav: false,
					autoplay: false,
					smartSpeed: 1000,
					responsive: {
						0: {
							items: 1,
						},

						400: {
							items: 1,
						},

						600: {
							items: 1,
						},
						700: {
							items: 2,
						},
						1000: {
							items: 3,
						}
					},
				})
			},

			testimonialSlide: function () {
				$('#testimonial-slide-item').owlCarousel({
					margin: 85,
					responsiveClass: true,
					nav: true,
					autoplay: false,
					navText: ["<i class='fas fa-chevron-left'></i>", "<i class='fas fa-chevron-right'></i>"],
					autoplay: false,
					dots: false,
					smartSpeed: 1000,
					responsive: {
						0: {
							items: 1,
						},
						400: {
							items: 1,
						},
						600: {
							items: 1,
						},
						700: {
							items: 1,
						},
						1000: {
							items: 2,
						}
					},
				})
			},

			placementSlide: function () {
				$('#placement-slide-item').owlCarousel({
					margin: 10,
					responsiveClass: true,
					nav: true,
					autoplay: false,
					navText: ["<i class='fas fa-chevron-left'></i>", "<i class='fas fa-chevron-right'></i>"],
					autoplay: false,
					dots: false,
					smartSpeed: 1000,
					responsive: {
						0: {
							items: 2,
						},

						400: {
							items: 2,
						},
						600: {
							items: 3,
						},

						700: {
							items: 4,
						},

						1000: {
							items: 5,
						}
					},
				})
			},

			videoPopup: function () {
				jQuery('.popup-with-zoom-anim').magnificPopup({
					disableOn: 200,
					type: 'iframe',
					mainClass: 'mfp-fade',
					removalDelay: 160,
					preloader: false,
					fixedContentPos: false
				});
			},

			/* End of popup
			
			================================================*/



			/* Start of popup
			
			================================================*/
			sharePopup: function () {
				jQuery('.share-popup').magnificPopup({
					type: 'inline',
					midClick: true,
					mainClass: 'mfp-fade'
				});
			},

			sponsorSlide: function () {
				$('.sponsor-item').owlCarousel({
					margin: 2,
					responsiveClass: true,
					nav: true,
					loop: true,
					autoplay: true,
					navText: ["<i class='fas fa-chevron-left'></i>", "<i class='fas fa-chevron-right'></i>"],
					dots: true,
					smartSpeed: 1000,
					responsive: {
						0: {
							items: 2,
						},
						400: {
							items: 2,
						},
						600: {
							items: 3,
						},

						700: {
							items: 5,
						},
						1000: {
							items: 7,
						}
					},
				})
			},

			blogsSlide: function () {
				$('.blogs-item').owlCarousel({
					margin: 2,
					responsiveClass: true,
					nav: true,
					loop: true,
					autoplay: true,
					navText: ["<i class='fas fa-chevron-left'></i>", "<i class='fas fa-chevron-right'></i>"],
					dots: true,
					smartSpeed: 1000,
					responsive: {
						0: {
							items: 1,
						},
						400: {
							items: 1,
						},

						600: {
							items: 1,
						},

						700: {
							items: 1,
						},

						1000: {
							items: 1,
						}
					},
				})
			},

			/* Start Of best product
			
			================================================*/
			bestproductSlide: function () {
				$('#best-product-slide-item').owlCarousel({
					margin: 25,
					responsiveClass: true,
					nav: true,
					dots: false,

					autoplay: true,

					navText: ["<i class='fas fa-chevron-left'></i>", "<i class='fas fa-chevron-right'></i>"],

					smartSpeed: 1000,

					responsive: {

						0: {

							items: 1,

						},

						400: {

							items: 1,

						},

						600: {

							items: 2,

						},

						700: {

							items: 2,

						},

						800: {

							items: 2,

						},

						1000: {

							items: 4,



						}

					},

				})

			},

			/* End Of best product
			
			================================================*/



			/* Start Of best product
			
			================================================*/

			faqTAB: function () {
				$(".tab-content-1").hide();
				$(".tab-content-1:first").show();
				$(".course-tab-content-1").hide();
				$(".course-tab-content-1:first").show();
				$(".faq-category-tab-content").hide();
				$(".faq-category-tab-content:first").show();

				/* if in tab mode */
				$("ul.product-tab").on("click", "li", function () {
					$(".tab-content-1").hide();
					var activeTab = $(this).attr("rel");
					$("#" + activeTab).fadeIn();
					$("ul.product-tab li").removeClass("active");
					$(this).addClass("active");
					$(".tab_drawer_heading").removeClass("d_active");
					$(".tab_drawer_heading[rel^='" + activeTab + "']").addClass("d_active");
				});

				/* if in tab mode */
				$("ul.module-tab").on("click", "li", function () {
					$(".module-tab-content-1").hide();
					var activeTab = $(this).attr("rel");
					$("#" + activeTab).fadeIn();
					$("ul.module-tab li").removeClass("active");
					$(this).addClass("active");
					$(".tab_drawer_heading").removeClass("d_active");
					$(".tab_drawer_heading[rel^='" + activeTab + "']").addClass("d_active");
				});

				$("ul.course-tab").on("click", "li", function () {
					$(".course-tab-content-1").hide();
					var activeTab = $(this).attr("rel");
					$("#" + activeTab).fadeIn();
					$("ul.course-tab li").removeClass("active");
					$(this).addClass("active");
					$(".tab_drawer_heading").removeClass("d_active");
					$(".tab_drawer_heading[rel^='" + activeTab + "']").addClass("d_active");
				});

				$("ul.faq-category-tab").on("click", "li", function () {
					$(".faq-category-tab-content").hide();
					var activeTab = $(this).attr("rel");
					$("#" + activeTab).fadeIn();
					$("ul.faq-category-tab li").removeClass("active");
					$(this).addClass("active");
					$(".tab_drawer_heading").removeClass("d_active");
					$(".tab_drawer_heading[rel^='" + activeTab + "']").addClass("d_active");
				});

				$(".courseMenu").on("click", "li", function () {
					$(".tab-content-1").hide();
					var activeTab = $(this).attr("rel");
					console.log("here", activeTab);
					$("#" + activeTab).fadeIn();
					$("ul.courseMenu li").removeClass("active");
					$(this).addClass("active");
					$(".tab_drawer_heading").removeClass("d_active");
					$(".tab_drawer_heading[rel^='" + activeTab + "']").addClass("d_active");
				});
				/* if in drawer mode */

				$(".tab_drawer_heading").on("click", function () {
					$(".tab-content-1").hide();
					var d_activeTab = $(this).attr("rel");
					$("#" + d_activeTab).fadeIn();
					$(".tab_drawer_heading").removeClass("d_active");
					$(this).addClass("d_active");

					$("ul.product-tab li").removeClass("active");
					$("ul.product-tab li[rel^='" + d_activeTab + "']").addClass("active");

					$("ul.course-tab li").removeClass("active");
					$("ul.course-tab li[rel^='" + d_activeTab + "']").addClass("active");
				});
				$('ul.product-tab li').last().addClass("tab_last");
				$('ul.course-tab li').last().addClass("tab_last");
				$('ul.module-tab li').last().addClass("tab_last");
			},
			/* End Of best product
			================================================*/

			/* Start  Contact Map section
			================================================*/
			contactMAP: function () {
				function isMobile() {
					return ('ontouchstart' in document.documentElement);
				}

				function init_gmap() {
					if (typeof google == 'undefined') return;
					var options = {
						center: [40.712775, -74.005973],
						zoom: 14,
						styles: [

							{ elementType: 'geometry', stylers: [{ color: '#eeeeee' }] },

							{ elementType: 'labels.text.stroke', stylers: [{ color: '#eeeeee' }] },

							{ elementType: 'labels.text.fill', stylers: [{ color: '#eeeeee' }] },

							{

								featureType: 'administrative.locality',

								elementType: 'labels.text.fill',

								stylers: [{ color: '#cdc9c2' }]

							},

							{

								featureType: 'poi',

								elementType: 'labels.text.fill',

								stylers: [{ color: '#cdc9c2' }]

							},

							{

								featureType: 'poi.park',

								elementType: 'geometry',

								stylers: [{ color: '#cdc9c2' }]

							},

							{

								featureType: 'poi.park',

								elementType: 'labels.text.fill',

								stylers: [{ color: '#c6c9c3' }]

							},

							{

								featureType: 'road',

								elementType: 'geometry',

								stylers: [{ color: '#c6c9c3' }]

							},

							{

								featureType: 'road',

								elementType: 'geometry.stroke',

								stylers: [{ color: '#cdc9c2' }]

							},

							{

								featureType: 'road',

								elementType: 'labels.text.fill',

								stylers: [{ color: '#cdc9c2' }]

							},

							{

								featureType: 'road.highway',

								elementType: 'geometry',

								stylers: [{ color: '#cdc9c2' }]

							},

							{

								featureType: 'road.highway',

								elementType: 'geometry.stroke',

								stylers: [{ color: '#cdc9c2' }]

							},

							{

								featureType: 'road.highway',

								elementType: 'labels.text.fill',

								stylers: [{ color: '#cdc9c2' }]

							},

							{

								featureType: 'transit',

								elementType: 'geometry',

								stylers: [{ color: '#e4e4e3' }]

							},

							{

								featureType: 'transit.station',

								elementType: 'labels.text.fill',

								stylers: [{ color: '#e4e4e3' }]

							},

							{

								featureType: 'water',

								elementType: 'geometry',

								stylers: [{ color: '#c3c7cc' }]

							},

							{

								featureType: 'water',

								elementType: 'labels.text.fill',

								stylers: [{ color: '#c3c7cc' }]

							},

							{

								featureType: 'water',

								elementType: 'labels.text.stroke',

								stylers: [{ color: '#c3c7cc' }]

							}

						],

						mapTypeControl: true,

						mapTypeControlOptions: {

							style: google.maps.MapTypeControlStyle.DROPDOWN_MENU

						},

						navigationControl: true,

						scrollwheel: false,

						streetViewControl: true,

					}



					if (isMobile()) {

						options.draggable = false;

					}



					$('#googleMaps').gmap3({

						map: {

							options: options

						},

						marker: {

							latLng: [40.712775, -74.005973],

							options: { icon: 'assets/img/map.png' }



						}

					});

				}

				init_gmap();



			},

			rateReview: function () {
				$(':radio').change(function () {
					console.log('New star rating: ' + this.value);
					$("#rating").val(this.value);
				});
			},
			categorySlide: function () {
				$('.category-slide-item').owlCarousel({

					margin: 25,

					responsiveClass: true,

					nav: true,

					dots: false,

					autoplay: false,

					navText: ["<i class='fas fa-chevron-left'></i>", "<i class='fas fa-chevron-right'></i>"],

					smartSpeed: 1000,

					responsive: {

						0: {

							items: 1,

						},

						400: {

							items: 1,

						},

						600: {

							items: 2,

						},

						700: {

							items: 3,

						},

						1000: {

							items: 4,



						}

					},

				})

			},
			testi_2Slide: function () {

				$('.testimonial-secound-slide-area').owlCarousel({

					margin: 10,

					responsiveClass: true,

					nav: false,

					autoplay: false,

					smartSpeed: 1000,

					loop: true,

					responsive: {

						0: {

							items: 1,

						},

						400: {

							items: 1,

						},

						600: {

							items: 1,

						},

						700: {

							items: 1,

						},

						1000: {

							items: 1,



						}

					},

				})

			},

			teacher2SLIDE: function () {

				$('.teacher-secound-slide').owlCarousel({

					margin: 25,

					responsiveClass: true,

					nav: true,

					dots: false,

					autoplay: false,

					navText: ["<i class='fas fa-chevron-left'></i>", "<i class='fas fa-chevron-right'></i>"],

					smartSpeed: 1000,

					responsive: {

						0: {

							items: 1,

						},

						400: {

							items: 1,

						},

						600: {

							items: 2,

						},

						700: {

							items: 2,

						},

						1000: {

							items: 4,



						}

					},

				})

			},

			teacher3SLIDE: function () {
				$('.teacher-third-slide').owlCarousel({
					margin: 30,
					responsiveClass: true,
					nav: true,
					dots: false,
					autoplay: false,
					navText: ["<i class='fas fa-chevron-left'></i>",
						"<i class='fas fa-chevron-right'></i>"],
					smartSpeed: 1000,
					responsive: {
						0: {
							items: 1,
						},
						400: {
							items: 1,
						},
						600: {
							items: 2,
						},
						700: {
							items: 3,
						},
						1000: {
							items: 5,
						}
					},
				})
			},

			buttonSlide: function () {
				$('.button-tab').owlCarousel({
					margin: 0,
					responsiveClass: true,
					nav: true,
					dots: false,
					autoplay: false,
					navText: ["<i class='fas fa-chevron-left'></i>", "<i class='fas fa-chevron-right'></i>"],
					smartSpeed: 1000,
					responsive: {
						0: {
							items: 1,
						},

						400: {
							items: 2,
						},

						600: {
							items: 4,
						},
						700: {
							items: 5,
						},
						1000: {
							items: 6,
						}
					},
				})
			},

			testimonialSlide_3: function () {
				$('.testimonial-secound-slide-area_3').owlCarousel({
					margin: 85,
					responsiveClass: true,
					nav: true,
					autoplay: false,
					navText: ["<i class='fas fa-chevron-left'></i>", "<i class='fas fa-chevron-right'></i>"],
					autoplay: false,
					dots: false,
					smartSpeed: 1000,
					responsive: {
						0: {
							items: 1,
						},
						400: {
							items: 1,
						},
						600: {
							items: 1,
						},
						700: {
							items: 1,
						},

						1000: {
							items: 1,
						}
					},
				})
			},

			categorySlide_3: function () {
				$('.category-slide').owlCarousel({
					margin: 0,
					responsiveClass: true,
					nav: true,
					autoplay: false,
					navText: ["<i class='fas fa-chevron-left'></i>", "<i class='fas fa-chevron-right'></i>"],
					autoplay: false,
					dots: false,
					smartSpeed: 1000,
					responsive: {
						0: {
							items: 1,
						},
						400: {
							items: 2,
						},
						600: {
							items: 3,
						},
						700: {
							items: 4,
						},
						1000: {
							items: 5,
						}
					},
				})
			},

			advance3SLIDE: function () {
				$('.service-slide_3').owlCarousel({
					margin: 10,
					responsiveClass: true,
					nav: true,
					dots: false,
					autoplay: false,
					navText: ["<i class='fas fa-chevron-left'></i>",
						"<i class='fas fa-chevron-right'></i>"],
					smartSpeed: 1000,
					responsive: {
						0: {
							items: 1,
						},
						400: {
							items: 1,
						},
						600: {
							items: 2,
						},
						700: {
							items: 2,
						},
						1000: {
							items: 3,
						}
					},

				})

			},

			productRange: function () {
				$("#slider-range").slider({
					range: true,
					min: 0,
					max: 800,
					values: [175, 500],
					slide: function (event, ui) {
						$("#amount").val("$" + ui.values[0] + " - $" + ui.values[1]);
					}
				});

				$("#amount").val("$" + $("#slider-range").slider("values", 0) +
					" - $" + $("#slider-range").slider("values", 1));
			},

			searchBAR: function () {
				$('.toggle-overlay').on('click', function () {
					$('.search-body').toggleClass('search-open');
				});
			},

			mobileMenu: function () {
				jQuery('.mobile-menu nav').meanmenu();
				function slideMenu() {
					var activeState = jQuery('#menu-container .menu-list').hasClass('active');
					jQuery('#menu-container .menu-list').animate({
						left: activeState ? '0%' : '-100%'
					}, 400);
				}

				jQuery('.alt-menu-btn').on("click", function (event) {
					event.stopPropagation();
					jQuery('.hamburger-menu').toggleClass('open');
					jQuery('.menu-list').toggleClass('active');
					slideMenu();
					jQuery('body').toggleClass('overflow-hidden');
				});
			},
			switchOpen: function () {
				$('.color-switcher .open').on("click", function () {
					$('.color-switcher').toggleClass("open-switcher");
				});
			},
			countDown: function () {
				if ($('.coming-countdown').length > 0) {
					var deadlineDate = new Date('Decembar 21, 2018 23:59:59').getTime();
					var countdownDays = document.querySelector('.days .number');
					var countdownHours = document.querySelector('.hours .number');
					var countdownMinutes = document.querySelector('.minutes .number');
					var countdownSeconds = document.querySelector('.seconds .number');
					setInterval(function () {
						var currentDate = new Date().getTime();
						var distance = deadlineDate - currentDate;
						var days = Math.floor(distance / (1000 * 60 * 60 * 24));
						var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
						var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
						var seconds = Math.floor((distance % (1000 * 60)) / 1000);
						countdownDays.innerHTML = days;
						countdownHours.innerHTML = hours;
						countdownMinutes.innerHTML = minutes;
						countdownSeconds.innerHTML = seconds;
					}, 1000);
				};
			},

			quickScroll: function () {
				$(window).on("scroll", function () {
					if ($(this).scrollTop() > 200) {
						$('.scrollup').fadeIn();
					} else {
						$('.scrollup').fadeOut();
					}
				});

				$('.scrollup').on("click", function () {
					$("html, body").animate({
						scrollTop: 0
					}, 800);
					return false;
				});
			},

			ReadMoreLess: function () {
				$('#readMoreBtn').on('click', function () {
					$('#aboutExtra').toggleClass('d-none');
					if ($('#readMoreBtn').html() == 'Read more <i class="fas fa-chevron-down"></i>') {
						$('#readMoreBtn').html('Read less <i class="fas fa-chevron-up"></i>');
					} else {
						$('#readMoreBtn').html('Read more <i class="fas fa-chevron-down"></i>');
					}
				});

				// document.getElementById('readMoreBtn').addEventListener('click', function(e){
				// 	e.preventDefault();
				// 	const extra = document.getElementById('aboutExtra');
				// 	const isHidden = extra.classList.contains('d-none');
				// 	extra.classList.toggle('d-none');
				// 	this.innerHTML = isHidden
				// 		? 'Read less <i class="fas fa-chevron-up"></i>'
				// 		: 'Read more <i class="fas fa-chevron-down"></i>';
				// });
			}
		}
	}

	jQuery(document).ready(function () {
		Genius.init();
	});

	jQuery(".copy-link-btn").on(function () {
		var copyText = document.getElementById("shareTextInput");
		copyText.select();
		copyText.setSelectionRange(0, 99999); // For mobile devices
		navigator.clipboard.writeText(copyText.value);
		alert("Copied the text: " + copyText.value);
	});

	jQuery(".popup-close span").on("click", function () {
		let id = $(this).parent().parent().parent().parent().parent().attr("id");
		console.log(id);
		$("#" + id).modal('hide');
	});

	jQuery(".gotoCourseCategory").on("change", function () {
		console.log($(this).val());

		window.location.href = $(this).val();
	});

	jQuery(".gotoCourseTag").on("change", function () {
		window.location.href = $(this).val();
	});

	jQuery(".changeGivenNumber").on("click", function () {
		let formId = jQuery(this).closest("form").attr("id");
		jQuery("#" + formId + " .formFieldOtpResponse").val("");
		jQuery("#" + formId + " .form_process .lead_steps").removeClass("active");
		jQuery("#" + formId + " .form_process .lead_steps.step1").addClass("active");
	});

	jQuery.validator.addMethod("validPincode", function (value, element) {
		let response = true
		const pincode = ["711203", "700131", "700130", "700132"];
		return pincode.includes(value);
	}, 'This pincode is not in India');


	$('#banner_lead_capture_form input').on('keyup', function () {
		if ($("#banner_lead_capture_form").valid()) {
			$('.submit_classroom_lead_generation_form').prop('disabled', false);
		} else {
			$('.submit_classroom_lead_generation_form').prop('disabled', 'disabled');
		}
	});

	$('#banner_lead_capture_form select').on('change', function () {
		if ($("#banner_lead_capture_form").valid()) {
			$('.submit_classroom_lead_generation_form').prop('disabled', false);
		} else {
			$('.submit_classroom_lead_generation_form').prop('disabled', 'disabled');
		}
	});

	$('#classroom_popup_lead_capture_form input').on('keyup', function () {
		if ($("#classroom_popup_lead_capture_form").valid()) {
			$('#classroom_popup_lead_capture_form .submit_classroom_lead_generation_form').prop('disabled', false);
		} else {
			$('#classroom_popup_lead_capture_form .submit_classroom_lead_generation_form').prop('disabled', 'disabled');
		}
	});

	$('#index_lead_capture_form input').on('keyup', function () {
		if ($("#index_lead_capture_form").valid()) {
			$('#index_lead_capture_form .submit_classroom_lead_generation_form').prop('disabled', false);
		} else {
			$('#index_lead_capture_form .submit_classroom_lead_generation_form').prop('disabled', 'disabled');
		}
	});

	$("#classroom_popup_lead_capture_form").validate({
		messages: {
			name: {
				required: "Please enter full name",
			},
			email: {
				required: "Please enter valid email address",
				email_rule: "Please enter valid email address",
			},
			mobile: {
				required: "Please enter valid mobile number",
				min: "Please enter valid mobile number",
				max: "Please enter valid mobile number",
			},
			pincode: {
				required: "Please enter valid pincode",
				min: "Please enter valid pincode",
				max: "Please enter valid pincode",
			},
		},
		submitHandler: function (form) {
			classroomOnFormSubmitProcess(form);
			return false;
		}
	});

	//Homepage Form Page Validation
	$("#banner_lead_capture_form").validate({
		messages: {
			name: {
				required: "Please enter full name",
			},
			email: {
				required: "Please enter valid email address",
			},
			mobile: {
				required: "Please enter valid mobile number",
				min: "Please enter valid mobile number",
				max: "Please enter valid mobile number",
			},
			pincode: {
				required: "Please enter valid pincode",
				min: "This pincode is not in India",
				max: "This pincode is not in India",
			},
		},
		submitHandler: function (form) {
			classroomOnFormSubmitProcess(form);
			return false; // required to block normal submit since you used ajax
		}
	});



	//Homepage Form Page Validation

	$("#index_lead_capture_form").validate({
		messages: {
			name: {
				required: "Please enter full name",
			},
			email: {
				required: "Please enter valid email address",
			},

			mobile: {
				required: "Please enter valid mobile number",
				min: "Please enter valid mobile number",
				max: "Please enter valid mobile number",
			},

			pincode: {
				required: "Please enter valid pincode",
				min: "Please enter valid pincode",
				max: "Please enter valid pincode",
			},
		},

		submitHandler: function (form) {
			classroomOnFormSubmitProcess(form);
			return false; // required to block normal submit since you used ajax
		}
	});



	//Franchise Form Validation
	$("#franchise_lead_capture_form").validate({
		messages: {
			name: "Please enter full name",
			email: "Please enter valid email address",
			mobile: "Please enter valid mobile number",
			occupation: {
				required: "Please select Occupation ",
			}
		},

		submitHandler: function (form) {
			let formId = $(form).attr('id');
			jQuery("#" + formId + " .checkout_loader").show();
			if (`${isEnableOtp}` == 0 && `${isAjaxSubmit}` == 0) {
				jQuery("#" + formId + " .submit_classroom_lead_generation_form").prop('disabled', 'disabled');
				form.submit();
			}
			if (`${isEnableOtp}` == 1 && `${isAjaxSubmit}` == 0) {
				if (jQuery("#" + formId + " .formFieldOtpResponse").val() == "") {
					jQuery("#" + formId + " .submit_classroom_lead_generation_form").prop('disabled', 'disabled');
					insertFranchiseLeadRecord(form, formId);
					sendMobileOtp(formId);
					countDown()
					return false;
				}

				if (jQuery("#" + formId + " .verify_otp").val() != '' && jQuery("#" + formId + " .formFieldOtpResponse").val() == jQuery("#" + formId + " .verify_otp").val()) {
					form.submit();
				} else {
					jQuery("#" + formId + " .response_status").html("OTP is Invalid");
					jQuery("#" + formId + " .checkout_loader").hide();
					return false;
				}
			}
			return false;
		}
	});

	$("#apply_job_application_form").validate({
		messages: {
			name: {
				required: "Enter your full name",
			},
			email: {
				required: "Enter your valid email address",
			},
			mobile: {
				required: "Please enter valid mobile number",
				min: "Please enter valid mobile number",
				max: "Please enter valid mobile number",
			},
			address: {
				required: "Enter your present location",
			},

			experience: {
				required: "Enter your total work experience ",
			},

			resume: {
				required: "Upload your resume ",
			},

		},

		submitHandler: function (form) {
			let formId = $(form).attr('id');
			jQuery("#" + formId + " .checkout_loader").show();
			captureJobApplication(form, formId)
			return false;
		}
	});

	jQuery(".state").on("change", function () {
		let state_id = $(this).find(':selected').attr("data-id");
		$.ajaxSetup({
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			}
		});

		$.ajax({
			url: `${globalUrl}get-city-by-state-id`,
			type: "post",
			data: {
				state_id: state_id,
			},
			success: function (result) {
				let htmlContent = '<option value="">Select City</option>';
				$.each(result, function (key, data) {
					htmlContent += '<option value="' + data.name + '"> ' + data.name + ' </option>';
				});
				$(".city_id").html(htmlContent);
			}
		});
	});

	jQuery(".course-header-menu").on("mouseenter", function () {
		jQuery(".submenu-courses").show();
	});

	jQuery(".desktop-menu li").on('mouseenter', function () {
		jQuery(".category-courses-submenu").removeClass("active");
		jQuery("#" + jQuery(this).attr("data-id")).addClass("active")
	});

	jQuery(".course-header-menu").on('mouseleave', function () {
		jQuery(".submenu-courses").hide();
	});

	jQuery(".resendOtp").on('click', function () {
		jQuery(this).addClass('display-none');
		jQuery('.countdown_label').removeClass('display-none');
		let form = jQuery(this).closest("form");
		let formId = $(form).attr('id');
		jQuery("#" + formId + " .submit_classroom_lead_generation_form").prop('disabled', 'disabled');
		jQuery("#" + formId + " .checkout_loader").show();
		countDown();
		sendMobileOtp(formId);
	});


	function classroomOnFormSubmitProcess(form) {
		let formId = $(form).attr('id');
		jQuery("#" + formId + " .checkout_loader").show();
		window.dataLayer = window.dataLayer || [];
		let mobileNo = jQuery("#" + formId + " input[name='mobile']").val();
		let email = jQuery("#" + formId + " input[name='email']").val();
		window.dataLayer.push({
			event: "lead_form_submit",
			email: email,
			phone_number: mobileNo
		});
		console.log(window.dataLayer);

		if (`${isEnableOtp}` == 0 && `${isAjaxSubmit}` == 0) {
			jQuery("#" + formId + " .submit_classroom_lead_generation_form").prop('disabled', 'disabled');
			form.submit();
		}

		if (`${isEnableOtp}` == 1 && `${isAjaxSubmit}` == 0) {
			if (jQuery("#" + formId + " .formFieldOtpResponse").val() == "") {
				jQuery("#" + formId + " .submit_classroom_lead_generation_form").prop('disabled', 'disabled');
				insertLeadRecord(form, formId);
				sendMobileOtp(formId);
				countDown()
				return false;
			}

			if (jQuery("#" + formId + " .verify_otp").val() != '' && jQuery("#" + formId + " .formFieldOtpResponse").val() == jQuery("#" + formId + " .verify_otp").val()) {
				form.submit();
			} else {
				jQuery("#" + formId + " .response_status").html("OTP is Invalid");
				jQuery("#" + formId + " .checkout_loader").hide();
				return false;
			}
		}

		if (`${isEnableOtp}` == 1 && `${isAjaxSubmit}` == 1) {
			if (jQuery("#" + formId + " .formFieldOtpResponse").val() == "") {
				sendMobileOtp(formId);
				countDown()
				return false;
			}

			if (jQuery("#" + formId + " .verify_otp").val() != '' && jQuery("#" + formId + " .formFieldOtpResponse").val() == jQuery("#" + formId + " .verify_otp").val()) {
				jQuery("#" + formId + " .submit_classroom_lead_generation_form").prop('disabled', 'disabled');
				captureLead(form, formId);
			} else {
				jQuery("#" + formId + " .response_status").html("OTP is Invalid");
				return false;
			}
		}

		if (`${isEnableOtp}` == 0 && `${isAjaxSubmit}` == 1) {
			jQuery("#" + formId + " .submit_classroom_lead_generation_form").prop('disabled', 'disabled');
			captureLead(form, formId)
		}
	}



	function sendMobileOtp(formId) {
		var mobileNo = jQuery("#" + formId + " input[name='mobile']").val();
		$.ajaxSetup({
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			}
		});

		$.ajax({
			url: `${globalUrl}submit-mobile-otp`,
			type: "post",
			data: {
				mobile: mobileNo,
			},

			success: function (result) {
				if (result) {
					jQuery("#" + formId + " .submit_classroom_lead_generation_form").prop('disabled', false);
					jQuery("#" + formId + " .formFieldOtpResponse").val(result.otp_value);
					jQuery("#" + formId + " .lastDigit").text(result.lastdigit);
					jQuery("#" + formId + " .lead_steps").removeClass("active");
					jQuery("#" + formId + " .lead_steps.step2").addClass("active");
					jQuery(".checkout_loader").hide();
					return true;
				} else {
					jQuery("#" + formId + " .response_status").html("OTP Sent Failed! Please Try Again Later");
					jQuery(".checkout_loader").hide();
					return true;
				}
			}
		});
	}

	function insertLeadRecord(form, formId) {
		$.ajaxSetup({
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			}
		});

		$.ajax({
			url: `${globalUrl}insert-lead-records`,
			type: "post",
			data: jQuery(form).serialize(),
			success: function (result) {
				jQuery("#" + formId + " .lead_id").val(result.id);
				return true;
			}
		});
	}



	function insertFranchiseLeadRecord(form, formId) {
		$.ajaxSetup({
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			}
		});

		$.ajax({
			url: `${globalUrl}insert-franchise-lead-records`,
			type: "post",
			data: jQuery(form).serialize(),
			success: function (result) {
				jQuery("#" + formId + " .lead_id").val(result.id);
				return true;
			}
		});
	}

	function captureLead(form, formId) {
		$.ajaxSetup({
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			}
		});
		$.ajax({
			url: `${globalUrl}capture-lead`,
			type: "post",
			data: jQuery(form).serialize(),
			success: function (result) {
				return true;
			}
		});
	}


	function franchiseCaptureLead(form, formId) {
		$.ajaxSetup({
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			}
		});
		$.ajax({
			url: `${globalUrl}franchise-capture-lead`,
			type: "post",
			data: jQuery(form).serialize(),
			success: function (result) {
				jQuery("#" + formId + " .form_success").addClass("googleTrackerActive");
				jQuery("#" + formId + " .form_process").hide();
				jQuery("#" + formId + " .form_success").show();
				jQuery("#" + formId)[0].reset()
				downloadBrochure(result);
				return true;
			}
		});
	}

	function downloadBrochure(fileName) {
		var file_path = fileName;
		var a = document.createElement('A');
		a.href = file_path;
		a.download = file_path.substr(file_path.lastIndexOf('/') + 1);
		document.body.appendChild(a);
		a.click();
		document.body.removeChild(a);
	}



	function countDown() {
		var timer2 = "0:59";
		var interval = setInterval(function () {
			var timer = timer2.split(':');
			var minutes = parseInt(timer[0], 10);
			var seconds = parseInt(timer[1], 10);
			--seconds;
			minutes = (seconds < 0) ? --minutes : minutes;
			if (minutes < 0) {
				clearInterval(interval)
				jQuery('.countdown_label').addClass("display-none");
				jQuery('.resendOtp').removeClass("display-none");
			};
			seconds = (seconds < 0) ? 59 : seconds;
			seconds = (seconds < 10) ? '0' + seconds : seconds;
			jQuery('.countdown').html(minutes + ':' + seconds);
			timer2 = minutes + ':' + seconds;
		}, 1000);
	}



	function captureJobApplication(form, formId) {
		$.ajaxSetup({
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			}
		});

		$.ajax({
			url: `${globalUrl}capture-job-application`,
			type: "post",
			data: jQuery(form).serialize(),
			success: function (result) {
				jQuery("#" + formId + " .form_process").hide();
				jQuery("#" + formId + " .form_success").show();
				jQuery("#" + formId)[0].reset();
				return true;
			}
		});
	}
})();



function lead_capture_form_btn(brochure_id, center_id) {
	jQuery('#lead-generation-form').modal('show');
}

function getCenter(course_id, center_id) {
	jQuery(".formFieldPincode").remove();
	$.ajaxSetup({
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		}
	});
	$.ajax({
		url: `${globalUrl}get-centers`,
		type: "post",
		data: {
			"course_id": course_id,
			"center_id": center_id
		},
		success: function (result) {
			$("#lead_capture_form .center").val(result);
			$("#lead_capture_form .course_id").val(course_id);
		}
	});
}



function showPosition(position) {
	jQuery.cookie("lat", position.coords.latitude);
	jQuery.cookie("lng", position.coords.longitude);
	if (!jQuery.cookie("reloadFlag")) {
		location.reload();
		jQuery.cookie("reloadFlag", true);
	}

}

function findNearest() {
	if (navigator.geolocation) {
		navigator.geolocation.getCurrentPosition(showPosition);
	}
}

jQuery(document).ready(function ($) {
	$('.section-social-bar .social-slider').owlCarousel({
		loop: true,
		margin: 20,
		nav: true,              // Enable arrows
		dots: false,            // Optional: hide dots
		autoplay: true,
		autoplayTimeout: 3000,
		autoplayHoverPause: true,
		navText: [
			'<span class="owl-prev-btn">&#10094;</span>',
			'<span class="owl-next-btn">&#10095;</span>'
		],
		responsive: {
			0: { items: 1 },
			576: { items: 2 },
			992: { items: 4 }
		}
	});

});

$(document).ready(function () {
	$('.why-partner-slider').owlCarousel({
		items: 1,
		loop: true,
		margin: 30,
		nav: true,
		dots: false,

		animateOut: 'fadeOut',
		animateIn: 'fadeIn',

		smartSpeed: 600, // controls fade speed

		responsive: {
			0: { items: 1 },
			768: { items: 1 },
			992: { items: 1 }
		}
	});
});

$(document).ready(function () {
	$('.section-awards-recognitions-wrapper .awards-popup-gallery').magnificPopup({
		delegate: 'a',
		type: 'image',
		gallery: {
			enabled: true
		},
		zoom: {
			enabled: true,
			duration: 300
		}
	});
});

$(document).ready(function () {
	$('.new-home-comments-wrapper .testimonial-slider').owlCarousel({
		loop: true,
		center: true,
		margin: 20,
		nav: true,
		dots: true,

		dotsClass: 'custom-testimonial-dots',
		dotClass: 'custom-testimonial-dot',
		navClass: [
			'custom-testimonial-prev',
			'custom-testimonial-next'
		],
		navText: [
			'<span class="custom-arrow custom-arrow-left"></span>',
			'<span class="custom-arrow custom-arrow-right"></span>'
		],
		autoplay: true,
		autoplayTimeout: 3000,
		smartSpeed: 600,

		responsive: {
			0: { items: 1 },
			600: { items: 2 },
			1000: { items: 3 }
		}
	});

	$('.course-blogs-section .blog-slider').owlCarousel({
		loop: true,
		center: true,
		margin: 20,
		nav: true,
		dots: true,

		dotsClass: 'custom-testimonial-dots',
		dotClass: 'custom-testimonial-dot',
		navClass: [
			'custom-testimonial-prev',
			'custom-testimonial-next'
		],
		navText: [
			'<span class="custom-arrow custom-arrow-left"></span>',
			'<span class="custom-arrow custom-arrow-right"></span>'
		],
		autoplay: true,
		autoplayTimeout: 3000,
		smartSpeed: 600,

		responsive: {
			0: { items: 1 },
			600: { items: 2 },
			1000: { items: 3 }
		}
	});
});


$(function () {
	$('.success-slider').owlCarousel({
		loop: true,
		center: true,
		margin: 20,
		nav: false,
		dots: true,
		responsive: {
			0: { items: 1 },
			600: { items: 2 },
			1000: { items: 3 }
		}
	});
	function closeVideo() {
		$('.video-lightbox').removeClass('active');
		$('.video-lightbox iframe').attr('src', '');
	}
	$('.video-card').on('click', function () {
		let video = $(this).data('video') + "?autoplay=1";
		$('.video-lightbox iframe').attr('src', video);
		$('.video-lightbox').addClass('active');
	});
	$(document).on('click', '.close-btn', function (e) {
		e.stopPropagation();
		closeVideo();
	});

	$(document).on('click', '.video-lightbox', function (e) {
		if (!$(e.target).closest('.video-box').length) {
			closeVideo();
		}
	});
	$(document).on('keyup', function (e) {
		if (e.key === "Escape") {
			closeVideo();
		}
	});
});


$(document).ready(function () {
	$('.new-gallery-popup').each(function () {

		$(this).magnificPopup({
			delegate: 'a',
			type: 'image',
			gallery: {
				enabled: true
			},
			removalDelay: 300,
			mainClass: 'mfp-fade'
		});
	});
});


$(document).ready(function () {
	$('.section-city-wrapper').magnificPopup({
		delegate: 'a.popup-gallery',
		type: 'image',
		gallery: {
			enabled: true
		},
		removalDelay: 300,
		mainClass: 'mfp-fade',
		image: {
			verticalFit: true
		}
	});
});


$(document).ready(function () {

	$('.video-popup').magnificPopup({
		type: 'iframe',
		removalDelay: 300,
		mainClass: 'mfp-fade',
		preloader: false,
		fixedContentPos: true
	});

});
