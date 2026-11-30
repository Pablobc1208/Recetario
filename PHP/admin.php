<?php
// Panel de administración (#56).
// No se abre directamente: se entra por http://localhost/Recetario/PHP/index.php/adminrapa
// index.php reconoce la ruta /adminrapa, pone $desdeIndex = true y hace require de este archivo.
if (!isset($desdeIndex)) {
    header('Location: index.php/adminrapa');
    exit;
}

session_start();
require_once __DIR__ . '/conexion.php';
/** @var PDO $pdo */

// OJO con las rutas: el navegador cree que estamos en la carpeta «index.php/».
// Para el HTML, header.php pone <base href="../"> y los enlaces relativos funcionan como siempre.
// En las redirecciones, «adminrapa» vuelve a esta misma página.

// El admin tiene su propia sesión ($_SESSION['id_admin']), separada de la de los usuarios
// ($_SESSION['id_usuario']). Solo se consigue con el formulario de esta página:
// login.php no deja entrar a las cuentas de administrador.
$accion = is_string($_POST['accion'] ?? null) ? $_POST['accion'] : '';
$erroresLogin = [];
$nombreUsuario = '';

// 1. Cerrar la sesión de administrador.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $accion === 'salir') {
    unset($_SESSION['id_admin'], $_SESSION['admin']);
    $_SESSION['mensaje'] = ['tipo' => 'exito', 'texto' => 'Has salido del panel de administración.'];
    header('Location: adminrapa');
    exit;
}

// 2. Entrar al panel: mismos usuarios y contraseñas que login.php, pero solo si el rol es admin.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $accion === 'entrar') {
    $nombreUsuario = is_string($_POST['nombre_usuario'] ?? null) ? trim($_POST['nombre_usuario']) : '';
    $contrasena = is_string($_POST['contrasena'] ?? null) ? $_POST['contrasena'] : '';

    if ($nombreUsuario === '' || $contrasena === '') {
        $erroresLogin[] = 'Escribe tu nombre de usuario y tu contraseña.';
    } else {
        try {
            $stmt = $pdo->prepare('SELECT id_usuario, nombre_usuario, contrasena, rol FROM usuarios WHERE nombre_usuario = ?');
            $stmt->execute([$nombreUsuario]);
            $usuario = $stmt->fetch();

            if ($usuario !== false && password_verify($contrasena, $usuario['contrasena']) && $usuario['rol'] === 'admin') {
                session_regenerate_id(true); // nuevo id de sesión al entrar
                $_SESSION['id_admin'] = $usuario['id_usuario'];
                $_SESSION['admin'] = $usuario['nombre_usuario'];
                $_SESSION['mensaje'] = ['tipo' => 'exito', 'texto' => 'Hola, ' . $usuario['nombre_usuario'] . '. Has entrado al panel de administración.'];
                header('Location: adminrapa');
                exit;
            }
            // Mensaje genérico: no se dice si falla el usuario, la contraseña o el rol.
            $erroresLogin[] = 'Usuario o contraseña incorrectos, o la cuenta no es de administrador.';
        } catch (PDOException $e) {
            error_log($e->getMessage()); // el detalle técnico solo va al log del servidor
            $erroresLogin[] = 'No se ha podido iniciar sesión. Inténtalo más tarde.';
        }
    }
}

// 3. Si se le ha quitado el rol a un admin con la sesión abierta, se le saca del panel.
if (isset($_SESSION['id_admin'])) {
    try {
        $stmt = $pdo->prepare('SELECT rol FROM usuarios WHERE id_usuario = :id');
        $stmt->bindValue(':id', $_SESSION['id_admin'], PDO::PARAM_INT);
        $stmt->execute();
        $usuarioActual = $stmt->fetch();
    } catch (PDOException $e) {
        error_log($e->getMessage()); // El error real solo se guarda en el log
        $usuarioActual = false;
    }
    if ($usuarioActual === false || $usuarioActual['rol'] !== 'admin') {
        unset($_SESSION['id_admin'], $_SESSION['admin']);
    }
}

