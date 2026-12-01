/**
 * Se ven 3 fotos a la vez (las que tienen la clase "activa"). Cada flecha mueve la
 * galería una foto y, al llegar al final, se vuelve a empezar por el principio.
 * En el móvil solo se ve la primera de las tres (clase "primera", ver CSS/style.css).
 */

const fotos = document.querySelectorAll('.galeria-foto');
const botonAnterior = document.querySelector('#galeria-anterior');
const botonSiguiente = document.querySelector('#galeria-siguiente');

// Cuántas fotos se ven a la vez.
const FOTOS_VISIBLES = 3;

// Posición de la primera foto que se está viendo.
let actual = 0;

/**
 * Muestra 3 fotos seguidas empezando por la posición indicada y oculta las demás.
 * Si se pasa del final, sigue por el principio (por ejemplo: 4, 0, 1).
 * @param {number} inicio Posición de la primera foto (de 0 a fotos.length - 1).
 */
const mostrarFotos = (inicio) => {
    // Primero se ocultan todas.
    for (let i = 0; i < fotos.length; i++) {
        fotos[i].classList.remove('activa', 'primera');
        fotos[i].style.order = '';
    }

    // Después se muestran las 3 que tocan. "order" las coloca en su sitio aunque
    // en el HTML vayan en otro orden (la 0 y la 1 van después de la 4).
    for (let i = 0; i < FOTOS_VISIBLES; i++) {
        const posicion = (inicio + i) % fotos.length;
        fotos[posicion].classList.add('activa');
        fotos[posicion].style.order = i;
    }
    fotos[inicio].classList.add('primera');
};

// Flecha izquierda: una foto hacia atrás (desde la primera salta a la última).
botonAnterior.addEventListener('click', () => {
    actual = actual - 1;
    if (actual < 0) {
        actual = fotos.length - 1;
    }
    mostrarFotos(actual);
});

// Flecha derecha: una foto hacia delante (desde la última vuelve a la primera).
botonSiguiente.addEventListener('click', () => {
    actual = actual + 1;
    if (actual >= fotos.length) {
        actual = 0;
    }
    mostrarFotos(actual);
});
