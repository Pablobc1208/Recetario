// Tema: modo claro u oscuro
// Se guarda en una cookie (solo si el usuario da su permiso) y se aplica al cargar
const NOMBRE_COOKIE_TEMA = 'tema';

/**
 * Pone la página en modo oscuro o claro y actualiza el texto del botón.
 * @param {boolean} oscuro true para modo oscuro, false para modo claro.
 */
function aplicarTema(oscuro) {
    const html = document.documentElement; // la etiqueta <html>
    const boton = document.getElementById('boton-tema');

    if (oscuro) {
        // data-bs-theme="dark" activa el modo oscuro de Bootstrap y el de CSS/dark.css
        html.setAttribute('data-bs-theme', 'dark');
        html.classList.add('cc--darkmode'); // el banner de cookies también en oscuro
        boton.textContent = '☀️ Modo claro';
    } else {
        html.setAttribute('data-bs-theme', 'light');
        html.classList.remove('cc--darkmode');
        boton.textContent = '🌙 Modo oscuro';
    }

    // aria-pressed indica a los lectores de pantalla si el botón está activado
    boton.setAttribute('aria-pressed', String(oscuro));
}

/**
 * Indica si el usuario ha aceptado las cookies de preferencias (JS/consentimiento-cookies.js).
 * @returns {boolean}
 */
function hayPermisoTema() {
    // si el gestor de cookies no ha cargado, no se guarda nada
    if (!window.CookieConsent) {
        return false;
    }
    return window.CookieConsent.acceptedCategory('preferencias');
}

/**
 * Guarda el tema en una cookie hasta el 31 de diciembre del año que viene.
 * Por el RGPD solo se guarda si el usuario ha aceptado las cookies de preferencias.
 * @param {boolean} oscuro
 */
function guardarTema(oscuro) {
    if (!window.navigator.cookieEnabled || !hayPermisoTema()) {
        return;
    }
    const valor = oscuro ? 'oscuro' : 'claro';
    const anioQueViene = new Date().getFullYear() + 1;

    // path=/ para que la cookie valga en todas las páginas y PHP pueda leerla
    document.cookie = NOMBRE_COOKIE_TEMA + '=' + valor +
        '; expires=31 Dec ' + anioQueViene + ' 23:59:59 UTC; path=/';
}

document.addEventListener('DOMContentLoaded', () => {
    const boton = document.getElementById('boton-tema');

    // Si la página no tiene el botón, no se hace nada
    if (!boton) {
        return;
    }

    boton.addEventListener('click', () => {
        // Si ahora está en oscuro, se pasa a claro, y al revés
        const estaOscuro = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        const nuevoOscuro = !estaOscuro;

        aplicarTema(nuevoOscuro);
        guardarTema(nuevoOscuro);
    });
});