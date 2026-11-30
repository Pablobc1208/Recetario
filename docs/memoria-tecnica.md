
# Memoria técnica: arquitectura, tecnologías y herramientas

En este documento explicamos cómo está construido el Recetario: qué parte se ejecuta en el navegador y qué parte en el servidor, qué pasa desde que el usuario pulsa un enlace hasta que ve la página, cómo enganchamos el JavaScript al HTML y qué herramientas hemos usado.

## 1. Arquitectura: cliente y servidor

El Recetario sigue el modelo cliente/servidor con páginas dinámicas: el HTML está guardado en ficheros `.PHP` que lo genera en cada petición con los datos de la base de datos y de la sesión del usuario.

```
  NAVEGADOR (cliente)                     XAMPP (servidor)
 +--------------------+  petición HTTP   +----------+     +-----------+     +-----------+
 | HTML + CSS + JS    | ---------------> |  Apache  | --> |   PHP     | --> |  MySQL /  |
 | (CSS/, JS/,        |                  | (servidor|     | (PHP/*.php|     |  MariaDB  |
 |  Bootstrap)        | <--------------- |   web)   | <-- |  + PDO)   | <-- |           |
 +--------------------+  respuesta HTML  +----------+     +-----------+     +-----------+
```

|                           | Cliente (navegador)                                                                                                                                                                              | Servidor (Apache + PHP + MySQL)                                                                                              |
| ------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | ---------------------------------------------------------------------------------------------------------------------------- |
| Qué se ejecuta           | HTML, CSS y JS                                                                                                                                                                                   | Los ficheros de PHP y las consultas SQL                                                                                     |
| Cuándo                   | Después de recibir la página, mientras el usuario la usa                                                                                                                                       | Antes de enviar la página, en cada petición                                                                                |
| ¿Lo ve el usuario?       | Puede verlo y cambiarlo con F12                                                                                                                                                                  | Solo recibe el HTML resultante                                                                                               |
| Qué hace en el Recetario | Calcular raciones, temporizador, galería, añadir/quitar filas de ingredientes, validar el formulario antes de enviarlo, pedir confirmación al eliminar y guardar preferencias en las cookies | Consultar y guardar recetas, login y registro, sesiones, comprobar que solo el autor edita o borra y validar todos los datos |

### Papel de cada pieza

- Navegador. Pide las páginas, interpreta el HTML y el CSS y ejecuta el JavaScript con su motor dentro de un sandbox sin acceso a los ficheros del equipo.
- JavaScript. Da interactividad sin volver a pedir la página: cambia el DOM y responde a eventos. Si falla o se desactiva, las páginas siguen funcionando porque todo lo importante lo hace el servidor.
- PHP. Contiene la lógica de la aplicación y es el único que habla con la base de datos.
- MySQL. Guarda usuarios, recetas, categorías e ingredientes.

### Por qué validamos dos veces

El formulario de receta se valida en el cliente y en el servidor. La validación en JS solo es comodidad: el usuario ve el error al momento sin recargar. Pero el código del cliente se puede saltar (desactivando JS o enviando la petición a mano), así que la validación que de verdad protege es la de PHP.

### Un ejemplo que usa los dos lados: el tema oscuro

La cookie "tema" la escribe el cliente (solo si el usuario acepta las cookies de preferencias) y la lee el servidor. Así PHP pinta ya el tema oscuro y la página no parpadea de claro a oscuro al cargar.

## 2. Recorrido de una petición

Ejemplo: el usuario abre una receta.

1. Navegador. Al pulsar el enlace envía una petición a localhost. Con ella van sus cookies, entre ellas la de la sesión de PHP.
2. Apache. Recibe la petición y busca el fichero en htdocs. Como termina en .php, no lo envía tal cual: se lo pasa al intérprete de PHP. En XAMPP PHP va dentro de Apache como módulo. Si la petición fuera de un fichero estático, Apache lo enviaría directamente.
3. PHP ejecuta receta.php de arriba abajo:
   - session_start() recupera la sesión para saber quién es el usuario.
   - filter_input(..., FILTER_VALIDATE_INT) valida el id. Si no vale, responde con http_response_code(400).
   - Con PDO hace dos SELECT preparados: la receta (con su categoría y autor) y sus ingredientes. Si no existe, 404.
   - Calcula $esAutor para decidir si se muestran los botones «Editar» y «Eliminar».
   - Incluye la plantilla común: header.php (cabecera, CSS, menú de nav.php y mensajes flash de mensajes.php) y, al final, footer.php.
