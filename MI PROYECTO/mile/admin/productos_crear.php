<?php
session_start();
require_once '../conexion.php'; // Subimos una carpeta para conectar con la base de datos

// VALIDACIÓN REAL: Si no ha iniciado sesión, lo mandamos al login de la carpeta principal
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../login.php");
    exit();
}

// Procesar el formulario cuando el administrador presiona "Guardar Producto"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_categoria = intval($_POST['id_categoria']);
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $precio_base = floatval($_POST['precio_base']);
    $stock = intval($_POST['stock']);
    $imagen = trim($_POST['imagen']); // Capturamos el enlace de la foto

    if (!empty($nombre) && $precio_base > 0) {
        try {
            // Insertar el producto incluyendo la nueva columna 'imagen'
            $sql = "INSERT INTO productos (id_categoria, nombre, descripcion, precio_base, stock, imagen) 
                    VALUES (:id_cat, :nom, :desc, :precio, :stock, :img)";
            $stmt = $conexion->prepare($sql);
            $stmt->bindParam(':id_cat', $id_categoria);
            $stmt->bindParam(':nom', $nombre);
            $stmt->bindParam(':desc', $descripcion);
            $stmt->bindParam(':precio', $precio_base);
            $stmt->bindParam(':stock', $stock);
            $stmt->bindParam(':img', $imagen);

            if ($stmt->execute()) {
                // Al guardar con éxito, avisa al usuario y lo regresa a productos_lista.php
                echo "<script>alert('¡Prenda agregada con éxito!'); window.location.href='productos_lista.php';</script>";
                exit();
            }
        } catch (PDOException $e) {
            $error = "Error al guardar en la base de datos: " . $e->getMessage();
        }
    } else {
        $error = "Por favor, llene los campos obligatorios.";
    }
}

// Jalamos las categorías de la base de datos para el menú desplegable
try {
    $categorias = $conexion->query("SELECT * FROM categorias")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al cargar categorías: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Nueva Prenda - SPORT-SHOP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0 fw-bold">📦 Añadir Producto al Inventario</h4>
            <a href="productos_lista.php" class="btn btn-sm btn-outline-light">Volver a la Lista</a>
        </div>
        <div class="card-body">
            <?php if(isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="productos_crear.php" method="POST">
                <div class="mb-3">
                    <label class="form-label fw-bold">Categoría / Tipo de Ropa</label>
                    <select name="id_categoria" class="form-select" required>
                        <?php foreach($categorias as $cat): ?>
                            <option value="<?php echo $cat['id_categoria']; ?>"><?php echo htmlspecialchars($cat['nombre_categoria']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Nombre de la Prenda</label>
                    <input type="text" name="nombre" class="form-control" placeholder="Ej. Polera Nike Running Pro" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="3" placeholder="Detalles de la prenda, material, tallas..."></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Precio Base (Bs.)</label>
                        <input type="number" step="0.01" name="precio_base" class="form-control" required placeholder="0.00">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Stock Disponible</label>
                        <input type="number" name="stock" class="form-control" required placeholder="10">
                    </div>
                </div>

                <!-- CAMPO CLAVE: ENLACE DE LA IMAGEN REAL -->
                <div class="mb-4">
                    <label class="form-label fw-bold">Enlace / URL de la Imagen del Producto</label>
                    <input type="url" name="imagen" class="form-control" placeholder="https://images.unsplash.com/... o link de Google">
                    <div class="form-text text-muted">Copia la dirección de cualquier foto de internet y pégala aquí.</div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success w-100 fw-bold">Guardar Producto</button>
                    <a href="productos_lista.php" class="btn btn-secondary w-100">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>