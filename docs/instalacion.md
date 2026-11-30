# Instalación del Recetario

Pasos para instalar el proyecto en un ordenador con Windows y ejecutarlo en Apache con XAMPP.

## 1. Requisitos y versiones utilizadas

| Programa | Versión utilizada | Para qué sirve |
|---|---|---|
| XAMPP | 8.2.x | Paquete que instala Apache, PHP y MariaDB juntos |
| Apache | 2.4 (incluido en XAMPP) | Servidor web |
| PHP | 8.2 (incluido en XAMPP) | Lógica del servidor. Necesita la extensión `pdo_mysql`, que XAMPP trae activada |
| MariaDB | 10.4 (incluido en XAMPP) | Base de datos, compatible con MySQL |
| phpMyAdmin | Incluido en XAMPP | Importar la base de datos desde el navegador |
| Git | Cualquier versión reciente | Descargar el repositorio |
| Navegador | Chrome o Firefox actualizados | Usar la aplicación |


También hace falta **conexión a internet** mientras se usa la web: Bootstrap, las fuentes de Google y el aviso de cookies se cargan desde internet (CDN).

## 2. Instalar y ejecutar en Apache con XAMPP

1. Descarga XAMPP desde la página oficial, [apachefriends.org](https://www.apachefriends.org/es/), e instálalo en la ruta por defecto, `C:\xampp`.
2. Abre el **XAMPP Control Panel** y pulsa **Start** en **Apache** y en **MySQL**. Los dos tienen que quedar en verde.
3. Abre una terminal en la carpeta `C:\xampp\htdocs` y descarga el proyecto:

   ```bash
   git clone https://github.com/Pablobc1208/Recetario.git
   ```

   Se crea la carpeta `C:\xampp\htdocs\Recetario`. También puedes descargar el ZIP desde GitHub (**Code → Download ZIP**) y descomprimirlo ahí con el nombre `Recetario`.

## 3. Importar `docs/sql/schema.sql` desde una base de datos vacía

El script crea él mismo la base de datos `recetario`, sus 5 tablas y unos datos de prueba. **No hace falta crear la base de datos antes.**

1. Entra en phpMyAdmin: <http://localhost/phpmyadmin>.
2. Si ya existe una base de datos `recetario` de una instalación anterior, bórrala primero: selecciónala, ve a **Operaciones** y pulsa **Borrar la base de datos**. Si no la borras, al importar darán error los datos de prueba repetidos.
3. Sin seleccionar ninguna base de datos, ve a la pestaña **Importar**.
4. En **Archivo a importar** elige `C:\xampp\htdocs\Recetario\docs\sql\schema.sql`. Deja el juego de caracteres en **utf-8**.
5. Pulsa **Importar** (o **Continuar**, según la versión) al final de la página.
6. A la izquierda debe aparecer la base de datos `recetario` con las tablas `categorias`, `ingredientes`, `receta_ingrediente`, `recetas` y `usuarios`.


## 4. Crear la configuración local a partir del archivo de ejemplo

Los datos de conexión a la base de datos van en el archivo `PHP/config.php`. Ese archivo **no está en el repositorio** (lo ignora `.gitignore`), porque cada persona tiene sus propios datos de acceso. Cada uno lo crea en su ordenador:

1. Pide al equipo el archivo de ejemplo de la configuración y cópialo en la carpeta `PHP/` con el nombre `config.php`.
2. Ábrelo y rellena tus datos de MariaDB en las tres constantes que usa `PHP/conexion.php`:
   - `DB_DSN`: el servidor (en local, `localhost`), el nombre de la base de datos (`recetario`) y el juego de caracteres (`utf8mb4`).
   - `DB_USER`: tu usuario de MariaDB.
   - `DB_PASS`: tu contraseña de MariaDB.
3. Guarda el archivo. **No lo subas nunca al repositorio** ni copies su contenido en la documentación.

`PHP/conexion.php` lee este archivo y se conecta a la base de datos con PDO. Si falta o tiene datos incorrectos, la web muestra «Error de conexión al servidor.».

<!-- Aquí va la sección «Usuarios de prueba» (#15), que ya está hecha. -->

## 5. URL local de acceso y cómo verificar que funciona

Con Apache y MySQL encendidos, abre en el navegador:

**<http://localhost/Recetario/PHP/index.php>**

Si has puesto la carpeta con otro nombre, cambia `Recetario` en la dirección.

Para comprobar que todo funciona:

1. La página de inicio carga y en **Últimas recetas** salen *Gazpacho*, *Bizcocho* y *Tortilla de patatas*. Así sabemos que la conexión a la base de datos va bien.
2. En **Ver recetas**, el listado muestra las 3 recetas y los filtros funcionan.
3. Al abrir *Tortilla de patatas* se ven sus ingredientes y su vídeo.
4. Se puede iniciar sesión con un usuario de prueba y crear una receta nueva.

### Si algo falla

| Lo que ves | Causa probable | Solución |
|---|---|---|
| `Error de conexión al servidor.` | MySQL está apagado o los datos de `config.php` no son correctos | Enciende MySQL en XAMPP y revisa usuario, contraseña y nombre de la base de datos |
| `Failed opening required ... config.php` | No existe `PHP/config.php` | Créalo como se explica en el paso 4 |
| `Not Found` (404) | La carpeta no está en `htdocs` o tiene otro nombre | Comprueba la ruta `C:\xampp\htdocs\Recetario` y la URL |
| Apache no arranca | El puerto 80 lo usa otro programa | Cierra ese programa o cambia el puerto de Apache en XAMPP (**Config → httpd.conf**) |
| La página se ve sin estilos | No hay conexión a internet | Bootstrap se carga desde internet: conéctate y recarga |

## 6. Prueba desde una copia limpia del repositorio

Para comprobar que estas instrucciones están completas, se hizo una instalación desde cero siguiendo solo este documento:

1. Se clonó el repositorio en una carpeta nueva: `C:\xampp\htdocs\Recetario-prueba`.
2. Se borró la base de datos `recetario` y se volvió a importar `schema.sql`.
3. Se creó `config.php` siguiendo el paso 4.
4. Se abrió <http://localhost/Recetario-prueba/PHP/index.php> y se hicieron las comprobaciones del paso 5.