4. Base de datos. MySQL ejecuta las consultas y devuelve las filas a PHP.
5. Salida. PHP copia el HTML que está fuera de `<php? ?>` y sustituye cada `<?= ... ?>` por su valor (escapado con htmlspecialchars). Apache envía al navegador solo HTML, el código PHP nunca sale del servidor.
6. Navegador. Lee el HTML y pide los recursos enlazados. Pinta la página y ejecuta los scripts, que ya trabajan sin el servidor: cambiar las raciones o lanzar el temporizador no genera ninguna petición nueva.

### Cuando se envía un formulario

Crear, editar o borrar sigue el mismo camino pero con POST. Al terminar, PHP no pinta una página: guarda un mensaje en $_SESSION['mensaje'] y redirige con header('Location: ...'). El navegador hace entonces una petición GET nueva y mensajes.php muestra el aviso ("Receta guardada", etc.) y lo borra. Así, si el usuario recarga la página, el formulario no se vuelve a enviar.

## 3. Cómo se integra JavaScript con el HTML

- Solo scripts externos. Todo el JavaScript propio está en ficheros de `JS/` enlazados con `<script src="../JS/...">`. No usamos scripts en linea ni bloques `<script>` con código dentro del HTML, así separamos estructura (HTML), presentación (CSS) y comportamiento (JS).
- Cada página carga solo lo que usa. Los scripts comunes (Bootstrap y el gestor de cookies) van en footer.php, el resto se pone en la página que lo necesita:

| Página                                  | Scripts                                                           |
| ---------------------------------------- | ----------------------------------------------------------------- |
| Todas (nav.php, footer.php)              | tema.js, Bootstrap, gestor de cookies + consentimiento-cookies.js |
| index.php                                | galeria.js                                                        |
| listado_recetas.php                      | cookies.js (vista lista o cuadrícula)                            |
| receta.php                               | raciones.js, eliminar.js, temporizador.js                         |
| mis_recetas.php                          | eliminar.js                                                       |
| formulario_receta.php, editar_receta.php | validarformulario_receta.js, ingredientes.js                      |

