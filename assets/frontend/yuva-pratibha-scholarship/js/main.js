var swiper = new Swiper(".placementsSwiper", {
    slidesPerView: 1,
    spaceBetween: 20,
    loop: true,
    autoplay: {
      delay: 3000,
      disableOnInteraction: false,
    },
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },

    breakpoints: {
      576: { slidesPerView: 2 },
      992: { slidesPerView: 3 },
      1200: { slidesPerView: 4 }
    }
});



let items = gsap.utils.toArray(".items"),
    pageWrapper = document.querySelector(".page-wrapper");

items.forEach((container, i) => {
  let localItems = container.querySelectorAll(".item"),
      distance = () => {
        let lastItemBounds = localItems[localItems.length-1].getBoundingClientRect(),
            containerBounds = container.getBoundingClientRect();
        return Math.max(0, lastItemBounds.right - containerBounds.right);
      };
  gsap.to(container, {
    x: () => -distance(), 
    ease: "none",
    scrollTrigger: {
      trigger: container,
      start: "top top",
      pinnedContainer: pageWrapper,
      end: () => "+=" + distance(),
      pin: pageWrapper,
      scrub: true,
      invalidateOnRefresh: true 
    }
  })
});




$(document).ready(function() {
    $('.open-form-btn').magnificPopup({
        type: 'inline',
        midClick: true,
        closeBtnInside: true,
        removalDelay: 250,
        mainClass: 'mfp-zoom-in'
    });
});


    