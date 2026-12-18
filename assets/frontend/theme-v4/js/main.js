
 // Tab switching
  document.querySelectorAll('.faq-nav button').forEach(button => {
    button.addEventListener('click', () => {
      document.querySelectorAll('.faq-nav button').forEach(btn => btn.classList.remove('active'));
      button.classList.add('active');

      const target = button.getAttribute('data-tab');
      document.querySelectorAll('.tab-content').forEach(tab => {
        tab.style.display = tab.id === target ? 'block' : 'none';
      });
    });
  });

  // Accordion functionality
  document.querySelectorAll('.accordion-title').forEach(title => {
    title.addEventListener('click', () => {
      const isActive = title.classList.contains('active');

      // Close all
      const allTitles = title.closest('.accordion-box').querySelectorAll('.accordion-title');
      const allContents = title.closest('.accordion-box').querySelectorAll('.accordion-content');
      allTitles.forEach(t => t.classList.remove('active'));
      allContents.forEach(c => c.style.display = 'none');

      // Toggle clicked one
      if (!isActive) {
        title.classList.add('active');
        title.nextElementSibling.style.display = 'block';
      }
    });
  });


$(document).ready(function(){
  $(".read-more").click(function(){
    var $this = $(this);
    var $moreText = $this.prev(".more-text");

    if ($moreText.is(":visible")) {
      $moreText.slideUp();
      $this.text("Read more");
    } else {
      $moreText.slideDown();
      $this.text("Read less");
    }
  });
});




 const radios = document.querySelectorAll('input[name="radioDefault"]');
    const duration = document.getElementById('course-duration');
    const emi = document.getElementById('course-emi');
    const feesBar = document.getElementById('fees-bar');

    radios.forEach(radio => {
      radio.addEventListener('change', () => {
        duration.textContent = radio.dataset.duration;
        emi.textContent = radio.dataset.emi;

        // Highlight the fees-bar when course changes
        feesBar.classList.add('active');
      });
    });


  var swiper = new Swiper(".mySwiper", {
    slidesPerView: 1, // default (mobile)
    spaceBetween: 20,
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    breakpoints: {
      768: {
        slidesPerView: 2, // ✅ 2 items for tablets & desktops
      }
    }
  });