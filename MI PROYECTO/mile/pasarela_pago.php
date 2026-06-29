<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id_producto = intval($_GET['id']);
} else {
    header("Location: index.php");
    exit();
}

// Consultamos el producto para jalar el precio
$sql = "SELECT * FROM productos WHERE id_producto = :id";
$stmt = $conexion->prepare($sql);
$stmt->bindParam(':id', $id_producto);
$stmt->execute();
$producto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$producto || $producto['stock'] <= 0) {
    echo "<script>alert('Producto no disponible'); window.location.href='index.php';</script>";
    exit();
}

// Descuento del 10% automático
$subtotal = $producto['precio_base'];
$descuento = $subtotal * 0.10;
$total = $subtotal - $descuento;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pasarela de Pago Segura - SPORT-SHOP</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .payment-container { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 500px; }
        h2 { text-align: center; color: #111; margin-bottom: 5px; }
        .order-summary { background: #f8f9fa; border-left: 5px solid #28a745; padding: 15px; margin: 20px 0; border-radius: 4px; }
        .flex-row { display: flex; justify-content: space-between; margin: 5px 0; }
        .total-row { font-size: 18px; font-weight: bold; color: #28a745; border-top: 1px solid #ddd; padding-top: 10px; margin-top: 10px; }
        .tabs { display: flex; margin-bottom: 20px; border-bottom: 2px solid #ddd; gap: 5px; }
        .tab-btn { flex: 1; padding: 10px 5px; border: none; background: none; font-size: 13px; cursor: pointer; font-weight: bold; color: #666; text-align: center; }
        .tab-btn.active { color: #111; border-bottom: 3px solid #111; }
        .form-group { margin-bottom: 15px; display: flex; flex-direction: column; }
        label { font-size: 12px; font-weight: bold; margin-bottom: 5px; color: #444; }
        input, select { padding: 10px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px; }
        .btn-pay { width: 100%; background: #28a745; color: white; border: none; padding: 14px; font-size: 16px; font-weight: bold; border-radius: 6px; cursor: pointer; transition: background 0.3s; margin-top: 10px; text-transform: uppercase; }
        .btn-pay:hover { background: #218838; }
        .qr-container, .wallet-container { text-align: center; display: none; padding: 20px 0; }
        .qr-image { width: 180px; height: 180px; background: #fff; margin: 0 auto 15px; padding: 10px; border: 1px solid #ddd; border-radius: 8px; }
        .qr-image img { width: 100%; height: 100%; }
    </style>
</head>
<body>

<div class="payment-container">
    <h2>🔒 Pago Seguro</h2>
    <p style="text-align: center; color: #666; margin-top: 0; font-size: 14px;">SPORT-SHOP | Transacción Verificada</p>

    <div class="order-summary">
        <div class="flex-row"><strong>Artículo:</strong> <span><?php echo htmlspecialchars($producto['nombre']); ?></span></div>
        <div class="flex-row"><span>Monto Base:</span> <span>Bs. <?php echo number_format($subtotal, 2); ?></span></div>
        <div class="flex-row" style="color: #dc3545;"><span>Descuento Aplicado (10%):</span> <span>- Bs. <?php echo number_format($descuento, 2); ?></span></div>
        <div class="flex-row total-row"><span>Total Neto a Pagar:</span> <span>Bs. <?php echo number_format($total, 2); ?></span></div>
    </div>

    <div class="tabs">
        <button type="button" class="tab-btn active" id="btn-tarjeta" onclick="cambiarMetodo('tarjeta')">💳 Tarjeta</button>
        <button type="button" class="tab-btn" id="btn-qr" onclick="cambiarMetodo('qr')">📱 QR Simple</button>
        <button type="button" class="tab-btn" id="btn-billetera" onclick="cambiarMetodo('billetera')">💼 Billetera</button>
    </div>

    <form action="agregar_carrito.php" method="GET">
        <input type="hidden" name="id" value="<?php echo $id_producto; ?>">

        <div id="section-tarjeta">
            <div class="form-group">
                <label>Nombre del Titular de la Tarjeta</label>
                <input type="text" placeholder="Ej. Pedro Murillo" required id="input-titular">
            </div>
            <div class="form-group">
                <label>Número de Tarjeta (Visa / Mastercard)</label>
                <input type="text" placeholder="4557 0012 3456 7890" maxlength="19" required id="input-numero">
            </div>
            <div class="flex-row" style="gap: 15px;">
                <div class="form-group" style="flex: 1;">
                    <label>Expira (MM/AA)</label>
                    <input type="text" placeholder="08/28" maxlength="5" required id="input-exp">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>CVV</label>
                    <input type="password" placeholder="***" maxlength="3" required id="input-cvv">
                </div>
            </div>
        </div>

        <div id="section-qr" class="qr-container">
            <div class="qr-image">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=SportShop-Pago-Bs<?php echo $total; ?>" alt="QR de Pago">
            </div>
            <p style="font-size: 13px; color: #555;">Genere y escanee el código QR desde su Banca Móvil para pagar los <strong>Bs. <?php echo number_format($total, 2); ?></strong></p>
        </div>

        <div id="section-billetera" class="wallet-container">
            <div class="form-group">
                <label>Seleccione Plataforma</label>
                <select id="select-wallet">
                    <option value="tigo">Tigo Money</option>
                    <option value="yape">Yape Bolivia</option>
                    <option value="soli">Soli BCP</option>
                </select>
            </div>
            <div class="form-group">
                <label>Número de Celular Registrado</label>
                <input type="text" placeholder="Ej. 71234567" id="input-celular">
            </div>
        </div>

        <button type="submit" class="btn-pay">Procesar Pago e Imprimir Comprobante</button>
    </form>
</div>

<script>
function cambiarMetodo(metodo) {
    const btnTarjeta = document.getElementById('btn-tarjeta');
    const btnQr = document.getElementById('btn-qr');
    const btnBilletera = document.getElementById('btn-billetera');
    
    const secTarjeta = document.getElementById('section-tarjeta');
    const secQr = document.getElementById('section-qr');
    const secBilletera = document.getElementById('section-billetera');
    
    const inputsTarjeta = [document.getElementById('input-titular'), document.getElementById('input-numero'), document.getElementById('input-exp'), document.getElementById('input-cvv')];
    const inputCel = document.getElementById('input-celular');

    if(metodo === 'tarjeta') {
        btnTarjeta.className = 'tab-btn active'; btnQr.className = 'tab-btn'; btnBilletera.className = 'tab-btn';
        secTarjeta.style.display = 'block'; secQr.style.display = 'none'; secBilletera.style.display = 'none';
        inputsTarjeta.forEach(i => i.setAttribute('required', 'true'));
        inputCel.removeAttribute('required');
    } else if(metodo === 'qr') {
        btnTarjeta.className = 'tab-btn'; btnQr.className = 'tab-btn active'; btnBilletera.className = 'tab-btn';
        secTarjeta.style.display = 'none'; secQr.style.display = 'block'; secBilletera.style.display = 'none';
        inputsTarjeta.forEach(i => i.removeAttribute('required'));
        inputCel.removeAttribute('required');
    } else {
        btnTarjeta.className = 'tab-btn'; btnQr.className = 'tab-btn'; btnBilletera.className = 'tab-btn active';
        secTarjeta.style.display = 'none'; secQr.style.display = 'none'; secBilletera.style.display = 'block';
        inputsTarjeta.forEach(i => i.removeAttribute('required'));
        inputCel.setAttribute('required', 'true');
    }
}
</script>

</body>
</html>