// 4. Sin sesión de admin: se muestra el formulario de acceso y se termina aquí.
if (!isset($_SESSION['id_admin'])) {
    $titulo = 'Acceso de administrador';
    $paginaActual = 'admin';
    $baseHref = '../';
    require_once __DIR__ . '/header.php';
    ?>
    <section class="pagina-sesion">
        <h1>Acceso de administrador</h1>

        <?php foreach ($erroresLogin as $error): ?>
            <p class="alert alert-danger" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endforeach; ?>

        <form method="post" action="index.php/adminrapa" class="formulario-sesion">
            <input type="hidden" name="accion" value="entrar">
            <div class="mb-3">
                <label for="nombre_usuario" class="form-label">Nombre de usuario</label>
                <input type="text" id="nombre_usuario" name="nombre_usuario" class="form-control" maxlength="50" required
                    autocomplete="username" value="<?= htmlspecialchars($nombreUsuario, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="mb-3">
                <label for="contrasena" class="form-label">Contraseña</label>
                <input type="password" id="contrasena" name="contrasena" class="form-control" required
                    autocomplete="current-password">
            </div>
            <button type="submit" class="btn btn-danger">Entrar al panel</button>
        </form>
    </section>
    <?php
    require_once __DIR__ . '/footer.php';
    exit;
}

$miId = (int) $_SESSION['id_admin'];
$secciones = ['resumen' => 'Resumen', 'recetas' => 'Recetas', 'usuarios' => 'Usuarios', 'categorias' => 'Categorías'];
$roles = ['usuario', 'admin'];
$nombresTotales = ['recetas' => 'Recetas', 'usuarios' => 'Usuarios', 'categorias' => 'Categorías', 'ingredientes' => 'Ingredientes'];

