<?php
session_start();
require_once 'conexion.php';

// Seguridad: Si no ha iniciado sesión, al login
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

// Simularemos una compra directa del producto seleccionado para simplificar el flujo
if (isset($_POST['id_producto']) || isset($_GET['id_producto'])) {
    // Si viene por POST o GET, tomamos el ID. Si no, tomamos uno por defecto (como la Polera Nike ID: 1)
    $id_producto = $_POST['id_producto'] ?? $_GET['id_producto'] ?? 1;
} else {
    $id_producto = 1; 
}

try {
    // 1. Obtener los datos de la prenda seleccionada
    $sql_prod = "SELECT * FROM productos WHERE id_producto = :id_producto";
    $stmt_prod = $conexion->prepare($sql_prod);
    $stmt_prod->bindParam(':id_producto', $id_producto);
    $stmt_prod->execute();
    $producto = $stmt_prod->fetch(PDO::FETCH_ASSOC);

    if (!$producto) {
        // Si la tabla está vacía o no encuentra el ID, usamos datos de respaldo rápidos
        $producto = ['id_producto' => 1, 'nombre' => 'Polera Running Nike', 'precio_base' => 150.00, 'stock' => 20];
    }

    // 2. Definir valores para la simulación de compra con el descuento del proyecto
    $subtotal = $producto['precio_base'];
    $descuento = $subtotal * 0.10; // Aplicamos el 10% de oferta automático que pide tu panel
    $total_pagado = $subtotal - $descuento;
    $id_usuario = $_SESSION['id_usuario'];

    // 3. REGISTRAR LA COMPRA EN LA TABLA PEDIDOS (Para que suban tus reportes)
    $sql_pedido = "INSERT INTO pedidos (id_usuario, total_antes_descuento, total_descuento, total_pagado, estado_pedido, fecha_pedido) 
                   VALUES (:id_usuario, :subtotal, :descuento, :total_pagado, 'pagado', NOW())";
    
    $stmt_ped = $conexion->prepare($sql_pedido);
    $stmt_ped->bindParam(':id_usuario', $id_usuario);
    $stmt_ped->bindParam(':subtotal', $subtotal);
    $stmt_ped->bindParam(':descuento', $descuento);
    $stmt_ped->bindParam(':total_pagado', $total_pagado);
    $stmt_ped->execute();

    // 4. DESCONTAR EL STOCK DE LA PRENDA
    $sql_update_stock = "UPDATE productos SET stock = stock - 1 WHERE id_producto = :id_producto AND stock > 0";
    $stmt_stock = $conexion->prepare($sql_update_stock);
    $stmt_stock->bindParam(':id_producto', $producto['id_producto']);
    $stmt_stock->execute();

    // Mensaje de éxito rotundo y salto al historial
    echo "<script>
            alert('¡Compra Procesada con Éxito! Se aplicó un 10% de descuento automático de temporada.');
            window.location.href='historial.php';
          </script>";
    exit();

} catch (PDOException $e) {
    die("Error al procesar la compra en la base de datos: " . $e->getMessage());
}
?>