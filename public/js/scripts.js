let lastScrollTop = 0; // Variable para almacenar la posición anterior del scroll
const header = document.querySelector('header'); // Seleccionamos el header

// Detectamos el evento de scroll
window.addEventListener('scroll', function() {
    let currentScroll = window.pageYOffset || document.documentElement.scrollTop;

    // Si el usuario ha bajado, ocultamos el header
    if (currentScroll > lastScrollTop) {
        header.classList.add('hidden'); // Oculta el header cuando baja
    } else {
        header.classList.remove('hidden'); // Muestra el header cuando sube
    }

    lastScrollTop = currentScroll <= 0 ? 0 : currentScroll; // Para evitar valores negativos
});
