<?php
require_once 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Usamos la contraseña directa temporal debido al ajuste que hicimos en el login
    // Si prefieres usar encriptación real a futuro, aquí usarías password_hash()
    $password_guardar = $password; 

    try {
        // Verificar si el correo ya existe para no duplicarlo
        $sql_check = "SELECT id_usuario FROM usuarios WHERE email = :email";
        $stmt_check = $conexion->prepare($sql_check);
        $stmt_check->bindParam(':email', $email);
        $stmt_check->execute();

        if ($stmt_check->rowCount() > 0) {
            echo "<script>
                    alert('Error: Este correo electrónico ya está registrado.');
                    window.location.href='registro.php';
                  </script>";
            exit();
        }

        // Insertar el nuevo cliente en la base de datos
        $sql_insert = "INSERT INTO usuarios (nombre, apellido, email, password, rol, estado) 
                       VALUES (:nombre, :apellido, :email, :password, 'cliente', 'activo')";
        
        $stmt_insert = $conexion->prepare($sql_insert);
        $stmt_insert->bindParam(':nombre', $nombre);
        $stmt_insert->bindParam(':apellido', $apellido);
        $stmt_insert->bindParam(':email', $email);
        $stmt_insert->bindParam(':password', $password_guardar);
        
        $stmt_insert->execute();

        echo "<script>
                alert('¡Tu cuenta ha sido creada con éxito! Ya puedes iniciar sesión.');
                window.location.href='login.php';
              </script>";
        exit();

    } catch (PDOException $e) {
        die("Error al registrar el usuario: " . $e->getMessage());
    }
}
?>