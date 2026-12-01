<?php
// Cabecera común de todas las páginas.
// Antes de incluirla, cada página puede definir $titulo y $paginaActual.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$titulo = $titulo ?? 'Recetario';
$paginaActual = $paginaActual ?? '';

// Se lee la cookie aquí, en el servidor, para que la página llegue ya pintada con el tema correcto y no haya un parpadeo al cargar
$temaOscuro = ($_COOKIE['tema'] ?? '') === 'oscuro';
?>
<!DOCTYPE html>
<!-- data-bs-theme="dark" activa el modo oscuro de Bootstrap y el nuestro (CSS/dark.css).
     cc--darkmode pone también en oscuro el banner de cookies. -->
<html lang="es" data-bs-theme="<?= $temaOscuro ? 'dark' : 'light' ?>" <?= $temaOscuro ? ' class="cc--darkmode"' : '' ?>>

<head>
    <meta charset="UTF-8">
    <?php if (isset($baseHref)): ?>
        <!-- Panel admin (#56): la URL es index.php/adminrapa, así que el navegador cree que está
             en la carpeta «index.php/». <base> hace que las rutas relativas partan de PHP/. -->
        <base href="<?= $baseHref ?>">
    <?php endif; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titulo) ?> | Recetario</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Lora:wght@600;700&family=Open+Sans:wght@400;600&display=swap">
    <!-- Estilos del gestor de cookies (Vanilla Cookie Consent) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/vanilla-cookieconsent@3.1.0/dist/cookieconsent.css">
    <link rel="stylesheet" href="../CSS/style.css">
    <!-- Modo oscuro (#23): va después de style.css para poder cambiar sus colores -->
    <link rel="stylesheet" href="../CSS/dark.css">
</head>

<body>
    <header class="cabecera">
        <?php include __DIR__ . '/nav.php'; ?>
    </header>
    <main class="container contenido">
        <?php include __DIR__ . '/mensajes.php'; ?>