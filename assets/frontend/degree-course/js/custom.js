$(document).ready(function() {
    // Initialize Magnific Popup Gallery
    $('.popup-gallery').magnificPopup({
        delegate: 'a', // Selector for child elements (the <a> tags)
        type: 'image',
        tLoading: 'Loading image #%curr%...',
        mainClass: 'mfp-img-mobile',
        gallery: {
            enabled: true, // Enable gallery functionality (previous/next buttons)
            navigateByImgClick: true,
            preload: [0,1] // Will preload 0 - before current, and 1 after the current image
        },
        image: {
            tError: '<a href="%url%">The image #%curr%</a> could not be loaded.',
            // Use the 'title' attribute of the <a> tag as the caption
            titleSrc: function(item) {
                return item.el.attr('title');
            }
        }
    });
});



// document.addEventListener("DOMContentLoaded", function () {

//     const openBtn = document.getElementById("openLeadPopup");
//     const popup = document.getElementById("leadPopup");
//     const closeBtn = document.getElementById("closeLeadPopup");

//     openBtn.addEventListener("click", function (e) {
//         e.preventDefault();
//         popup.classList.add("active");
//         document.body.style.overflow = "hidden";
//     });

//     closeBtn.addEventListener("click", function () {
//         popup.classList.remove("active");
//         document.body.style.overflow = "";
//     });

//     popup.addEventListener("click", function (e) {
//         if (e.target === popup) {
//             popup.classList.remove("active");
//             document.body.style.overflow = "";
//         }
//     });

// });


    function toggleTally(button) {
    const wrapper = button.closest('.tally-wrapper');
    const collapsed = wrapper.querySelector('.collapsed');
    const expanded = wrapper.querySelector('.expanded');

    const isCollapsedVisible = collapsed.style.display !== 'none';

    collapsed.style.display = isCollapsedVisible ? 'none' : 'flex';
    expanded.style.display = isCollapsedVisible ? 'flex' : 'none';
    }



$('.hero-carousel').owlCarousel({
  items: 1,
  loop: true,
  autoplay: true,
  autoplayTimeout: 9000,
  autoplayHoverPause: true,

  nav: true,
  navText: [
    "<span class='owl-prev-btn'>&#10094;</span>",
    "<span class='owl-next-btn'>&#10095;</span>" 
  ],
  dots: true,

  animateOut: 'fadeOut',
  animateIn: 'fadeIn',

  responsive: {
    0: { items: 1 },
    768: { items: 1 },
    1200: { items: 1 }
  }
});


const lightbox = GLightbox({
    selector: '.cert-popup',
    touchNavigation: true,
    loop: true,
    zoomable: true
});