// 5. Acciones del panel: siempre por POST. Cada formulario manda un campo oculto «accion».
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $nombre = is_string($_POST['nombre'] ?? null) ? trim($_POST['nombre']) : '';
    $volver = 'resumen';
    $mensaje = ['tipo' => 'error', 'texto' => 'No se ha indicado un elemento válido.'];

    try {
        switch ($accion) {
            case 'eliminar_receta':
                $volver = 'recetas';
                if ($id && $id > 0) {
                    // El admin puede borrar cualquier receta (sus ingredientes se borran por el ON DELETE CASCADE).
                    $stmt = $pdo->prepare('DELETE FROM recetas WHERE id_receta = :id');
                    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
                    $stmt->execute();
                    $mensaje = $stmt->rowCount() > 0
                        ? ['tipo' => 'exito', 'texto' => 'Receta eliminada.']
                        : ['tipo' => 'error', 'texto' => 'Esa receta ya no existe.'];
                }
                break;

            case 'cambiar_rol':
                $volver = 'usuarios';
                $rol = is_string($_POST['rol'] ?? null) ? $_POST['rol'] : '';
                if ($id === $miId) {
                    $mensaje = ['tipo' => 'error', 'texto' => 'No puedes cambiar tu propio rol.'];
                } elseif ($id && $id > 0 && in_array($rol, $roles)) {
                    $stmt = $pdo->prepare('UPDATE usuarios SET rol = :rol WHERE id_usuario = :id');
                    $stmt->bindValue(':rol', $rol, PDO::PARAM_STR);
                    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
                    $stmt->execute();
                    $mensaje = ['tipo' => 'exito', 'texto' => 'Rol actualizado.'];
                }
                break;

            case 'eliminar_usuario':
                $volver = 'usuarios';
                if ($id === $miId) {
                    $mensaje = ['tipo' => 'error', 'texto' => 'No puedes eliminar tu propia cuenta desde el panel.'];
                } elseif ($id && $id > 0) {
                    // Transacción: se borran sus recetas y el usuario, o no se borra nada.
                    $pdo->beginTransaction();
                    $stmt = $pdo->prepare('DELETE FROM recetas WHERE id_usuario = :id');
                    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
                    $stmt->execute();
                    $stmt = $pdo->prepare('DELETE FROM usuarios WHERE id_usuario = :id');
                    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
                    $stmt->execute();
                    $borrados = $stmt->rowCount();
                    $pdo->commit();
                    $mensaje = $borrados > 0
                        ? ['tipo' => 'exito', 'texto' => 'Usuario y sus recetas eliminados.']
                        : ['tipo' => 'error', 'texto' => 'Ese usuario ya no existe.'];
                }
                break;

            case 'nueva_categoria':
            case 'renombrar_categoria':
                $volver = 'categorias';
                if ($nombre === '' || strlen($nombre) > 50) {
                    $mensaje = ['tipo' => 'error', 'texto' => 'El nombre de la categoría es obligatorio y tiene como máximo 50 caracteres.'];
                    break;
                }
                // Evitar duplicados (sin contar la propia categoría al renombrar).
                $stmt = $pdo->prepare('SELECT id_categoria FROM categorias WHERE nombre = :nombre AND id_categoria <> :id');
                $stmt->bindValue(':nombre', $nombre, PDO::PARAM_STR);
                $stmt->bindValue(':id', $id ? $id : 0, PDO::PARAM_INT);
                $stmt->execute();
                if ($stmt->fetch() !== false) {
                    $mensaje = ['tipo' => 'error', 'texto' => "Ya existe una categoría llamada «{$nombre}»."];
                } elseif ($accion === 'nueva_categoria') {
                    $stmt = $pdo->prepare('INSERT INTO categorias (nombre) VALUES (:nombre)');
                    $stmt->bindValue(':nombre', $nombre, PDO::PARAM_STR);
                    $stmt->execute();
                    $mensaje = ['tipo' => 'exito', 'texto' => "Categoría «{$nombre}» creada."];
                } elseif ($id && $id > 0) {
                    $stmt = $pdo->prepare('UPDATE categorias SET nombre = :nombre WHERE id_categoria = :id');
                    $stmt->bindValue(':nombre', $nombre, PDO::PARAM_STR);
                    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
                    $stmt->execute();
                    $mensaje = ['tipo' => 'exito', 'texto' => "Categoría renombrada a «{$nombre}»."];
                }
                break;

            case 'eliminar_categoria':
                $volver = 'categorias';
                if ($id && $id > 0) {
                    // Una categoría con recetas no se borra (en la BBDD es ON DELETE RESTRICT).
                    $stmt = $pdo->prepare('SELECT COUNT(*) AS total FROM recetas WHERE id_categoria = :id');
                    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
                    $stmt->execute();
                    if ($stmt->fetch()['total'] > 0) {
                        $mensaje = ['tipo' => 'error', 'texto' => 'No se puede eliminar una categoría que tiene recetas.'];
                    } else {
                        $stmt = $pdo->prepare('DELETE FROM categorias WHERE id_categoria = :id');
                        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
                        $stmt->execute();
                        $mensaje = ['tipo' => 'exito', 'texto' => 'Categoría eliminada.'];
                    }
                }
                break;

            default:
                $mensaje = ['tipo' => 'error', 'texto' => 'Acción no reconocida.'];
        }
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack(); // si algo falla a mitad, se deshace todo
        }
        error_log($e->getMessage()); // El error real solo se guarda en el log
        $mensaje = ['tipo' => 'error', 'texto' => 'No se ha podido completar la acción. Inténtalo más tarde.'];
    }

    // Patrón POST-redirección-GET: al recargar la página no se repite la acción.
    $_SESSION['mensaje'] = $mensaje;
    header('Location: adminrapa?seccion=' . $volver);
    exit;
}

// 6. Sección que se muestra (por GET). Si no es una de la lista, el resumen.
// trim() quita espacios o saltos de línea que se hayan colado en el enlace.
$seccion = is_string($_GET['seccion'] ?? null) ? trim($_GET['seccion']) : 'resumen';
if (!array_key_exists($seccion, $secciones)) {
    $seccion = 'resumen';
}

