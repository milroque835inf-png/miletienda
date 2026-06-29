<?php
session_start();
require_once 'conexion.php';

// Seguridad: Si no ha iniciado sesión, al login
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

// Capturamos el ID que manda el botón del index.php (?id=...)
if (isset($_GET['id'])) {
    $id_producto = intval($_GET['id']);
} else {
    // Si por alguna razón no llega, redirigimos al catálogo
    header("Location: index.php");
    exit();
}

try {
    // 1. Obtener los datos del producto seleccionado
    $sql_prod = "SELECT * FROM productos WHERE id_producto = :id_producto";
    $stmt_prod = $conexion->prepare($sql_prod);
    $stmt_prod->bindParam(':id_producto', $id_producto);
    $stmt_prod->execute();
    $producto = $stmt_prod->fetch(PDO::FETCH_ASSOC);

    if (!$producto) {
        echo "<script>
                alert('Error: El producto seleccionado no existe.');
                window.location.href='index.php';
              </script>";
        exit();
    }

    // Verificar si hay stock disponible antes de vender
    if ($producto['stock'] <= 0) {
        echo "<script>
                alert('¡Lo sentimos! Este artículo se encuentra agotado.');
                window.location.href='index.php';
              </script>";
        exit();
    }

    // 2. Calcular montos (Simulación con el 10% de descuento del proyecto)
    $subtotal = $producto['precio_base'];
    $descuento = $subtotal * 0.10; 
    $total_pagado = $subtotal - $descuento;
    $id_usuario = $_SESSION['id_usuario'];

    // 3. Insertar la compra en la tabla de pedidos
    $sql_pedido = "INSERT INTO pedidos (id_usuario, total_antes_descuento, total_descuento, total_pagado, estado_pedido, fecha_pedido) 
                   VALUES (:id_usuario, :subtotal, :descuento, :total_pagado, 'pagado', NOW())";
    
    $stmt_ped = $conexion->prepare($sql_pedido);
    $stmt_ped->bindParam(':id_usuario', $id_usuario);
    $stmt_ped->bindParam(':subtotal', $subtotal);
    $stmt_ped->bindParam(':descuento', $descuento);
    $stmt_ped->bindParam(':total_pagado', $total_pagado);
    $stmt_ped->execute();

    // 4. Descontar 1 unidad del Stock en la base de datos
    $sql_update_stock = "UPDATE productos SET stock = stock - 1 WHERE id_producto = :id_producto";
    $stmt_stock = $conexion->prepare($sql_update_stock);
    $stmt_stock->bindParam(':id_producto', $id_producto);
    $stmt_stock->execute();

    // Mensaje de éxito e ir al historial del cliente
    echo "<script>
            alert('¡Compra exitosa! Se aplicó un 10% de descuento automático en tu prenda deportiva.');
            window.location.href='historial.php';
          </script>";
    exit();

} catch (PDOException $e) {
    die("Error crítico al procesar la transacción: " . $e->getMessage());
}
?>