- Cuándo se ejecutan? Cada `<script>` se pone después del HTML que usa o lleva defer. Así, cuando el script busca sus elementos, ya existen. Algunos además esperan al evento DOMContentLoaded.
- Cómo encuentran el HTML? Con document.querySelector, querySelectorAll y getElementById, usando los id y clases que PHP escribe en la página (#raciones, .cantidad, .form-eliminar, #form-receta…).
- Cómo responden? Con addEventListener en vez de atributos onclick. Para cancelar un envío se usa event.preventDefault().
- Cómo cambian la página? Modificando el DOM: textContent, classList.add/remove, setAttribute y createElement.
- PHP le pasa datos a JS a través del HTML. El servidor escribe los valores en la página y el script los lee: las cantidades de cada ingrediente en `<span class="cantidad">` o los minutos de la receta en un `<input type="hidden" id="temporizador-minutos">`.

## 4. Herramientas

| Herramienta                                                          | Para qué la hemos usado                                                                                                        | Por qué                                                                                                                                               |
| -------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------ |
| XAMPP (Apache, PHP, MariaDB, phpMyAdmin)                             | Servidor local para ejecutar la aplicación e importar `schema.sql`                                                           | Instala todo el entorno AMP de una vez y es el que usamos en clase. Todos tenemos el mismo entorno                                                     |
| Visual Studio Code                                                   | Escribir PHP, HTML, CSS, JS y Markdown                                                                                          | Gratuito, con resaltado y autocompletado para todos los lenguajes del proyecto y Git integrado                                                         |
| Git y GitHub                                                         | Control de versiones: commits pequeños con `#Nºissue`, distintas ramas y pull request a `dev` revisada por un compañero | Permite trabajar los tres a la vez sin pisarnos y saber qué cambio va con cada tarea                                                                  |
| GitHub Projects                                                      | Tablero con las issues (Backlog, To Do, In progress, In review, Done)                                                           | Vemos quién hace cada tarea y en qué estado está                                                                                                    |
| GitHub Actions (`php -l`, MySQL, html-validate, ESLint, Stylelint) | Revisión automática en cada push y PR a `dev` o `main`                                                                    | Detecta errores antes de fusionar. Detalle en [integracion-continua.md](integracion-continua.md)                                                        |
| DevTools del navegador (F12)                                         | Consola, puntos de ruptura, inspector y cookies                                                                                 | Para depurar JS en el mismo sitio donde se ejecuta. Sesiones en [depuracion-js.md](depuracion-js.md)                                                    |
| Chrome y Firefox, en escritorio, tablet y móvil                     | Probar la aplicación en distintos navegadores y tamaños                                                                       | Cada navegador tiene su motor. Resultados en [registro-pruebas.md](registro-pruebas.md) y capturas en [`img/prueba_navegador/`](img/prueba_navegador/) |
| Figma                                                                | Wireframes ([Wireframe.md](Wireframe.md)) y el dibujo del temporizador SVG ([temporizador-svg.md](temporizador-svg.md))           | Diseñar antes de programar y exportar gráficos vectoriales                                                                                           |
| GIMP                                                                 | Montar la animación de los pasos de receta                                                                                     | Editor de imagen libre, el que usamos en DIW                                                                                                           |

Para depurar PHP no usamos Xdebug: los errores se ven en la página de XAMPP (avisos de PHP) y en el registro de errores, donde escribimos con `error_log()` dentro de los `catch`. Fue suficiente para el tamaño del proyecto.

## 5. Ventajas, limitaciones y decisiones técnicas

### Decisiones principales

- Páginas generadas en el servidor y no una SPA. Cada acción importante recarga la página. Es más sencillo y funciona aunque el JavaScript falle.
- JavaScript sin librerías para nuestro código. Solo usamos dos librerías externas: Bootstrap y Vanilla Cookie Consent (banner del RGPD).
- PDO con consultas preparadas para evitar la inyección SQL, y `password_hash`/`password_verify` para las contraseñas.
- Credenciales fuera del repositorio. `config.php` está en `.gitignore` y la CI falla si alguien lo sube.

### Ventajas

- Cualquier ordenador con XAMPP puede ejecutarlo; no hace falta compilar nada.
- La seguridad está en el servidor: el usuario no puede saltarse las comprobaciones desde el navegador.
- Lo que se puede hacer en el cliente no carga al servidor y responde al instante.
- La revisión automática y las PR revisadas evitan que lleguen errores a `dev`.

### Limitaciones

- Recargas. Como no usamos peticiones asíncronas guardar o borrar siempre recarga la página entera.
- Dependencia de Internet. Bootstrap, el gestor de cookies y las fuentes se cargan desde un Content Delivery Network. Sin conexión la página se ve sin estilos de Bootstrap.
- Scripts clásicos, sin módulos. Los ficheros de `JS/` comparten el ámbito global. Lo controlamos cargando en cada página solo los scripts que necesita y con ESLint.
- Entorno de desarrollo. XAMPP con `mod_php` está pensado para trabajar en local; en producción habría que usar un servidor configurado para ello (por ejemplo, Apache o Nginx con PHP-FPM) y HTTPS.
- Raciones. La calculadora supone que todas las recetas están escritas para 4 personas, porque la base de datos no guarda ese dato.
- Sin pruebas automáticas de funcionamiento. La CI revisa sintaxis y estilo, pero las pruebas de uso se hacen a mano y se apuntan en el registro de pruebas.
