# Documento de diseño

Este documento explica para quién es el Recetario, cómo se navega por él, cómo son las pantallas (wireframes) y qué cambió desde el primer boceto. Los colores y la tipografía están en la [guía de estilo](guia-estilo.md).

## 1. Público objetivo

El Recetario está pensado para **personas que cocinan en casa** y quieren guardar y compartir sus recetas en un solo sitio:

- **Cocineros caseros** de cualquier edad, sin conocimientos técnicos, que buscan una receta por su nombre, por su categoría o por un ingrediente que tienen en la nevera.
- **Personas que quieren compartir sus recetas** (familia, amigos, compañeros de piso). Para publicar, editar o borrar hace falta una cuenta; para consultar, no.
- Se usa sobre todo **en el móvil, en la cocina**, con las manos ocupadas. Por eso hay botones grandes, texto de 16 px, un temporizador en la propia receta y una calculadora para cambiar el número de personas.

Lo que necesitan:

| Necesidad | Cómo la resuelve la aplicación |
|---|---|
| Encontrar rápido una receta | Listado con filtros por título, categoría e ingrediente |
| Seguir la receta mientras cocinan | Detalle con ingredientes, pasos, vídeo o audio y temporizador |
| Cocinar para más o menos personas | Calculadora de raciones que recalcula las cantidades |
| Guardar sus propias recetas | Registro, inicio de sesión, «Nueva receta» y «Mis recetas» |

## 2. Navegación

![Mapa de navegación](img/wireframes/00-mapa-navegacion.png)

La cabecera aparece en todas las páginas y lleva a Inicio, Recetas y Nueva receta. Con sesión iniciada se añaden «Mis recetas» y «Cerrar sesión»; sin sesión, «Iniciar sesión» y «Registrarse». También tiene el botón del modo oscuro.

Recorrido principal:

1. **Inicio** → «Ver recetas» lleva al **listado**.
2. **Listado** → al pulsar una receta se abre su **detalle**.
3. **Detalle** → «Editar receta» abre la **edición**; «Eliminar receta» la borra y vuelve al listado; «Volver al listado» regresa.
4. **Nueva receta** → al guardar se abre el **detalle** de la receta creada.
5. **Mis recetas** → las recetas del usuario, con Editar y Eliminar en cada tarjeta.
6. **Registro** → al crear la cuenta se va a **Iniciar sesión**.

Las páginas que necesitan sesión (crear, editar, eliminar y mis recetas) llevan al inicio de sesión si no hay una abierta.

## 3. Wireframes

Los wireframes están en blanco y gris a propósito: sirven para ver **qué hay en cada pantalla y dónde**, no los colores (los colores están en la [guía de estilo](guia-estilo.md)). Las fotos, el vídeo y el audio se ven como recuadros grises. Hay uno por pantalla en escritorio (1280 px) y en móvil (375 px), y coinciden con la versión final de la aplicación.

### Escritorio

| Pantalla | Wireframe |
|---|---|
| 1. Inicio | ![Inicio, escritorio](img/wireframes/01-inicio-escritorio.png) |
| 2. Listado de recetas | ![Listado, escritorio](img/wireframes/02-listado-escritorio.png) |
| 3. Detalle de receta | ![Detalle, escritorio](img/wireframes/03-detalle-escritorio.png) |
| 4. Nueva receta | ![Nueva receta, escritorio](img/wireframes/04-crear-escritorio.png) |
| 5. Editar receta | ![Editar receta, escritorio](img/wireframes/05-editar-escritorio.png) |
| 6. Mis recetas | ![Mis recetas, escritorio](img/wireframes/06-mis-recetas-escritorio.png) |
| 7. Iniciar sesión | ![Iniciar sesión, escritorio](img/wireframes/07-login-escritorio.png) |
| 8. Registro | ![Registro, escritorio](img/wireframes/08-registro-escritorio.png) |

### Móvil

| Inicio | Listado | Detalle | Nueva receta |
|---|---|---|---|
| ![Inicio, móvil](img/wireframes/01-inicio-movil.png) | ![Listado, móvil](img/wireframes/02-listado-movil.png) | ![Detalle, móvil](img/wireframes/03-detalle-movil.png) | ![Nueva receta, móvil](img/wireframes/04-crear-movil.png) |

