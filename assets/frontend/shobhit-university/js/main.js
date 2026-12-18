var swiper = new Swiper(".mySwiper", {
	slidesPerView: 2,
	spaceBetween: 30,
	loop: true,
	navigation: {
	nextEl: ".swiper-button-next",
	prevEl: ".swiper-button-prev",
	},
	autoplay: {
	delay: 3000,
	disableOnInteraction: false,
	},
	breakpoints: {
	0: {
		slidesPerView: 1,
	},
	768: {
		slidesPerView: 2,
	}
	}
});