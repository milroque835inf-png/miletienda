<?php
// Iniciamos la sesión para poder destruirla
session_start();

// Limpiamos todas las variables de la sesión
$_SESSION = array();

// Destruimos la sesión por completo en el servidor
session_destroy();

// Redirigimos al usuario automáticamente a la página de login
header("Location: login.php");
exit();
?>