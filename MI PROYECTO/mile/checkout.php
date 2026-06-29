<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

if (empty($_SESSION['carrito'])) {
    header("Location: index.php");
    exit();
}

$productos_checkout = array();
$subtotal_general = 0;
$descuento_total = 0;

// 1. Jalamos los productos del carrito para calcular la base
$ids = implode(',', array_keys($_SESSION['carrito']));
try {
    $sql = "SELECT p.*, c.nombre_categoria FROM productos p 
            INNER JOIN categorias c ON p.id_categoria = c.id_categoria 
            WHERE p.id_producto IN ($ids)";
    $stmt = $conexion->prepare($sql);
    $stmt->execute();
    $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($resultado as $prod) {
        $id = $prod['id_producto'];
        $cantidad = $_SESSION['carrito'][$id];
        $precio_original = $prod['precio_base'];
        $subtotal_item = $precio_original * $cantidad;
        
        // --- MOTOR DE DESCUENTOS POR CATEGORÍA O PRODUCTO ---
        $descuento_item = 0;
        $nombre_cat = strtolower($prod['nombre_categoria']);
        $nombre_prod = strtolower($prod['nombre']);

        if (strpos($nombre_prod, 'polera') !== false) {
            // 10% de descuento en poleras deportivas
            $descuento_item = $subtotal_item * 0.10;
        } elseif (strpos($nombre_prod, 'zapatillas') !== false) {
            // 15% de descuento en zapatillas
            $descuento_item = $subtotal_item * 0.15;
        } elseif (strpos($nombre_prod, 'conjunto') !== false) {
            // 20% de descuento en conjuntos deportivos
            $descuento_item = $subtotal_item * 0.20;
        }

        $descuento_total += $descuento_item;
        $subtotal_general += $subtotal_item;

        $productos_checkout[] = [
            'nombre' => $prod['nombre'],
            'cantidad' => $cantidad,
            'precio' => $precio_original,
            'subtotal' => $subtotal_item,
            'descuento' => $descuento_item
        ];
    }

    // --- REGLA ESPECIAL: Compra mayor a Bs. 500 ---
    // Si el total neto supera los 500 Bs, se aplica un 25% de descuento global 
    // (reemplaza o se suma, en este caso aplicaremos la mejor promoción si supera los 500 Bs)
    if ($subtotal_general > 500) {
        $descuento_por_monto = $subtotal_general * 0.25;
        // Si el descuento por superar Bs. 500 es mayor que los descuentos individuales, aplicamos este
        if ($descuento_por_monto > $descuento_total) {
            $descuento_total = $descuento_por_monto;
        }
    }

    $monto_final = $subtotal_general - $descuento_total;

    // Guardamos los totales en la sesión para procesar la venta en el siguiente paso
    $_SESSION['totales_compra'] = [
        'subtotal' => $subtotal_general,
        'descuento' => $descuento_total,
        'total_pagar' => $monto_final
    ];

} catch (PDOException $e) {
    die("Error en el checkout: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Finalizar Compra - SPORT-SHOP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-dark text-white">
                    <h4 class="mb-0">Resumen de Facturación e Impuestos / Promociones</h4>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Cant.</th>
                                <th>Precio Base</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($productos_checkout as $item): ?>
                                <tr>
                                    <td><?php echo $item['nombre']; ?></td>
                                    <td><?php echo $item['cantidad']; ?></td>
                                    <td>Bs. <?php echo number_format($item['precio'], 2); ?></td>
                                    <td>Bs. <?php echo number_format($item['subtotal'], 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <div class="row justify-content-end mt-4">
                        <div class="col-md-5">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span>Bs. <?php echo number_format($subtotal_general, 2); ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 text-danger fw-bold">
                                <span>Descuentos Aplicados:</span>
                                <span>- Informática. <?php echo number_format($descuento_total, 2); ?></span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-3 fs-5 fw-bold text-success">
                                <span>Total Neto a Pagar:</span>
                                <span>Bs. <?php echo number_format($monto_final, 2); ?></span>
                            </div>
                            
                            <form action="procesar_compra.php" method="POST">
                                <button type="submit" class="btn btn-success w-100 btn-lg shadow">Confirmar y Pagar Compra</button>
                            </form>
                            <a href="carrito.php" class="btn btn-link w-100 text-center mt-2 text-muted">Modificar Carrito</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>