| Editar receta | Mis recetas | Iniciar sesión | Registro |
|---|---|---|---|
| ![Editar receta, móvil](img/wireframes/05-editar-movil.png) | ![Mis recetas, móvil](img/wireframes/06-mis-recetas-movil.png) | ![Iniciar sesión, móvil](img/wireframes/07-login-movil.png) | ![Registro, móvil](img/wireframes/08-registro-movil.png) |

En el móvil todo va en una columna: el menú se pliega en el botón de hamburguesa, las tarjetas van una debajo de otra y el temporizador del detalle pasa debajo de la receta.

## 4. Decisiones de presentación

- **Tarjetas en cuadrícula** para las recetas: la foto es lo primero que se mira al elegir qué cocinar. En el listado se puede cambiar a **vista de lista** (más recetas a la vez) y la preferencia se guarda en una cookie.
- **Una columna en el móvil, dos en tablet y tres en escritorio**, con la cuadrícula de Bootstrap.
- **Formulario en tres bloques** (Datos, Ingredientes, Preparación), en el mismo orden en que se piensa una receta. Los errores salen debajo de cada campo, en rojo, y el cursor va al primero.
- **Ingredientes con cantidad y unidad separadas**, para que la calculadora de raciones pueda multiplicar las cantidades.
- **Confirmación antes de borrar**: eliminar no se puede deshacer.
- **Mensajes de éxito y error** arriba de la página después de cada acción (crear, editar, borrar, iniciar sesión).
- **Modo oscuro** como estilo alternativo, para cocinar de noche sin que la pantalla deslumbre.

## 5. Del primer boceto a la versión final

Antes de programar se hizo un primer boceto en Figma ([archivo](https://www.figma.com/design/4NeWmzHP5D7F5EC1gY31n4/Recetario-%E2%80%93-Wireframes?node-id=0-1&t=OkiD0m7tdlwMuU7p-1)). Al programar, algunas pantallas cambiaron y los wireframes de la sección 3 se rehicieron a partir de la versión final. Estos son los cambios respecto al primer boceto y su motivo:

| Pantalla | Primer boceto | Versión final | Motivo |
|---|---|---|---|
| Cabecera | Inicio, Recetas, Categorías y botón «+ Nueva receta», con migas de pan | Inicio, Recetas, Nueva receta, sesión y modo oscuro | El login es obligatorio para publicar, así que hacían falta los enlaces de sesión. El modo oscuro es el estilo alternativo que pide DIW |
| Inicio | Buscador y cuadrícula de categorías | Bienvenida, últimas recetas, galería de fotos y animación «Cocinar paso a paso» | La galería y la animación cubren los requisitos de multimedia e interactividad. La búsqueda se hace en el listado |
| Listado | Filtros en columna lateral, ordenar y paginación | Filtros en una fila (título, categoría e ingrediente) y cambio entre cuadrícula y lista | Con pocas recetas no hace falta paginar. Los filtros en fila caben mejor en el móvil. El cambio de vista usa una cookie (requisito de DWC) |
| Detalle | Ingredientes al lado de la foto y pasos numerados | Vídeo o audio, calculadora de raciones y temporizador | La calculadora es el objeto propio de JavaScript y el temporizador es la animación SVG. El vídeo y el audio cubren el requisito de multimedia |
| Nueva / editar receta | Subida de imagen y pasos uno a uno | Sin subida de imagen y preparación en un solo cuadro de texto | Subir archivos (`$_FILES`) no está en el temario: la foto se guarda como ruta en la base de datos |
| Categorías | Pantalla propia con tabla para editar y borrar | Sin pantalla en el menú | Las categorías las comparten todos los usuarios: así nadie puede cambiar o borrar una que usan las recetas de otros |
| Iniciar sesión, registro y mis recetas | No había boceto | Pantallas nuevas (wireframes 6, 7 y 8) | Aparecieron al hacer obligatorio el login para publicar |
