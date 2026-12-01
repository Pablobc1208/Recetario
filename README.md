# Recetario colaborativo

[![CI](https://github.com/Pablobc1208/Recetario/actions/workflows/ci.yml/badge.svg?branch=dev)](https://github.com/Pablobc1208/Recetario/actions/workflows/ci.yml)

Aplicación web para guardar, buscar y compartir recetas de cocina. Cualquiera puede consultar las recetas. Para publicar, editar o borrar las tuyas hace falta una cuenta.

Es el proyecto del primer trimestre del ciclo de DAW, hecho entre los módulos de **Desarrollo Web en Entorno Cliente (DWC)**, **Desarrollo Web en Entorno Servidor (DWS)** y **Diseño de Interfaces Web (DIW)**.

## Qué se puede hacer

- **Consultar recetas** en cuadrícula o en lista, y filtrarlas por título, categoría o ingrediente.
- **Ver el detalle** de cada receta: foto, ingredientes, elaboración y un vídeo o audio.
- **Calcular las raciones**: al cambiar el número de personas se recalculan las cantidades.
- **Usar el temporizador** de cocina animado en SVG.
- **Registrarse e iniciar sesión** para crear recetas y para editar o eliminar las propias desde «Mis recetas».
- **Activar el modo oscuro** y elegir qué cookies aceptar. La vista del listado y el tema se recuerdan con cookies.

## Tecnologías

| Parte         | Tecnología                                                                         |
| ------------- | ---------------------------------------------------------------------------------- |
| Cliente       | HTML5, CSS3, Bootstrap 5.3 y JavaScript (sin frameworks)                           |
| Servidor      | PHP 8 con PDO y sesiones                                                           |
| Base de datos | MySQL / MariaDB                                                                    |
| Servidor web  | Apache (XAMPP)                                                                     |
| Calidad       | GitHub Actions: sintaxis PHP, importación SQL, validación HTML, Stylelint y ESLint |

## Puesta en marcha rápida

1. Clona el repositorio dentro de `htdocs` de XAMPP:
   ```bash
   git clone https://github.com/Pablobc1208/Recetario.git
   ```
2. Arranca Apache y MySQL e importa `docs/sql/schema.sql` en phpMyAdmin. El script crea la base de datos y los datos de prueba.
3. Crea `PHP/config.php` con los datos de conexión (no está en el repositorio).
4. Abre <http://localhost/Recetario/PHP/index.php>.

Los pasos completos están en la [guía de instalación](docs/instalacion.md).

Usuarios de prueba: `ana` y `luis`, los dos con la contraseña `Recetario1234`.

## Estructura del proyecto

```
Recetario/
├── CSS/        hojas de estilo (style.css y dark.css para el modo oscuro)
├── JS/         scripts del cliente (raciones, temporizador, validación, cookies...)
├── PHP/        páginas y lógica del servidor
├── docs/       documentación, script SQL (docs/sql) e imágenes, vídeo y audio (docs/img)
└── .github/    integración continua (GitHub Actions)
```

## Documentación

| Documento                                                                            | Contenido                                                          |
| ------------------------------------------------------------------------------------ | ------------------------------------------------------------------ |
| [Guía de instalación](docs/instalacion.md)                                           | Requisitos, instalación en XAMPP e importación de la base de datos |
| [Guía de uso](docs/guia-uso.md)                                                      | Cómo usar la aplicación, con capturas                              |
| [Memoria técnica](docs/memoria-tecnica.md)                                           | Arquitectura cliente-servidor, tecnologías y decisiones            |
| [Modelo de datos](docs/modelo_datos.md)                                              | Tablas, relaciones y diagrama de la base de datos                  |
| [Documento de diseño](docs/Wireframe-final.md)                                       | Público objetivo, navegación y wireframes                          |
| [Guía de estilo](docs/guia-estilo.md) ([PDF](<docs/Recetario – Guía de estilo.pdf>)) | Colores, tipografía y componentes                                  |
| [Inventario multimedia](docs/inventario.md)                                          | Imágenes, vídeo y audio con sus licencias                          |
| [Temporizador SVG](docs/temporizador-svg.md)                                         | Cómo se hizo la animación del temporizador                         |
| [Depuración del JavaScript](docs/depuracion-js.md)                                   | Errores encontrados con las DevTools y cómo se arreglaron          |
| [Registro de pruebas](docs/registro-pruebas.md)                                      | Pruebas realizadas y resultados                                    |
| [Integración continua](docs/integracion-continua.md)                                 | Qué comprueba GitHub Actions en cada subida                        |
| [Resumen del proyecto (PDF)](docs/Resumen.pdf)                                       | Resumen por asignatura para la presentación                        |
| [Script de la base de datos](docs/sql/schema.sql)                                    | Crea las tablas y los datos de prueba                              |

## Equipo

| Integrante | GitHub                                                     |
| ---------- | ---------------------------------------------------------- |
| Pablo      | [@Pablobc1208](https://github.com/Pablobc1208)             |
| Rubén      | [@rubenco615-glitch](https://github.com/rubenco615-glitch) |
| Álvaro     | [@moronlopezalvaro](https://github.com/moronlopezalvaro)   |
| Abel       | [@abelcm2001-stack](https://github.com/abelcm2001-stack)   |

El trabajo se organizó con issues y un [tablero Kanban](https://github.com/users/Pablobc1208/projects/6).
