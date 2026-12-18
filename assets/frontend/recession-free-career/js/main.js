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