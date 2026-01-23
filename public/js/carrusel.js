let currentIndex = 0;
const slides = document.querySelectorAll('.image-slide');
const totalSlides = slides.length;

function moveSlide() {
    currentIndex = (currentIndex + 1) % totalSlides;
    const slider = document.querySelector('.image-slider');
    slider.style.transform = `translateX(-${currentIndex * 100}%)`;
}

// Avanzar cada 3 segundos (3000 milisegundos)
setInterval(moveSlide, 3000);
