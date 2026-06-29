<?php
session_start();
// Apuntamos a la conexión que está una carpeta atrás
require_once '../conexion.php';

// Seguridad: Solo admin
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'administrador') {
    header("Location: ../login.php");
    exit();
}

try {
    // Consultamos los productos y su categoría correspondientes
    $sql = "SELECT p.*, c.nombre_categoria FROM productos p 
            LEFT JOIN categorias c ON p.id_categoria = c.id_categoria 
            ORDER BY p.id_producto DESC";
    $stmt = $conexion->prepare($sql);
    $stmt->execute();
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al cargar el inventario: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario de Productos - Admin</title>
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
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">📦 Control de Inventario</h2>
        <a href="productos_crear.php" class="btn btn-primary fw-bold">+ Agregar Nueva Prenda</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0 align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Prenda</th>
                        <th>Categoría</th>
                        <th>Precio Base</th>
                        <th>Stock Actual</th>
                        <th>Estado Stock</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($productos) > 0): ?>
                        <?php foreach($productos as $prod): ?>
                            <tr>
                                <td><?php echo $prod['id_producto']; ?></td>
                                <td><strong><?php echo $prod['nombre']; ?></strong></td>
                                <td><?php echo $prod['nombre_categoria'] ?? 'Sin categoría'; ?></td>
                                <td class="fw-bold text-primary">Bs. <?php echo number_format($prod['precio_base'], 2); ?></td>
                                <td><?php echo $prod['stock']; ?> unidades</td>
                                <td>
                                    <?php if($prod['stock'] <= 5): ?>
                                        <span class="badge bg-danger">⚠️ Stock Crítico</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">✓ Disponible</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center p-4 text-muted">No hay productos en el inventario todavía.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>