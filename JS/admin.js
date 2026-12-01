// Panel de administración (#56): pide confirmación antes de borrar.
// Cada tipo de formulario tiene su clase y su propio mensaje.
document.addEventListener('DOMContentLoaded', () => {
    const mensajes = {
        'confirmar-receta': '¿Seguro que quieres eliminar esta receta? No se puede deshacer.',
        'confirmar-usuario': '¿Seguro que quieres eliminar este usuario? Se borrarán también todas sus recetas.',
        'confirmar-categoria': '¿Seguro que quieres eliminar esta categoría?'
    };

    Object.keys(mensajes).forEach((clase) => {
        document.querySelectorAll('.' + clase).forEach((form) => {
            form.addEventListener('submit', (e) => {
                // Si se pulsa Cancelar, preventDefault() evita que se envíe el formulario
                if (!confirm(mensajes[clase])) {
                    e.preventDefault();
                }
            });
        });
    });
});
