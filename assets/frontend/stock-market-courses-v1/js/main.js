lightbox.option({
    'resizeDuration': 200,
    'wrapAround': true,
    'fadeDuration': 300,
    'imageFadeDuration': 300
});



$(document).ready(function () {

    var sticky = $('.curriculum-sticky');
    var placeholder = $('.sticky-placeholder');
    var section = $('.section-curriculum');

    var stickyTop = sticky.offset().top;
    var headerHeight = 70;

    $(window).on('scroll', function () {

        var scrollTop = $(window).scrollTop();
        var sectionBottom = section.offset().top + section.outerHeight();
        var stickyHeight = sticky.outerHeight();

        if (scrollTop + headerHeight > stickyTop &&
            scrollTop + stickyHeight + headerHeight < sectionBottom) {

            sticky.addClass('is-fixed');
            placeholder.addClass('active').height(stickyHeight);

        } else {
            sticky.removeClass('is-fixed');
            placeholder.removeClass('active');
        }

    });

});



const textElements = document.querySelectorAll('.typing-source p');
const texts = Array.from(textElements).map(el => el.innerText);

const element = document.querySelector(".facing-challenges-text");

let textIndex = 0;
let charIndex = 0;
let isDeleting = false;

function typeLoop(){

    let currentText = texts[textIndex];

    if(!isDeleting){
        element.innerHTML =
            currentText.substring(0, charIndex + 1) +
            '<span class="typing-cursor"></span>';

        charIndex++;

        if(charIndex === currentText.length){
            isDeleting = true;
            setTimeout(typeLoop, 4500);
            return;
        }

    } else {
        element.innerHTML =
            currentText.substring(0, charIndex - 1) +
            '<span class="typing-cursor"></span>';

        charIndex--;

        if(charIndex === 0){
            isDeleting = false;
            textIndex = (textIndex + 1) % texts.length;
        }
    }

    setTimeout(typeLoop, isDeleting ? 25 : 40);
}

/* Start */
typeLoop();


document.addEventListener("DOMContentLoaded", function () {

    const menuToggle = document.getElementById("menu-toggle");
    const menuLinks = document.querySelectorAll(".menu-items a");

    menuLinks.forEach(function(link){
        link.addEventListener("click", function(){
            menuToggle.checked = false;
        });
    });

});