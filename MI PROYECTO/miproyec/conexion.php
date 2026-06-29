<?php
$host = "localhost";
$user = "root";       // Usuario por defecto de XAMPP
$password = "";       // Contraseña por defecto vacía en XAMPP
$database = "miproyec"; // <--- Aquí ya pusimos el nombre de tu base de datos

try {
    // Creamos la conexión usando PDO
    $conexion = new PDO("mysql:host=$host;dbname=$database;charset=utf8", $user, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "¡Conexión exitosa!"; // Puedes borrar la barra '//' inicial para probar en tu navegador
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>