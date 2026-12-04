
// Sélection des éléments du carrousel.

const slides = document.querySelectorAll('#universCarousel .carousel_slide');
const controls = document.querySelector('#universCarousel .carousel_controls');
const previous = document.querySelector('#carouselPrevious');
const next = document.querySelector('#carouselNext');
const carouselStatus = document.querySelector('#carouselStatus');


// Index de l'univers actuellement affiché.

let currentIndex = 0;


function showSlide(index) {

    // Revenir au début ou à la fin si nécessaire.

    if (index >= slides.length) {
        index = 0;
    } else if (index < 0) {
        index = slides.length - 1;
    }

    currentIndex = index;


    // Afficher uniquement l'univers sélectionné.

    slides.forEach(function (slide, i) {
        slide.hidden = i !== currentIndex;
    });


    // Annoncer le nouvel univers aux lecteurs d'écran.

    carouselStatus.textContent = slides[currentIndex].querySelector('h3').textContent
        + ' — ' + (currentIndex + 1) + ' / ' + slides.length;
}


// Navigation avec les flèches.

previous.addEventListener('click', function () {
    showSlide(currentIndex - 1);
});

next.addEventListener('click', function () {
    showSlide(currentIndex + 1);
});


// Initialisation du carrousel.

showSlide(0);
controls.hidden = false;
