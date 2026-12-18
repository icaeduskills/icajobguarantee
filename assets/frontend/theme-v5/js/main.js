
//   document.querySelectorAll('.faq-nav button').forEach(button => {
//     button.addEventListener('click', () => {
//       document.querySelectorAll('.faq-nav button').forEach(btn => btn.classList.remove('active'));
//       button.classList.add('active');

//       const target = button.getAttribute('data-tab');
//       document.querySelectorAll('.tab-content').forEach(tab => {
//         tab.style.display = tab.id === target ? 'block' : 'none';
//       });
//     });
//   });

  
// function showCourse(courseId) {
//     document.querySelectorAll('.custom-container').forEach(section => {
//       section.style.display = 'none';
//     });


//     const selected = document.getElementById('course-' + courseId);
//     if (selected) {
//       selected.style.display = 'block';
//       selected.scrollIntoView({ behavior: 'smooth', block: 'start' });
//     }
//   }

function showCourse(type){

    // Remove active from all
    var boxes = document.querySelectorAll('.course-box');
    boxes.forEach(function(box){
        box.classList.remove('active');
    });

    // Add active to selected
    if(type === 'plus'){
        document.getElementById('course-plus').classList.add('active');
    }
    else if(type === 'main'){
        document.getElementById('course-main').classList.add('active');
    }
    else if(type === 'express'){
        document.getElementById('course-express').classList.add('active');
    }

    // Scroll to display box
    setTimeout(function(){
        document.querySelector('.course-box.active').scrollIntoView({
            behavior: 'smooth'
        });
    }, 150);
}




$(document).ready(function () {

  $(".module-row").on("click", function (e) {
    e.preventDefault();

    let target = $(this).closest(".card").find(".collapse");

    // Close other open accordions
    $(".collapse").not(target).slideUp(300).removeClass("show");
    $(".module-arrow").not($(this).find(".module-arrow")).css("transform","rotate(0deg)");

    // Toggle current accordion
    target.slideToggle(300).toggleClass("show");

    let arrow = $(this).find(".module-arrow");

    if (target.hasClass("show")) {
      arrow.css("transform", "rotate(180deg)");
    } else {
      arrow.css("transform", "rotate(0deg)");
    }

  });

});