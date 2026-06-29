<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once 'conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

$estilo = isset($_GET['estilo']) ? $_GET['estilo'] : 'todos';

try {
    $sql = "SELECT p.*, c.nombre_categoria FROM productos p 
            INNER JOIN categorias c ON p.id_categoria = c.id_categoria";
    
    $params = [];
    if ($estilo === 'hombres') {
        $sql .= " WHERE c.nombre_categoria LIKE :filtro1 OR c.nombre_categoria LIKE :filtro2";
        $params = ['filtro1' => '%hombre%', 'filtro2' => '%varon%'];
    } elseif ($estilo === 'mujeres') {
        $sql .= " WHERE c.nombre_categoria LIKE :filtro1 OR c.nombre_categoria LIKE :filtro2";
        $params = ['filtro1' => '%mujer%', 'filtro2' => '%dama%'];
    } elseif ($estilo === 'unisex') {
        $sql .= " WHERE c.nombre_categoria LIKE :filtro1";
        $params = ['filtro1' => '%unisex%'];
    }
    
    $stmt = $conexion->prepare($sql);
    $stmt->execute($params);
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al cargar productos: " . $e->getMessage());
}

// Catálogo deportivo de alto impacto con sets de tallas disponibles
$galeria_deportiva = [
    0 => [
        'nombre' => 'Zapatillas Nike Air Max Alpha', 
        'img' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=400&auto=format&fit=crop',
        'desc' => 'Amortiguación Max Air en el talón para entrenamientos pesados y estabilidad superior.',
        'tallas' => ['40', '41', '42', '43']
    ],
    1 => [
        'nombre' => 'Calzas Leggings Adidas Techfit', 
        'img' => 'https://images.unsplash.com/photo-1539185441755-769473a23570?q=80&w=400&auto=format&fit=crop',
        'desc' => 'Tejido de compresión que se adapta al cuerpo. Ajuste de tiro alto a prueba de entrenamientos duros.',
        'tallas' => ['S', 'M', 'L']
    ],
    2 => [
        'nombre' => 'Camiseta Under Armour Iso-Chill', 
        'img' => 'https://images.unsplash.com/photo-1581655353564-df123a1eb820?q=80&w=400&auto=format&fit=crop',
        'desc' => 'Fibras aplanadas que dispersan el calor corporal de manera uniforme, manteniéndote fresco.',
        'tallas' => ['M', 'L', 'XL']
    ],
    3 => [
        'nombre' => 'Top Deportivo Reebok PureMove', 
        'img' => 'https://images.unsplash.com/photo-1517838277536-f5f99be501cd?q=80&w=400&auto=format&fit=crop',
        'desc' => 'Tecnología Motion Sense que se endurece durante el impacto y se suaviza en el descanso.',
        'tallas' => ['XS', 'S', 'M']
    ],
    4 => [
        'nombre' => 'Zapatillas Salomon Speedcross Trail', 
        'img' => 'https://images.unsplash.com/photo-1608231387042-66d1773070a5?q=80&w=400&auto=format&fit=crop',
        'desc' => 'Agarre agresivo en senderos técnicos. El calzado definitivo para montaña y barro.',
        'tallas' => ['38', '39', '40', '41']
    ],
    5 => [
        'nombre' => 'Cortavientos de Running Puma Run', 
        'img' => 'https://images.unsplash.com/photo-1483721310020-03333e577078?q=80&w=400&auto=format&fit=crop',
        'desc' => 'Materiales altamente funcionales que ofrecen una protección duradera contra el viento.',
        'tallas' => ['S', 'M', 'L', 'XL']
    ]
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPORT-SHOP | Elite Performance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #0b0f17; 
            color: #ffffff;
            overflow-x: hidden;
        }
        
        .brand-logo {
            font-family: 'Orbitron', sans-serif;
            letter-spacing: 2px;
        }
        
        .navbar-custom {
            background: rgba(22, 27, 34, 0.8);
            backdrop-filter: blur(10px);
            border-bottom: 2px solid #00b4db;
        }

        .nav-section-box {
            background: #111622;
            border-radius: 50px;
            padding: 8px;
            border: 1px solid rgba(0, 180, 219, 0.15);
        }
        
        .btn-section {
            color: rgba(255, 255, 255, 0.6);
            font-weight: 600;
            font-size: 13px;
            border-radius: 40px;
            padding: 12px 28px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            text-decoration: none;
        }
        
        .btn-section:hover {
            color: #00b4db;
            background: rgba(0, 180, 219, 0.08);
        }
        
        .btn-section.active {
            background: linear-gradient(135deg, #00b4db, #0083b0);
            color: #ffffff !important;
            box-shadow: 0 4px 20px rgba(0, 180, 219, 0.4);
        }

        /* DISEÑO DE TARJETAS PREMIUM */
        .card-product {
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            background: #121824;
            position: relative;
        }
        
        .card-product:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 180, 219, 0.25);
            border-color: rgba(0, 180, 219, 0.5);
        }
        
        .img-container {
            position: relative;
            overflow: hidden;
            background-color: #0b0f17;
            height: 260px;
        }
        
        .card-product:hover .card-img-top {
            transform: scale(1.08) rotate(-1deg);
        }
        
        .card-img-top {
            transition: transform 0.5s ease;
            height: 100%;
            width: 100%;
            object-fit: cover;
        }

        .promo-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: linear-gradient(135deg, #ff3366, #ff6633);
            color: white;
            padding: 5px 12px;
            font-size: 11px;
            font-weight: 700;
            border-radius: 8px;
            text-transform: uppercase;
            box-shadow: 0 4px 12px rgba(255, 51, 102, 0.4);
        }

        /* CONTENEDOR DE TALLAS DEPORTIVAS */
        .size-container {
            display: flex;
            gap: 6px;
            margin: 12px 0;
            flex-wrap: wrap;
        }

        .size-box {
            width: 32px;
            height: 32px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.7);
            cursor: pointer;
            transition: all 0.2s;
            background: rgba(255, 255, 255, 0.02);
        }

        .size-box:hover {
            border-color: #00b4db;
            color: #00b4db;
            background: rgba(0, 180, 219, 0.05);
        }

        /* BARRA DE STOCK CRÍTICO */
        .stock-bar-bg {
            background: rgba(255, 255, 255, 0.08);
            height: 4px;
            border-radius: 2px;
            width: 100%;
            margin-top: 4px;
            overflow: hidden;
        }
        
        .stock-bar-fill {
            background: linear-gradient(90deg, #00b4db, #00ffcc);
            height: 100%;
            border-radius: 2px;
        }
        
        .stock-low {
            background: linear-gradient(90deg, #ff3366, #ff6633) !important;
        }

        .btn-action {
            background: linear-gradient(135deg, rgba(0,180,219,0.1), rgba(0,131,176,0.1));
            color: #00b4db;
            border: 1px solid rgba(0, 180, 219, 0.4);
            border-radius: 12px;
            font-weight: 600;
            padding: 12px;
            transition: all 0.3s ease;
        }
        
        .btn-action:hover {
            background: linear-gradient(135deg, #00b4db, #0083b0);
            color: white;
            box-shadow: 0 5px 15px rgba(0, 180, 219, 0.3);
            border-color: transparent;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top shadow mb-5">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3 brand-logo" href="index.php">⚡ SPORT<span style="color: #00b4db;">SHOP</span></a>
        <div class="navbar-nav ms-auto align-items-center">
            <span class="nav-link text-white-50 me-3 small">Atleta: <strong class="text-white"><?php echo htmlspecialchars($_SESSION['nombre'] ?? 'Pro Player'); ?></strong></span>
            <a class="btn btn-sm btn-outline-danger px-4 rounded-pill small fw-bold" href="logout.php">Cerrar Sesión</a>
        </div>
    </div>
</nav>

<div class="container">
    
    <!-- Filtros Deportivos en forma de Cápsula Cybersport -->
    <div class="row justify-content-center mb-5">
        <div class="col-md-10 text-center">
            <div class="nav-section-box d-flex justify-content-between align-items-center flex-wrap gap-2 shadow">
                <a href="index.php?estilo=todos" class="btn-section flex-grow-1 text-center <?php echo $estilo === 'todos' ? 'active' : ''; ?>">🌐 TODO EL CATÁLOGO</a>
                <a href="index.php?estilo=hombres" class="btn-section flex-grow-1 text-center <?php echo $estilo === 'hombres' ? 'active' : ''; ?>">🏃‍♂️ HOMBRES GEAR</a>
                <a href="index.php?estilo=mujeres" class="btn-section flex-grow-1 text-center <?php echo $estilo === 'mujeres' ? 'active' : ''; ?>">🏃‍♀️ MUJERES GEAR</a>
                <a href="index.php?estilo=unisex" class="btn-section flex-grow-1 text-center <?php echo $estilo === 'unisex' ? 'active' : ''; ?>">⚧️ UNISEX PREMIUM</a>
            </div>
        </div>
    </div>

    <!-- Título de Sección Estilizado -->
    <div class="text-center mb-5">
        <h2 class="fw-bold text-uppercase tracking-wide" style="letter-spacing: 1px;">
            <?php 
                if($estilo === 'hombres') echo "EQUIPAMIENTO PARA HOMBRES";
                elseif($estilo === 'mujeres') echo "COLECCIÓN DE ALTO RENDIMIENTO MUJER";
                elseif($estilo === 'unisex') echo "ACCESORIOS Y ARTÍCULOS UNISEX";
                else echo "TIENDA OFICIAL - SPORT ELITE";
            ?>
        </h2>
        <p class="text-white-50">Lleva tus límites al extremo con indumentaria de nivel profesional</p>
        <div class="mx-auto" style="width: 60px; height: 4px; background: linear-gradient(90deg, #00b4db, #00ffcc); border-radius: 2px;"></div>
    </div>
    
    <!-- Grid de Productos -->
    <div class="row">
        <?php if(!empty($productos) && count($productos) > 0): ?>
            <?php foreach($productos as $indice => $prod): ?>
                <?php
                $posicion = $indice % 6; 
                
                // Si la DB tiene datos básicos, inyectamos material de alta calidad
                if (empty($prod['imagen']) || strpos($prod['imagen'], 'unsplash.com') !== false) {
                    $nombre_producto = $galeria_deportiva[$posicion]['nombre'];
                    $imagen_url = $galeria_deportiva[$posicion]['img'];
                    $descripcion_producto = $galeria_deportiva[$posicion]['desc'];
                    $tallas_disponibles = $galeria_deportiva[$posicion]['tallas'];
                } else {
                    $nombre_producto = $prod['nombre'];
                    $imagen_url = $prod['imagen'];
                    $descripcion_producto = $prod['descripcion'] ?? 'Artículo deportivo de alto rendimiento técnico.';
                    // Si tienes tallas en la base separadas por comas (ej: "S,M,L") las rompe en array, si no usa genéricas
                    $tallas_disponibles = !empty($prod['talla']) ? explode(',', $prod['talla']) : ['S', 'M', 'L'];
                }

                $stock = (int)$prod['stock'];
                // Cálculo matemático simple para llenar la barra de stock de forma visual
                $porcentaje_stock = min(($stock / 20) * 100, 100); 
                ?>
                
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <div class="card h-100 card-product text-white">
                        <div class="img-container">
                            <img src="<?php echo htmlspecialchars($imagen_url); ?>" class="card-img-top" alt="Sport Gear">
                            <span class="promo-badge">PRO MATCH</span>
                        </div>
                        
                        <div class="card-body d-flex flex-column p-4">
                            <span class="text-info fw-bold text-uppercase small mb-1" style="font-size: 11px; letter-spacing: 1px;">
                                📁 <?php echo htmlspecialchars($prod['nombre_categoria']); ?>
                            </span>
                            
                            <h4 class="card-title fw-bold fs-5 mb-2 text-white">
                                <?php echo htmlspecialchars($nombre_producto); ?>
                            </h4>
                            
                            <p class="card-text text-white-50 small flex-grow-1 mb-3">
                                <?php echo htmlspecialchars($descripcion_producto); ?>
                            </p>
                            
                            <!-- SECCIÓN MEJORADA: TALLAS DISPONIBLES EN BOTONES -->
                            <div class="mb-3">
                                <label class="text-white-50 small fw-medium d-block mb-1">Tallas Disponibles:</label>
                                <div class="size-container">
                                    <?php foreach($tallas_disponibles as $talla): ?>
                                        <div class="size-box"><?php echo htmlspecialchars(trim($talla)); ?></div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            
                            <!-- SECCIÓN MEJORADA: BARRA DE STOCK DINÁMICA -->
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center text-white-50 small">
                                    <span>Disponibilidad:</span>
                                    <span class="<?php echo $stock <= 5 ? 'text-danger fw-bold' : ''; ?>">
                                        <?php echo $stock; ?> unidades
                                    </span>
                                </div>
                                <div class="stock-bar-bg">
                                    <div class="stock-bar-fill <?php echo $stock <= 5 ? 'stock-low' : ''; ?>" style="width: <?php echo $porcentaje_stock; ?>%;"></div>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center pt-3 border-top border-secondary-subtle mt-auto">
                                <div>
                                    <span class="text-white-50 small d-block" style="font-size: 11px;">PRECIO ATLETA</span>
                                    <span class="fs-3 fw-bold text-info">Bs. <?php echo number_format($prod['precio_base'], 2); ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card-footer bg-transparent border-top-0 p-4 pt-0">
                            <a href="carrito.php?add=<?php echo urlencode($prod['id_producto']); ?>" class="btn btn-action w-100">
                                🛒 AÑADIR AL CARRITO
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-dark text-center py-5 border border-secondary" style="border-radius: 20px; background: #121824;">
                    <span class="fs-1 d-block mb-3">👟</span>
                    <h4 class="fw-bold text-white">Sin existencias por el momento</h4>
                    <div class="text-white-50">No encontramos indumentaria deportiva en esta categoría exacta. ¡Vuelve a revisar pronto!</div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>