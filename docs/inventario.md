# Inventario de recursos multimedia

Lista de las imágenes, el vídeo, el audio y los gráficos que usa el Recetario, con su origen, su licencia y cómo se han preparado. Todos los archivos están en `docs/img/`.

Las fotos se han optimizado con **Squoosh** (<https://squoosh.app>), una herramienta web gratuita que reduce el tamaño de las imágenes y las convierte a WebP sin que pierdan calidad visible.

## Licencias usadas

- **Licencia de Pexels:** las fotos y los vídeos de Pexels se pueden usar gratis y modificar. La atribución no es obligatoria, pero la ponemos igualmente para reconocer el trabajo de cada autor. No se permite venderlos sin modificar ni redistribuirlos en otras webs de recursos. Texto completo: <https://www.pexels.com/license/>
- **Creación propia:** recursos hechos por el equipo para este proyecto.
- **Generado con IA:** recursos creados con herramientas de inteligencia artificial (Claude, de Anthropic, y Gemini, de Google) para este proyecto. No tienen autor humano ni licencia de terceros; su uso está sujeto a las condiciones de servicio de cada herramienta. Lo indicamos en la atribución para que quede claro su origen.

## 1. Fotos de las recetas de inicio

Se ven en la página de inicio, en el listado y en el detalle de cada receta. La ruta de cada foto está guardada en la base de datos (`docs/sql/schema.sql`).

| Archivo | Receta | Fuente | Autoría | Licencia | Atribución | Formato | Modificaciones | Herramienta |
|---|---|---|---|---|---|---|---|---|
| `tortilla.webp` | Tortilla de patatas | Pexels | Maxi Gagliano | Licencia de Pexels | Foto de Maxi Gagliano en Pexels | WebP, 800 × 533 px, 112 KB | Redimensionada a 800 px de ancho y convertida a WebP | Squoosh |
| `gazpacho.webp` | Gazpacho | Pexels | Ron Lach | Licencia de Pexels | Foto de Ron Lach en Pexels | WebP, 800 × 600 px, 52 KB | Redimensionada a 800 px de ancho y convertida a WebP | Squoosh |
| `bizcocho.webp` | Bizcocho | Pexels | Pervane Mustafa27 | Licencia de Pexels | Foto de Pervane Mustafa27 en Pexels | WebP, 800 × 1200 px, 56 KB | Redimensionada a 800 px de ancho y convertida a WebP | Squoosh |

## 2. Galería de fotos

Se ve en la página de inicio (`PHP/index.php`, sección «Galería»).

| Archivo | Foto | Fuente | Autoría | Licencia | Atribución | Formato | Modificaciones | Herramienta |
|---|---|---|---|---|---|---|---|---|
| `galeria/receta1.webp` | Espaguetis con marisco | Pexels | Willians Huerta | Licencia de Pexels | Foto de Willians Huerta en Pexels | WebP, 600 × 1067 px, 80 KB | Redimensionada a 600 px de ancho y convertida a WebP | Squoosh |
| `galeria/receta2.webp` | Alubias rojas con arroz | Pexels | Nour Alhoda | Licencia de Pexels | Foto de Nour Alhoda en Pexels | WebP, 600 × 1066 px, 48 KB | Redimensionada a 600 px de ancho y convertida a WebP | Squoosh |
| `galeria/receta3.webp` | Tortitas | Pexels | Eva Bronzini | Licencia de Pexels | Foto de Eva Bronzini en Pexels | WebP, 600 × 900 px, 72 KB | Redimensionada a 600 px de ancho y convertida a WebP | Squoosh |
| `galeria/receta4.webp` | Ensalada con huevo poché | Pexels | dytmeri | Licencia de Pexels | Foto de dytmeri en Pexels | WebP, 600 × 1201 px, 108 KB | Redimensionada a 600 px de ancho y convertida a WebP | Squoosh |
| `galeria/receta5.webp` | Pisto emplatado | Pexels | Merve Gülhan | Licencia de Pexels | Foto de Merve Gülhan en Pexels | WebP, 600 × 1067 px, 40 KB | Redimensionada a 600 px de ancho y convertida a WebP | Squoosh |

## 3. Vídeo y audio

Se ven en el detalle de la receta (`PHP/receta.php`).

| Archivo | Contenido | Fuente | Autoría | Licencia | Atribución | Formato | Modificaciones | Herramienta |
|---|---|---|---|---|---|---|---|---|
| `tortilla.webm` | Vídeo de la tortilla de patatas (32 s) | Pexels: vídeos 12836361 (patatas), 6949644 (huevos) y 7008564 (sartén), y foto 14941245 (emplatado) | Vídeos: Ahimsa - OM (patatas), Mikhail Nilov (huevos) y Anna Tarazevich (sartén). Foto: mikegz | Licencia de Pexels | Vídeos de Ahimsa - OM, Mikhail Nilov y Anna Tarazevich, y foto de mikegz en Pexels | WebM (VP9), 1280 × 720 px, sin sonido, 3,1 MB | Montaje de los 3 vídeos con fundidos, textos de los pasos, movimiento sobre la foto del emplatado y reducción a 720p | Montaje generado con Claude (IA), con FFmpeg |
| `audio_gazpacho.ogg` | Audio con la receta de gazpacho (71 s) | Generado con IA | Gemini (Google) | Generado con IA | Audio generado con Gemini (Google) | OGG (Vorbis), estéreo, 44,1 kHz, 912 KB | — | Gemini |

## 4. Animación y gráficos

| Archivo | Contenido | Fuente | Autoría | Licencia | Atribución | Formato | Modificaciones | Herramienta |
|---|---|---|---|---|---|---|---|---|
| `pasos-receta.webp` | Animación «Cocinar paso a paso» (inicio) | Imágenes generadas con IA | Imágenes: Claude (Anthropic). Animación: equipo del Recetario | Generado con IA | Imágenes generadas con Claude (Anthropic) | WebP animado, 480 × 320 px, 4 fotogramas, 28 KB | Las 4 imágenes se retocaron y se unieron en una animación | Claude (imágenes) y Affinity (retoque y animación) |
| `sin-foto.svg` | Icono de cuenco para las recetas sin foto | Generado con IA | Claude (Anthropic) | Generado con IA | Icono generado con Claude (Anthropic) | SVG, 600 × 300, 12 KB | — | Claude |
| `temporizador/temporizador-figma.svg` y `temporizador/icono-pausa-figma.svg` | Temporizador de cocina del detalle de la receta | Creación propia | Equipo del Recetario | Creación propia | No necesita | SVG | Limpieza del código exportado. Detalle en [temporizador-svg.md](temporizador-svg.md) | Figma |
