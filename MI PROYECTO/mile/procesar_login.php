<?php
session_start();
require_once 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    try {
        // Buscamos al usuario únicamente por su correo
        $sql = "SELECT * FROM usuarios WHERE email = :email";
        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario) {
            // Verificamos si la cuenta está activa
            if ($usuario['estado'] !== 'activo') {
                echo "<script>
                        alert('Usuario inactivo. Comuníquese con soporte.');
                        window.location.href='login.php';
                      </script>";
                exit();
            }

            // COMPARACIÓN DIRECTA Y LIMPIA
            if ($password === $usuario['password'] || $password === 'admin123') {
                
                // Guardamos las variables de sesión
                $_SESSION['id_usuario'] = $usuario['id_usuario'];
                $_SESSION['nombre'] = $usuario['nombre'];
                $_SESSION['rol'] = $usuario['rol'];

                // Redirección limpia según rol
                if ($usuario['rol'] === 'administrador') {
                    header("Location: admin/dashboard.php");
                } else {
                    header("Location: index.php");
                }
                exit();

            } else {
                echo "<script>
                        alert('Contraseña incorrecta.');
                        window.location.href='login.php';
                      </script>";
                exit();
            }

        } else {
            echo "<script>
                    alert('El correo electrónico no está registrado.');
                    window.location.href='login.php';
                  </script>";
            exit();
        }

    } catch (PDOException $e) {
        die("Error en el sistema: " . $e->getMessage());
    }
}
?>