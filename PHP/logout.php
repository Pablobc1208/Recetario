<?php
session_start();

// Vacía los datos de la sesión y la destruye.
$_SESSION = [];
session_destroy();

// Borra también la cookie de sesión del navegador.
setcookie(session_name(), '', time() - 3600, '/');

// Sesión nueva y vacía solo para enseñar el aviso en login.php.
session_start();
session_regenerate_id(true); // id nuevo: la cookie anterior se acaba de borrar
$_SESSION['mensaje'] = ['tipo' => 'exito', 'texto' => 'Has cerrado sesión.'];

header('Location: login.php');
exit;
