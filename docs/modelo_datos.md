# Modelo de datos
 
La base de datos del Recetario se llama recetario y usa MySQL/MariaDB con el juego de caracteres utf8mb4 (admite tildes, eñes y emojis). Tiene cinco tablas relacionadas entre sí. El script que la crea con datos de prueba está en [sql/schema.sql](sql/schema.sql).
 
![Diagrama del modelo de datos](img/modelo-datos.png)
 
 
## Tablas
 
### usuarios
 
Personas que pueden registrarse e iniciar sesión. Cada receta tiene un autor de esta tabla.
 
| Campo            | Tipo         | Restricciones               | Descripción                                           |
| ---------------- | ------------ | --------------------------- | ----------------------------------------------------- |
| id_usuario     | INT          | PK, AUTO_INCREMENT          | Identificador del usuario                             |
| nombre_usuario | VARCHAR(50)  | NOT NULL, UNIQUE            | Nombre con el que inicia sesión. No se puede repetir  |
| email          | VARCHAR(100) | NOT NULL, UNIQUE            | Correo. No se puede repetir                           |
| contrasena     | VARCHAR(255) | NOT NULL                    | Contraseña cifrada con password_hash(), nunca en claro |
| rol | ENUM('usuario', 'admin') | NOT NULL, DEFAULT 'usuario' | Tipo de cuenta. Todas las cuentas nuevas son 'usuario' |
| fecha_registro | TIMESTAMP    | DEFAULT CURRENT_TIMESTAMP   | Fecha de alta, se pone sola                           |
 
### categorias
 
Tipos de receta (Principales, Postres, Entrantes...).
 
| Campo          | Tipo        | Restricciones      | Descripción                                    |
| -------------- | ----------- | ------------------ | ---------------------------------------------- |
| id_categoria | INT         | PK, AUTO_INCREMENT | Identificador de la categoría                  |
| nombre       | VARCHAR(50) | NOT NULL, UNIQUE   | Nombre de la categoría. No se puede repetir    |
 
### recetas
 
Es la entidad principal de la aplicación.
 
| Campo            | Tipo         | Restricciones                | Descripción                                                        |
| ---------------- | ------------ | ---------------------------- | ------------------------------------------------------------------ |
| id_receta      | INT          | PK, AUTO_INCREMENT           | Identificador de la receta                                         |
| titulo         | VARCHAR(150) | NOT NULL                     | Nombre de la receta                                                |
| descripcion    | VARCHAR(255) | NOT NULL                     | Resumen corto que sale en las tarjetas del listado                 |
| instrucciones  | TEXT         | NOT NULL                     | Pasos de elaboración                                               |
| tiempo_minutos | INT          | NOT NULL, CHECK (> 0)        | Tiempo de preparación. Tiene que ser mayor que 0                   |
| imagen         | VARCHAR(255) | DEFAULT NULL                 | Ruta de la foto. Puede quedar vacía                                |
| video          | VARCHAR(255) | DEFAULT NULL                 | Ruta del vídeo *sin extensión*: receta.php añade .webm y .mp4 |
| audio          | VARCHAR(255) | DEFAULT NULL                 | Ruta del audio *sin extensión*: receta.php añade .ogg y .mp3  |
| id_categoria   | INT          | NOT NULL, FK → categorias  | Categoría de la receta                                             |
| id_usuario     | INT          | NOT NULL, FK → usuarios    | Autor de la receta                                                 |
| fecha_creacion | TIMESTAMP    | DEFAULT CURRENT_TIMESTAMP    | Fecha de publicación. Se usa para ordenar de más nueva a más antigua |
 
### ingredientes
 
Catálogo de ingredientes. Cada ingrediente se guarda una sola vez y lo reutilizan todas las recetas que lo llevan.
 
| Campo            | Tipo         | Restricciones      | Descripción                                   |
| ---------------- | ------------ | ------------------ | --------------------------------------------- |
| id_ingrediente | INT          | PK, AUTO_INCREMENT | Identificador del ingrediente                 |
| nombre         | VARCHAR(100) | NOT NULL, UNIQUE   | Nombre del ingrediente. No se puede repetir   |
 