// 7. Datos de la sección.
$totales = [];
$filas = [];
$error = '';
try {
    switch ($seccion) {
        case 'recetas':
            $stmt = $pdo->prepare('SELECT r.id_receta, r.titulo, r.fecha_creacion,
                                          c.nombre AS categoria, u.nombre_usuario AS autor
                                   FROM recetas r
                                   JOIN categorias c ON c.id_categoria = r.id_categoria
                                   JOIN usuarios u ON u.id_usuario = r.id_usuario
                                   ORDER BY r.fecha_creacion DESC, r.id_receta DESC');
            break;
        case 'usuarios':
            $stmt = $pdo->prepare('SELECT u.id_usuario, u.nombre_usuario, u.email, u.rol, u.fecha_registro,
                                          COUNT(r.id_receta) AS recetas
                                   FROM usuarios u
                                   LEFT JOIN recetas r ON r.id_usuario = u.id_usuario
                                   GROUP BY u.id_usuario, u.nombre_usuario, u.email, u.rol, u.fecha_registro
                                   ORDER BY u.nombre_usuario');
            break;
        case 'categorias':
            $stmt = $pdo->prepare('SELECT c.id_categoria, c.nombre, COUNT(r.id_receta) AS recetas
                                   FROM categorias c
                                   LEFT JOIN recetas r ON r.id_categoria = c.id_categoria
                                   GROUP BY c.id_categoria, c.nombre
                                   ORDER BY c.nombre');
            break;
        default:
            // Resumen: cuántas filas hay en cada tabla.
            $stmt = $pdo->prepare('SELECT (SELECT COUNT(*) FROM recetas) AS recetas,
                                          (SELECT COUNT(*) FROM usuarios) AS usuarios,
                                          (SELECT COUNT(*) FROM categorias) AS categorias,
                                          (SELECT COUNT(*) FROM ingredientes) AS ingredientes');
    }
    $stmt->execute();
    if ($seccion === 'resumen') {
        $totales = $stmt->fetch();
    } else {
        $filas = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    error_log($e->getMessage()); // El error real solo se guarda en el log
    $error = 'No se han podido cargar los datos. Inténtalo más tarde.';
}

// Variables de header.php: título, enlace activo y <base> para las rutas relativas.
$titulo = 'Panel de administración';
$paginaActual = 'admin';
$baseHref = '../';
require_once __DIR__ . '/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="mb-0">Panel de administración</h1>
    <!-- Salir solo cierra la sesión de admin -->
    <form action="index.php/adminrapa" method="POST">
        <input type="hidden" name="accion" value="salir">
        <button type="submit" class="btn btn-outline-secondary">Salir del panel
            (<?= htmlspecialchars($_SESSION['admin'], ENT_QUOTES, 'UTF-8') ?>)</button>
    </form>
</div>

<!-- Pestañas: cada una es un enlace con ?seccion= (no hace falta JavaScript) -->
<div class="pestanas-admin">
    <ul class="nav nav-tabs mb-4">
        <?php foreach ($secciones as $clave => $texto): ?>
            <?php
            // El enlace se monta aquí en una sola cadena para que el formateador
            // del editor no meta saltos de línea dentro del href.
            $enlace = 'index.php/adminrapa?seccion=' . $clave;
            ?>
            <li class="nav-item">
                <a class="nav-link <?= $clave === $seccion ? 'active' : '' ?>" <?= $clave === $seccion ? 'aria-current="page"' : '' ?>
                    href="<?= $enlace ?>"><?= $texto ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>

<?php if ($error): ?>
    <p class="alert alert-danger" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>

<?php elseif ($seccion === 'resumen'): ?>
    <!-- Resumen: una tarjeta por tabla -->
    <div class="row g-4">
        <?php foreach ($totales as $tabla => $total): ?>
            <div class="col-6 col-lg-3">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <p class="display-6 mb-0"><?= (int) $total ?></p>
                        <p class="card-text"><?= $nombresTotales[$tabla] ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

<?php elseif ($seccion === 'recetas'): ?>
    <h2 class="h4">Todas las recetas (<?= count($filas) ?>)</h2>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th scope="col">Título</th>
                    <th scope="col">Categoría</th>
                    <th scope="col">Autor</th>
                    <th scope="col">Fecha</th>
                    <th scope="col">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($filas as $fila): ?>
                    <tr>
                        <td><a href="receta.php?id=<?= (int) $fila['id_receta'] ?>"><?= htmlspecialchars($fila['titulo'], ENT_QUOTES, 'UTF-8') ?></a></td>
                        <td><?= htmlspecialchars($fila['categoria'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($fila['autor'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= date('d/m/Y', strtotime($fila['fecha_creacion'])) ?></td>
                        <td>
                            <form class="confirmar-receta" action="index.php/adminrapa" method="POST">
                                <input type="hidden" name="accion" value="eliminar_receta">
                                <input type="hidden" name="id" value="<?= (int) $fila['id_receta'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

<?php elseif ($seccion === 'usuarios'): ?>
    <h2 class="h4">Usuarios (<?= count($filas) ?>)</h2>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th scope="col">Usuario</th>
                    <th scope="col">Email</th>
                    <th scope="col">Recetas</th>
                    <th scope="col">Rol</th>
                    <th scope="col">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($filas as $fila): ?>
                    <tr>
                        <td><?= htmlspecialchars($fila['nombre_usuario'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($fila['email'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= (int) $fila['recetas'] ?></td>
                        <?php if ((int) $fila['id_usuario'] === $miId): ?>
                            <!-- Tu propia cuenta: no puedes quitarte el rol ni borrarte -->
                            <td><span class="badge text-bg-danger">admin</span> (tú)</td>
                            <td>—</td>
                        <?php else: ?>
                            <td>
                                <form class="d-flex gap-2 align-items-center" action="index.php/adminrapa" method="POST">
                                    <input type="hidden" name="accion" value="cambiar_rol">
                                    <input type="hidden" name="id" value="<?= (int) $fila['id_usuario'] ?>">
                                    <label class="visually-hidden" for="rol-<?= (int) $fila['id_usuario'] ?>">Rol</label>
                                    <select class="form-select form-select-sm" id="rol-<?= (int) $fila['id_usuario'] ?>" name="rol">
                                        <?php foreach ($roles as $rol): ?>
                                            <option value="<?= $rol ?>" <?= $rol === $fila['rol'] ? 'selected' : '' ?>><?= $rol ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-outline-primary">Guardar</button>
                                </form>
                            </td>
                            <td>
                                <form class="confirmar-usuario" action="index.php/adminrapa" method="POST">
                                    <input type="hidden" name="accion" value="eliminar_usuario">
                                    <input type="hidden" name="id" value="<?= (int) $fila['id_usuario'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

<?php else: ?>
    <h2 class="h4">Categorías (<?= count($filas) ?>)</h2>

    <!-- Añadir categoría -->
    <form class="row g-2 mb-4" action="index.php/adminrapa" method="POST">
        <input type="hidden" name="accion" value="nueva_categoria">
        <div class="col-12 col-md-6">
            <label class="visually-hidden" for="nueva-categoria">Nombre de la nueva categoría</label>
            <input type="text" class="form-control" id="nueva-categoria" name="nombre" maxlength="50" required
                placeholder="Nueva categoría">
        </div>
        <div class="col-12 col-md-auto">
            <button type="submit" class="btn btn-primary">Añadir</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th scope="col">Nombre</th>
                    <th scope="col">Recetas</th>
                    <th scope="col">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($filas as $fila): ?>
                    <tr>
                        <td>
                            <!-- Renombrar: el propio nombre es un campo editable -->
                            <form class="d-flex gap-2 align-items-center" action="index.php/adminrapa" method="POST">
                                <input type="hidden" name="accion" value="renombrar_categoria">
                                <input type="hidden" name="id" value="<?= (int) $fila['id_categoria'] ?>">
                                <label class="visually-hidden" for="categoria-<?= (int) $fila['id_categoria'] ?>">Nombre</label>
                                <input type="text" class="form-control form-control-sm" id="categoria-<?= (int) $fila['id_categoria'] ?>"
                                    name="nombre" maxlength="50" required
                                    value="<?= htmlspecialchars($fila['nombre'], ENT_QUOTES, 'UTF-8') ?>">
                                <button type="submit" class="btn btn-sm btn-outline-primary">Renombrar</button>
                            </form>
                        </td>
                        <td><?= (int) $fila['recetas'] ?></td>
                        <td>
                            <?php if ((int) $fila['recetas'] === 0): ?>
                                <form class="confirmar-categoria" action="index.php/adminrapa" method="POST">
                                    <input type="hidden" name="accion" value="eliminar_categoria">
                                    <input type="hidden" name="id" value="<?= (int) $fila['id_categoria'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                </form>
                            <?php else: ?>
                                <!-- Con recetas no se puede borrar (ON DELETE RESTRICT) -->
                                <span class="text-body-secondary">Tiene recetas</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<!-- Confirmación antes de borrar (JavaScript separado del PHP) -->
<script src="../JS/admin.js"></script>

<?php require_once __DIR__ . '/footer.php'; ?>
