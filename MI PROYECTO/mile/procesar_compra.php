<?php
session_start();
require_once 'conexion.php';

// Verificaciones de seguridad
if (!isset($_SESSION['id_usuario']) || empty($_SESSION['carrito']) || !isset($_SESSION['totales_compra'])) {
    header("Location: index.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];
$totales = $_SESSION['totales_compra'];

try {
    // Iniciamos una TRANSACCIÓN. Esto asegura que si algo falla a mitad de camino,
    // la base de datos vuelva atrás y no se guarden datos incompletos.
    $conexion->beginTransaction();

    // 1. INSERTAR EN LA TABLA DE PEDIDOS
    $sql_pedido = "INSERT INTO pedidos (id_usuario, total_antes_descuento, total_descuento, total_pagado, estado_pedido) 
                   VALUES (:id_usuario, :subtotal, :descuento, :total_pagado, 'pagado')";
    
    $stmt = $conexion->prepare($sql_pedido);
    $stmt->bindParam(':id_usuario', $id_usuario);
    $stmt->bindParam(':subtotal', $totales['subtotal']);
    $stmt->bindParam(':descuento', $totales['descuento']);
    $stmt->bindParam(':total_pagado', $totales['total_pagar']);
    $stmt->execute();
    
    // Obtenemos el ID del pedido que se acaba de generar automáticamente
    $id_pedido_nuevo = $conexion->lastInsertId();

    // 2. PROCESAR CADA PRODUCTO DEL CARRITO
    $ids = implode(',', array_keys($_SESSION['carrito']));
    $sql_prod = "SELECT id_producto, precio_base, stock FROM productos WHERE id_producto IN ($ids)";
    $stmt_prod = $conexion->prepare($sql_prod);
    $stmt_prod->execute();
    $productos_db = $stmt_prod->fetchAll(PDO::FETCH_ASSOC);

    foreach ($productos_db as $prod) {
        $id_p = $prod['id_producto'];
        $cantidad_comprada = $_SESSION['carrito'][$id_p];
        $precio_u = $prod['precio_base'];

        // Verificación del Módulo de Inventario: ¿Hay suficiente stock?
        if ($prod['stock'] < $cantidad_comprada) {
            // Si el cliente pide más de lo que hay, cancelamos todo el proceso
            throw new Exception("Stock insuficiente para uno de los productos seleccionados.");
        }

        // 3. INSERTAR EN EL DETALLE DEL PEDIDO
        $sql_detalle = "INSERT INTO detalle_pedidos (id_pedido, id_producto, cantidad, precio_unitario) 
                        VALUES (:id_pedido, :id_producto, :cantidad, :precio_u)";
        $stmt_det = $conexion->prepare($sql_detalle);
        $stmt_det->bindParam(':id_pedido', $id_pedido_nuevo);
        $stmt_det->bindParam(':id_producto', $id_p);
        $stmt_det->bindParam(':cantidad', $cantidad_comprada);
        $stmt_det->bindParam(':precio_u', $precio_u);
        $stmt_det->execute();

        // 4. ACTUALIZAR INVENTARIO (Restar el Stock)
        $sql_stock = "UPDATE productos SET stock = stock - :cantidad WHERE id_producto = :id_producto";
        $stmt_stock = $conexion->prepare($sql_stock);
        $stmt_stock->bindParam(':cantidad', $cantidad_comprada);
        $stmt_stock->bindParam(':id_producto', $id_p);
        $stmt_stock->execute();
    }

    // Si todo salió bien hasta aquí, guardamos todos los cambios definitivamente
    $conexion->commit();

    // Limpiamos el carrito de la memoria y los totales procesados
    unset($_SESSION['carrito']);
    unset($_SESSION['totales_compra']);

    // Mostramos mensaje de éxito y lo mandamos a una página de confirmación o historial
    echo "<script>
            alert('¡Compra realizada con éxito en SPORT-SHOP! Tu pedido ha sido procesado.');
            window.location.href='historial.php';
          </script>";
    exit();

} catch (Exception $e) {
    // Si algo falló (por ejemplo, falta de stock), deshacemos todo lo que se intentó guardar
    $conexion->rollBack();
    echo "<script>
            alert('Error al procesar la compra: " . $e->getMessage() . "');
            window.location.href='carrito.php';
          </script>";
}
?>