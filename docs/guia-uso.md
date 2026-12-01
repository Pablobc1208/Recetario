# Guía de uso

Esta guía explica cómo usar las funciones principales del Recetario. Para instalarlo en tu ordenador, consulta primero [instalacion.md](instalacion.md).

La aplicación se abre en `http://localhost/Recetario/PHP/index.php`. Para probarla puedes entrar con los usuarios de prueba `ana` o `luis`, con la contraseña `Recetario1234`.

## Índice

1. [El menú y la página de inicio](#1-el-menú-y-la-página-de-inicio)
2. [Registrarse, iniciar y cerrar sesión](#2-registrarse-iniciar-y-cerrar-sesión)
3. [Consultar y filtrar recetas](#3-consultar-y-filtrar-recetas)
4. [Ver una receta](#4-ver-una-receta)
5. [Crear una receta](#5-crear-una-receta)
6. [Editar y eliminar tus recetas](#6-editar-y-eliminar-tus-recetas)
7. [Categorías e ingredientes](#7-categorías-e-ingredientes)
8. [Preferencias: modo oscuro, vista del listado y cookies](#8-preferencias-modo-oscuro-vista-del-listado-y-cookies)

## 1. El menú y la página de inicio

El menú de arriba aparece en todas las páginas:

| Enlace | Qué hace | Cuándo aparece |
| ------ | -------- | -------------- |
| **Inicio** | Vuelve a la página principal | Siempre |
| **Recetas** | Abre el listado de todas las recetas | Siempre |
| **Nueva receta** | Abre el formulario para crear una receta | Siempre (si no has iniciado sesión, te lleva antes al login) |
| **Mis recetas** | Muestra solo las recetas que has publicado tú | Con sesión iniciada |
| **Hola, *usuario*** | Recuerda con qué cuenta has entrado | Con sesión iniciada |
| **Cerrar sesión** | Sale de tu cuenta | Con sesión iniciada |
| **Iniciar sesión** / **Registrarse** | Entrar o crear una cuenta | Sin sesión |
| **🌙 Modo oscuro** / **☀️ Modo claro** | Cambia los colores de la web | Siempre |

La **página de inicio** tiene:

- Una bienvenida con accesos rápidos: **Ver recetas** y, si no has iniciado sesión, **Crear una cuenta** y **Ya tengo cuenta** (con sesión, **Nueva receta**).
- Las **tres últimas recetas** publicadas.
- Una **galería** de fotos que se pasa con las flechas ❮ ❯.
- Una **animación** con los pasos para cocinar una receta.

![Página de inicio](img/guia/inicio.png)

## 2. Registrarse, iniciar y cerrar sesión

Sin cuenta puedes ver y buscar recetas. Para **crear, editar o eliminar** recetas tienes que iniciar sesión.

### Crear una cuenta

1. Pulsa **Registrarse** en el menú.
2. Rellena el formulario:
   - **Nombre de usuario:** entre 3 y 50 caracteres.
   - **Email:** un correo válido.
   - **Contraseña:** al menos 8 caracteres.
   - **Repite la contraseña:** tiene que ser igual a la anterior.
3. Pulsa **Registrarme**.

Si algún dato no es correcto, o el nombre de usuario o el email ya están en uso, verás el error encima del formulario. Si todo va bien, te lleva a la página de inicio de sesión con el aviso *«Cuenta creada. Ya puedes iniciar sesión.»*

![Formulario de registro](img/guia/registro.png)

### Iniciar sesión

1. Pulsa **Iniciar sesión** en el menú.
2. Escribe tu nombre de usuario y tu contraseña.
3. Pulsa **Entrar**.

Al entrar te lleva al listado de recetas con el aviso *«Hola, tu nombre. Has iniciado sesión.»* y en el menú aparece *«Hola, tu nombre»*. Si el usuario o la contraseña no son correctos, verás el mensaje *«Usuario o contraseña incorrectos»*: por seguridad no se dice cuál de los dos falla.

![Iniciar sesión](img/guia/login.png)

### Cerrar sesión

Pulsa **Cerrar sesión** en el menú. Vuelves a la página de inicio de sesión con el aviso *«Has cerrado sesión.»*

## 3. Consultar y filtrar recetas

Pulsa **Recetas** en el menú. Cada receta aparece en una tarjeta con su foto, su descripción, la categoría, el tiempo de preparación y su autor. Pulsa el título para ver la receta completa.

Arriba tienes los **filtros**. Puedes usar uno o varios a la vez:

| Filtro | Qué busca |
| ------ | --------- |
| **Buscar en el título** | Recetas cuyo título contiene lo que escribas. Ej.: «tortilla» |
| **Categoría** | Solo las recetas de esa categoría |
| **Ingrediente** | Recetas que llevan un ingrediente que contiene lo que escribas. Ej.: «huevo» |

Al escribir en el título o en el ingrediente, el navegador te **sugiere** los que ya existen. Pulsa **Buscar** para ver los resultados y **Quitar filtros** para volver a ver todas. Si ninguna receta coincide, aparece el aviso y el botón **Ver todas las recetas**.

Con los botones **Cuadrícula** y **Lista** eliges cómo ver las recetas: en tarjetas (varias por fila) o una debajo de otra.

![Listado de recetas con los filtros](img/guia/listado.png)

## 4. Ver una receta

En la página de una receta encontrarás:

- La **descripción**, la categoría, el autor y el tiempo de preparación.
- La **foto** de la receta y, si la tiene, un **vídeo** o un **audio** con sus controles para reproducirlos.
- Los **ingredientes** con su cantidad y unidad.
- La **elaboración**, paso a paso.

Además tiene dos herramientas:

- **Calculadora de raciones.** Las cantidades están pensadas para 4 personas. Cambia el número en *«Cantidades para … personas»* (de 1 a 20) y todas las cantidades se recalculan solas.
- **Temporizador de cocina.** Empieza con el tiempo de la receta. Pulsa el dibujo (**Empezar**) para ponerlo en marcha; mientras corre, el anillo se va vaciando. Púlsalo otra vez para **Pausar** y de nuevo para **Seguir**. Al llegar a 0:00 pone *«¡Listo!»* y el dibujo vibra. **Reiniciar** vuelve al tiempo inicial.

Si la receta es tuya, verás también los botones **Editar receta** y **Eliminar receta** (ver el [apartado 6](#6-editar-y-eliminar-tus-recetas)).

![Página de una receta](img/guia/receta.png)

## 5. Crear una receta

Necesitas haber iniciado sesión. Pulsa **Nueva receta** en el menú. El formulario tiene tres partes; los campos con * son obligatorios.

**1. Datos de la receta**

- **Nombre de la receta** (hasta 150 caracteres).
- **Descripción**: un resumen corto que saldrá en la tarjeta del listado (hasta 255 caracteres).
- **Tiempo de preparación** en minutos (entre 1 y 1440).
- **Categoría**: elígela en la lista.

**2. Ingredientes**

- Cada fila es un ingrediente: escribe el **nombre**, la **cantidad** (usa punto para los decimales, por ejemplo `0.5`) y elige la **unidad** (g, kg, ml, l, ud, cucharada o cucharadita).
- Al escribir el nombre, el navegador sugiere los ingredientes que ya existen. Si no está en la lista, escríbelo igualmente y se añadirá.
- Pulsa **+ Añadir ingrediente** para tener otra fila (hasta 20) y **Quitar** para borrar una. La primera fila siempre se queda, porque la receta necesita al menos un ingrediente.
- No puedes poner el mismo ingrediente dos veces.

**3. Preparación**

- Escribe los pasos en orden.

Pulsa **Guardar receta**. Si falta algo o hay un dato incorrecto, verás qué hay que corregir y la receta no se guarda. Si todo está bien, te lleva a la página de la receta que acabas de crear con el aviso *«La receta … se ha creado correctamente.»*

![Formulario para crear una receta](img/guia/nueva-receta.png)

## 6. Editar y eliminar tus recetas

Solo puedes editar o eliminar **tus propias recetas**. En las de otros usuarios no aparecen los botones.

### Mis recetas

Pulsa **Mis recetas** en el menú para ver solo las que has publicado tú. Cada tarjeta tiene los botones **Editar** y **Eliminar**. Si todavía no tienes ninguna, verás un enlace para crear la primera.

![Mis recetas](img/guia/mis-recetas.png)

### Editar una receta

1. Pulsa **Editar** en *Mis recetas* o **Editar receta** en la página de la receta.
2. El formulario se abre con los datos actuales. Cambia lo que necesites: puedes añadir o quitar ingredientes igual que al crearla.
3. Pulsa **Guardar cambios**, o **Cancelar** para salir sin cambiar nada.

Al guardar vuelves a la página desde la que entraste (la receta o *Mis recetas*) con el aviso *«La receta … se ha actualizado.»*

### Eliminar una receta

1. Pulsa **Eliminar** en *Mis recetas* o **Eliminar receta** en la página de la receta.
2. Confirma en el aviso del navegador. **No se puede deshacer:** se borra la receta con todos sus ingredientes.

Después vuelves al listado (o a *Mis recetas*) con el aviso *«La receta se ha eliminado correctamente.»*

## 7. Categorías e ingredientes

Las categorías y los ingredientes no tienen una página propia: se usan desde las recetas.

### Categorías

- **Al crear o editar una receta**, eliges su categoría en la lista **Categoría** del formulario. Cada receta tiene una sola categoría.
- **En el listado de recetas**, el filtro **Categoría** muestra solo las recetas de la que elijas. Con **Todas las categorías** vuelves a verlas todas.
- La categoría de cada receta aparece en su tarjeta y en su página.

### Ingredientes

- **Al crear o editar una receta**, escribes sus ingredientes en el apartado **2. Ingredientes** del formulario (ver el [apartado 5](#5-crear-una-receta)).
- Mientras escribes el nombre, el navegador te sugiere los ingredientes que ya existen. Si escribes uno nuevo, se añade solo al guardar la receta y a partir de entonces también aparece en las sugerencias.
- **En el listado de recetas**, el filtro **Ingrediente** muestra las recetas que llevan ese ingrediente.

## 8. Preferencias: modo oscuro, vista del listado y cookies

### Modo oscuro

Pulsa **🌙 Modo oscuro** en el menú para cambiar a colores oscuros, más cómodos de noche. Para volver, pulsa **☀️ Modo claro**. El tema se mantiene mientras navegas por la web.

![Página en modo oscuro](img/guia/modo-oscuro.png)

### Cookies

La primera vez que entras aparece un aviso de cookies abajo a la izquierda:

- **Aceptar todas:** la web recuerda tus preferencias (modo oscuro y vista del listado) aunque cierres el navegador.
- **Solo las necesarias:** solo se guardan las cookies imprescindibles para que funcione (la sesión). El modo oscuro se mantiene mientras navegas, pero al cerrar el navegador vuelve al modo claro.
- **Configurar:** eliges qué tipo de cookies aceptas y ves para qué sirve cada una.

Puedes cambiar tu elección cuando quieras con **Configurar cookies**, al final de cada página.

![Aviso de cookies](img/guia/cookies.png)