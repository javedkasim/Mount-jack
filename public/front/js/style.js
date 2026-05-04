// about.blade.php for faq
let question = document.querySelectorAll(".question-faq");

question.forEach(question => {
    question.addEventListener("click", event => {
        const active = document.querySelector(".question.active");
        if (active && active !== question) {
            active.classList.toggle("active");
            active.nextElementSibling.style.maxHeight = 0;
        }
        question.classList.toggle("active");
        const answer = question.nextElementSibling;
        if (question.classList.contains("active")) {
            answer.style.maxHeight = answer.scrollHeight + "px";
        } else {
            answer.style.maxHeight = 0;
        }
    })
})


// tracking.blade.php

$('.primary-cta, .secondary-cta').tilt({ scale: 1.1, speed: 1000 });

//flip the card to the back and change UI
$('#btn-card-flip').click(function () { // 'customise' button is pressed
    $('.card').addClass('flip'); // card flips over
    $("input:text:visible:first").focus(); //first field of form in auto-focus
    $('#btn-card-flip').addClass('hidden'); // 'customise' button goes invisible//
    $('.secondary-cta').removeClass('hidden'); // 'secondary' button appear //
});

//send the card
$('#btn-card-send').click(function () { // 'send' button is pushed
    $('.card').addClass('whoosh'); // slides card up out of view
    $('.confirmation').addClass('visible'); // show success message
    setTimeout(function () {
        $('input:text').val('');
    }, 300);//scrub the input fields when card when is off canvas 
    setTimeout(function () {
        $('.card').removeClass('whoosh');
    }, 2400);//resets for the next send 
    setTimeout(function () {
        $('.confirmation').removeClass('visible');
    }, 1600);//resets for the next send
    $("input:text:visible:first").focus(); //first field of form in auto-focus
});

//flip the card to the front and change UI
$('#close').click(function () { // 'close' button is pressed
    $('.card').removeClass('flip'); // card flips over
    $('#btn-card-flip').removeClass('hidden'); // 'customise' button becomes visible //
    $('.secondary-cta').addClass('hidden'); // 'send/close' buttons go invisible //

});


// blog.blade.php
document.addEventListener("DOMContentLoaded", function () {
    const blogItems = document.querySelectorAll(".front-blog-item");

    blogItems.forEach(item => {
        item.addEventListener("mouseenter", () => {
            blogItems.forEach(otherItem => {
                if (otherItem !== item) {
                    otherItem.querySelector(".article__thumbnail").style.opacity = "0.5";
                }
            });
        });

        item.addEventListener("mouseleave", () => {
            blogItems.forEach(otherItem => {
                otherItem.querySelector(".article__thumbnail").style.opacity = "1";
            });
        });
    });
});