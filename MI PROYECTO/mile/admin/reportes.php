<?php
session_start();
require_once '../conexion.php';

// Seguridad: Solo administradores pueden ver los reportes
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'administrador') {
    header("Location: ../login.php");
    exit();
}

try {
    // 1. Calcular el Total de Ventas (Ingresos en Bs.)
    $sql_ingresos = "SELECT SUM(total_pagado) as ingresos_totales FROM pedidos WHERE estado_pedido = 'pagado'";
    $stmt_ingresos = $conexion->query($sql_ingresos);
    $datos_ingresos = $stmt_ingresos->fetch(PDO::FETCH_ASSOC);
    $ingresos = $datos_ingresos['ingresos_totales'] ?? 0;

    // 2. Contar el número total de pedidos procesados
    $sql_pedidos = "SELECT COUNT(id_pedido) as total_pedidos FROM pedidos";
    $stmt_pedidos = $conexion->query($sql_pedidos);
    $datos_pedidos = $stmt_pedidos->fetch(PDO::FETCH_ASSOC);
    $total_pedidos = $datos_pedidos['total_pedidos'] ?? 0;

    // 3. Obtener productos con Stock Crítico (5 unidades o menos) para alerta de inventario
    $sql_stock_bajo = "SELECT nombre, stock, precio_base FROM productos WHERE stock <= 5 ORDER BY stock ASC";
    $stmt_stock = $conexion->query($sql_stock_bajo);
    $productos_criticos = $stmt_stock->fetchAll(PDO::FETCH_ASSOC);

    // 4. Historial de las últimas ventas realizadas
    $sql_historial = "SELECT p.id_pedido, u.nombre as cliente, p.total_pagado, p.fecha_pedido 
                      FROM pedidos p 
                      INNER JOIN usuarios u ON p.id_usuario = u.id_usuario 
                      ORDER BY p.id_pedido DESC LIMIT 5";
    $stmt_historial = $conexion->query($sql_historial);
    $ultimas_ventas = $stmt_historial->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error al generar los reportes: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportes Estadísticos - SPORT-SHOP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container-fluid">
        <a class="navbar-brand text-warning fw-bold" href="dashboard.php">👑 SPORT-SHOP ADMIN</a>
        <a href="dashboard.php" class="btn btn-outline-light btn-sm ms-auto">Volver al Panel</a>
    </div>
</nav>

<div class="container">
    <h2 class="fw-bold mb-4">📊 Reportes Estadísticos y Rendimiento</h2>

    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card bg-success text-white shadow-sm">
                <div class="card-body text-center py-4">
                    <h5 class="card-title text-uppercase bg-dark bg-opacity-25 py-1">Total Ingresos de Caja</h5>
                    <p class="display-5 fw-bold mt-2">Bs. <?php echo number_format($ingresos, 2); ?></p>
                    <small>Monto neto acumulado por ventas</small>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-3">
            <div class="card bg-primary text-white shadow-sm">
                <div class="card-body text-center py-4">
                    <h5 class="card-title text-uppercase bg-dark bg-opacity-25 py-1">Transacciones Exitosas</h5>
                    <p class="display-5 fw-bold mt-2"><?php echo $total_pedidos; ?> Compras</p>
                    <small>Cantidad de órdenes procesadas en el sistema</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-7 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-dark text-white fw-bold">
                    📝 Últimas Órdenes Recientes
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped table-hover mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>ID Pedido</th>
                                <th>Cliente</th>
                                <th>Total Pagado</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($ultimas_ventas) > 0): ?>
                                <?php foreach($ultimas_ventas as $venta): ?>
                                    <tr>
                                        <td>#<?php echo $venta['id_pedido']; ?></td>
                                        <td><strong><?php echo $venta['cliente']; ?></strong></td>
                                        <td class="text-success fw-bold">Bs. <?php echo number_format($venta['total_pagado'], 2); ?></td>
                                        <td class="small text-muted"><?php echo $venta['fecha_pedido']; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted p-4">No se registran ventas en el sistema todavía.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-5 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-danger text-white fw-bold">
                    ⚠️ Alerta de Reposición de Inventario
                </div>
                <div class="card-body">
                    <p class="text-muted small">Los siguientes productos tienen un stock menor o igual a 5 unidades y necesitan reabastecimiento urgente:</p>
                    
                    <?php if(count($productos_criticos) > 0): ?>
                        <ul class="list-group">
                            <?php foreach($productos_criticos as $crit): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center list-group-item-danger mb-2 rounded">
                                    <div>
                                        <strong><?php echo $crit['nombre']; ?></strong><br>
                                        <small class="text-muted">Precio: Bs. <?php echo number_format($crit['precio_base'], 2); ?></small>
                                    </div>
                                    <span class="badge bg-dark fs-6"><?php echo $crit['stock']; ?> unidades</span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <div class="alert alert-success text-center mb-0">
                            <strong>✓ Todo en orden:</strong> Todas las prendas deportivas cuentan con suficiente stock en almacén.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>