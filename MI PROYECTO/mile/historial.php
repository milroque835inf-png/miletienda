<?php
session_start();
require_once 'conexion.php';

// Seguridad: Si no ha iniciado sesión, al login
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];

try {
    // Jalamos los pedidos específicos de este usuario conectado
    $sql = "SELECT * FROM pedidos WHERE id_usuario = :id_usuario ORDER BY id_pedido DESC";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':id_usuario', $id_usuario);
    $stmt->execute();
    $mis_pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al cargar el historial: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Historial de Compras - SPORT-SHOP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">SPORT-SHOP</a>
        <div class="navbar-nav ms-auto">
            <a class="btn btn-outline-light btn-sm me-2" href="index.php">Volver a la Tienda</a>
            <a class="btn btn-outline-danger btn-sm" href="logout.php">Cerrar Sesión</a>
        </div>
    </div>
</nav>

<div class="container">
    <h2 class="fw-bold mb-4">🛍️ Mi Historial de Compras</h2>
    <p class="text-muted">Aquí puedes revisar el estado y los detalles de tus pedidos anteriores.</p>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0 align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Nro. Pedido</th>
                        <th>Fecha</th>
                        <th>Subtotal</th>
                        <th>Descuento Ahorrado</th>
                        <th>Total Pagado</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($mis_pedidos) > 0): ?>
                        <?php foreach($mis_pedidos as $pedido): ?>
                            <tr>
                                <td><strong>#<?php echo $pedido['id_pedido']; ?></strong></td>
                                <td class="small text-muted"><?php echo $pedido['fecha_pedido']; ?></td>
                                <td>Bs. <?php echo number_format($pedido['total_antes_descuento'], 2); ?></td>
                                <td class="text-danger">- Bs. <?php echo number_format($pedido['total_descuento'], 2); ?></td>
                                <td class="fw-bold text-success">Bs. <?php echo number_format($pedido['total_pagado'], 2); ?></td>
                                <td>
                                    <span class="badge bg-success">✓ <?php echo ucfirst($pedido['estado_pedido']); ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center p-4 text-muted">Aún no has realizado ninguna compra en nuestra tienda.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>