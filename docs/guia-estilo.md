# Guía de estilo

Esta guía recoge los colores, la tipografía y los componentes que usa el Recetario. Todos los valores salen de las hojas de estilo del proyecto: [`CSS/style.css`](../CSS/style.css) (tema claro) y [`CSS/dark.css`](../CSS/dark.css) (tema oscuro). Los colores se guardan en variables CSS dentro de `:root`, así que para cambiar uno basta con tocarlo en un solo sitio.

La idea es una cocina casera: fondo crema, rojo tomate para lo importante y letra con serifa en los títulos, como en un libro de recetas.

## 1. Paleta de colores

### Tema claro

| Variable CSS | Color | Para qué se usa |
|---|---|---|
| `--color-principal` | `#c0392b` rojo tomate | Menú, botones principales, títulos, enlaces y cantidades de los ingredientes |
| `--color-principal-oscuro` | `#962d22` rojo oscuro | Botones y enlaces al pasar el ratón o con el foco |
| `--color-secundario` | `#e67e22` naranja | Detalles: subrayado de los enlaces y raya del enlace activo del menú |
| `--color-fondo` | `#fdf8f2` crema | Fondo de todas las páginas |
| `--color-texto` | `#2d2a26` casi negro | Texto normal y fondo del pie de página |
| `--color-claro` | `#ffffff` blanco | Tarjetas, formularios, texto del menú y de los botones |
| `--color-borde` | `#e8ddd0` beige | Bordes de tarjetas, recuadros y campos |
| `--color-error` | `#dc3545` rojo de error | Mensajes y bordes de los campos con error |
| `--color-error-fondo` | `#fdecea` rosa claro | Fondo de los avisos de error |

Los avisos de éxito usan el verde de Bootstrap (`alert-success`).

### Tema oscuro

Se activa con el botón «Modo oscuro» del menú (atributo `data-bs-theme="dark"` en `<html>`). La elección se guarda en la cookie `tema` si el usuario acepta las cookies de preferencias.

| Variable CSS | Color | Para qué se usa |
|---|---|---|
| `--color-fondo` | `#1c1917` casi negro cálido | Fondo de las páginas |
| `--color-texto` | `#f3ede6` crema claro | Texto normal |
| `--oscuro-superficie` | `#292524` gris oscuro | Tarjetas, formularios y listas |
| `--oscuro-acento` | `#f08c80` rojo claro | Títulos, enlaces y cantidades (el rojo tomate no se lee bien sobre fondo oscuro) |
| `--color-borde` | `#44403c` | Bordes |
| `--color-secundario` | `#f0a35e` naranja claro | Detalles |
| `--oscuro-pie` | `#0f0d0c` | Pie de página |

El menú sigue en rojo tomate con el texto en blanco en los dos temas.

### Contraste (WCAG)

| Texto | Fondo | Contraste | Resultado |
|---|---|---|---|
| Blanco `#ffffff` | Rojo tomate `#c0392b` (menú y botones) | 5,4 : 1 | AA |
| Rojo tomate `#c0392b` | Crema `#fdf8f2` (títulos y enlaces) | 5,1 : 1 | AA |
| Casi negro `#2d2a26` | Crema `#fdf8f2` (texto normal) | 13,5 : 1 | AAA |
| Blanco `#ffffff` | Casi negro `#2d2a26` (pie) | 14,3 : 1 | AAA |
| Crema claro `#f3ede6` | `#1c1917` (texto en oscuro) | 15,0 : 1 | AAA |
| Rojo claro `#f08c80` | `#1c1917` (títulos en oscuro) | 7,3 : 1 | AAA |

## 2. Tipografía

Se usan dos fuentes de Google Fonts, cargadas en `PHP/header.php`:

| Variable CSS | Fuente | Grosores | Para qué se usa | Si no carga |
|---|---|---|---|---|
| `--fuente-titulos` | **Lora** (con serifa) | 600 y 700 | Títulos (`h1`, `h2`, `h3`), logo, títulos de los bloques del formulario y reloj del temporizador | Georgia, serif |
| `--fuente-texto` | **Open Sans** (sin serifa) | 400 y 600 | Texto normal, menú, botones, etiquetas y campos | Arial, sans-serif |

Lora da el aire de libro de cocina y Open Sans se lee bien en pantalla, también en el móvil. Las dos tienen ñ, tildes, ¿ y ¡.

### Tamaños

| Elemento | Móvil (< 768 px) | Ordenador (≥ 992 px) | Grosor |
|---|---|---|---|
| Título de página (`h1`) | 1,75 rem (28 px) | 2,5 rem (40 px) | 700 |
| Título de sección (`h2`) | Tamaño de Bootstrap | Tamaño de Bootstrap | 700 |
| Título de bloque del formulario | 1,25 rem (20 px) | 1,25 rem (20 px) | Normal |
| Reloj del temporizador | 2 rem (32 px) | 2 rem (32 px) | 700 |
| Texto normal | 1 rem (16 px) | 1 rem (16 px) | 400 |
| Etiquetas de los campos y botones | 1 rem (16 px) | 1 rem (16 px) | 600 |
| Pies de foto y textos pequeños | 0,9 rem (14 px) | 0,9 rem (14 px) | 400 |
| Mensajes de error de los campos | 0,875 rem (14 px) | 0,875 rem (14 px) | 400 |

El texto normal se queda en 16 px en el móvil para que el iPhone no amplíe la pantalla al tocar un campo.

## 3. Componentes

| Componente | Estilo |
|---|---|
| Menú | Fondo rojo tomate, texto blanco. El enlace activo lleva una raya naranja debajo. En pantallas de menos de 992 px se pliega en el botón de hamburguesa |
| Botón principal (`btn-primary`) | Fondo rojo tomate y texto blanco; rojo oscuro al pasar el ratón |
| Botón secundario (`btn-outline-primary`) | Borde y texto rojo tomate sobre fondo transparente; se rellena de rojo al pasar el ratón. Se usa en Eliminar, Cancelar y Volver |
| Tarjetas de receta | Fondo blanco, borde beige, esquinas redondeadas (`--radio: 0.5rem`) y sombra suave. Al pasar el ratón suben un poco y la sombra crece |
| Formularios | Cada bloque (Datos, Ingredientes, Preparación) va en un recuadro blanco con el título dentro, en Lora y rojo |
| Avisos | Alertas de Bootstrap: verde para éxito y rojo para error, con botón para cerrar |
| Pie de página | Fondo casi negro y texto blanco |

## 4. Movimiento

- Todas las transiciones duran 0,2 s (`--transicion: 0.2s ease`): botones, enlaces, tarjetas y cambio de tema.
- Al pulsar un botón se encoge un poco (`transform: scale(0.97)`) y al pulsar un enlace se aclara (`opacity: 0.7`).
- Los avisos aparecen con una animación suave (`@keyframes aparecer`).
- El temporizador vibra al terminar (`@keyframes vibrar`) y su anillo se vacía poco a poco.

## 5. Diseño responsive

Se diseña primero para móvil y se usan los puntos de corte de Bootstrap:

| Ancho | Cambios |
|---|---|
| Menos de 768 px (móvil) | Una columna, botones de formulario a todo el ancho, galería con una sola foto, `h1` más pequeño |
| De 768 px (tablet) | Tarjetas en dos columnas y campos de ingrediente en una fila |
| Desde 992 px (ordenador) | Menú desplegado, tarjetas en tres columnas, `h1` más grande y formularios y textos con un ancho máximo de 850 px para leer cómodo |
