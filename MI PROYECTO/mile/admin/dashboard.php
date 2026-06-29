<?php
session_start();

// SEGURIDAD: Si no es administrador, lo pateamos al login
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'administrador') {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - SPORT-SHOP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold text-warning" href="dashboard.php">👑 SPORT-SHOP ADMIN</a>
        <div class="ms-auto d-flex align-items-center">
            <span class="text-white me-3">Bienvenido, <?php echo $_SESSION['nombre']; ?></span>
            <a href="../logout.php" class="btn btn-danger btn-sm">Cerrar Sesión</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold">Panel de Control General</h2>
            <p class="text-muted">Gestiona las ofertas, inventarios y revisa los reportes del sistema.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100 border-start border-primary border-4">
                <div class="card-body">
                    <h5 class="card-title fw-bold">📦 Productos e Inventario</h5>
                    <p class="card-text text-muted small">Crear, editar prendas deportivas, actualizar el stock disponible y subir imágenes.</p>
                    <a href="productos_lista.php" class="btn btn-primary btn-sm">Gestionar Ropa</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100 border-start border-success border-4">
                <div class="card-body">
                    <h5 class="card-title fw-bold">🏷️ Descuentos y Ofertas</h5>
                    <p class="card-text text-muted small">Configurar el 10% en poleras, 15% en zapatillas o el 25% automático por compras mayores a Bs. 500.</p>
                    <a href="descuentos.php" class="btn btn-success btn-sm">Configurar Promos</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100 border-start border-warning border-4">
                <div class="card-body">
                    <h5 class="card-title fw-bold">📊 Reportes Estadísticos</h5>
                    <p class="card-text text-muted small">Ver ventas diarias, mensuales, productos más vendidos y listas de clientes registrados.</p>
                    <a href="reportes.php" class="btn btn-warning btn-sm text-dark">Ver Gráficos y Tablas</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>