### receta_ingrediente
 
Tabla intermedia que une recetas e ingredientes, con la cantidad y la unidad de cada ingrediente en cada receta.
 
| Campo            | Tipo         | Restricciones                    | Descripción                                    |
| ---------------- | ------------ | -------------------------------- | ---------------------------------------------- |
| id_receta      | INT          | PK, FK → recetas               | Receta                                         |
| id_ingrediente | INT          | PK, FK → ingredientes          | Ingrediente                                    |
| cantidad       | DECIMAL(8,2) | NOT NULL, CHECK (> 0)            | Cantidad, con hasta 2 decimales                |
| unidad         | ENUM         | NOT NULL, DEFAULT 'g'          | g, kg, ml, l, ud, cucharada o cucharadita |
 
La clave primaria es *compuesta*: (id_receta, id_ingrediente). Así un mismo ingrediente no puede aparecer dos veces en la misma receta.
 
## Relaciones
 
| Relación                              | Tipo | Clave foránea                         | Al borrar el «1»                  |
| ------------------------------------- | ---- | ------------------------------------- | --------------------------------- |
| Un usuario escribe muchas recetas     | 1:N  | recetas.id_usuario                  | *RESTRICT*: no se puede borrar un usuario que tenga recetas |
| Una categoría agrupa muchas recetas   | 1:N  | recetas.id_categoria                | *RESTRICT*: no se puede borrar una categoría que tenga recetas |
| Una receta tiene muchos ingredientes  | 1:N  | receta_ingrediente.id_receta        | *CASCADE*: al borrar la receta se borran sus filas de ingredientes |
| Un ingrediente está en muchas recetas | 1:N  | receta_ingrediente.id_ingrediente   | *RESTRICT*: no se puede borrar un ingrediente que use alguna receta |
 
Las dos últimas juntas forman una relación *N:M* entre recetas e ingredientes, resuelta con la tabla intermedia receta_ingrediente.
 
## Decisiones de diseño
 
- *Tabla intermedia para los ingredientes.* Una receta lleva muchos ingredientes y un ingrediente aparece en muchas recetas (N:M). En SQL eso no se puede guardar con una sola clave foránea, así que se usa una tabla intermedia. La cantidad y la unidad van en esa tabla porque «200 g de harina» no es una propiedad de la harina, sino de la harina en esa receta.
- *Ingredientes en un catálogo aparte.* Así «Huevo» se guarda una vez y no se escribe distinto en cada receta. Esto permite buscar recetas por ingrediente en el listado.
- *CASCADE solo en receta_ingrediente.* Las filas de ingredientes de una receta no tienen sentido sin la receta, así que se borran con ella. En el resto se usa RESTRICT para no perder datos sin querer.
- *UNIQUE en los nombres.* Evita usuarios, emails, categorías o ingredientes repetidos.
- *CHECK en tiempo y cantidad.* La base de datos no acepta tiempos ni cantidades de 0 o negativos, aunque fallara la validación del formulario.
- *Contraseñas cifradas.* contrasena guarda el resultado de password_hash() (por eso mide 255) y el login la comprueba con password_verify().
- *Imagen, vídeo y audio opcionales.* Son DEFAULT NULL porque no todas las recetas tienen multimedia.
## Datos de prueba
 
El script crea datos ficticios para probar la aplicación:
 
- 2 usuarios: ana y luis. La contraseña de los dos es Recetario1234.
- 3 categorías: Principales, Postres y Entrantes.
- 3 recetas: Tortilla de patatas, Bizcocho y Gazpacho.
- 10 ingredientes y sus cantidades en cada receta.
## Cómo importarla
 
En phpMyAdmin, pestaña *Importar, se carga docs/sql/schema.sql. Si la base recetario ya existía con tablas antiguas, antes hay que borrarla (Operaciones → Eliminar la base de datos*): el script usa CREATE TABLE IF NOT EXISTS y no cambia las tablas que ya existen.