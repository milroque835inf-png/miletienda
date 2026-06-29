<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - INFORMÁTICA INDUSTRIAL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            /* AQUÍ LLAMAMOS A TU IMAGEN LOCAL 'fondo.png' Con una capa oscura para que no tape las letras */
            background: linear-gradient(rgba(10, 12, 18, 0.75), rgba(15, 25, 50, 0.75)), 
                        url('fondo.png') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }

        /* Contenedor Glassmorphism translúcido */
        .login-card {
            background: rgba(10, 16, 30, 0.7); /* Oscuro semi-transparente */
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(0, 180, 219, 0.25); /* Borde con un toque azul neón */
            border-radius: 25px;
            padding: 45px;
            width: 100%;
            max-width: 480px; 
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.6);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 60px rgba(0, 180, 219, 0.3);
        }

        .brand-logo {
            font-size: 1.5rem;
            font-weight: 700;
            text-align: center;
            letter-spacing: 1px;
            color: #ffffff;
            margin-bottom: 8px;
            line-height: 1.3;
        }

        /* Color de las Ofertas resalta en un Cyan Neón brillante a juego con tu logo */
        .brand-logo span {
            display: block;
            font-size: 1.1rem;
            color: #00ff87; 
            font-weight: 600;
            letter-spacing: 2px;
            margin-top: 5px;
            text-shadow: 0 0 15px rgba(0, 255, 135, 0.5);
        }

        .form-label {
            color: rgba(255, 255, 255, 0.9);
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 8px;
        }

        /* Inputs ultra estilizados a tono industrial */
        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(0, 180, 219, 0.2);
            border-radius: 12px;
            color: #ffffff;
            padding: 14px 20px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background: rgba(0, 0, 0, 0.4);
            border-color: #00b4db; 
            box-shadow: 0 0 15px rgba(0, 180, 219, 0.4);
            color: #ffffff;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.35);
        }

        /* Botón en degradado Cyan Eléctrico */
        .btn-success-custom {
            background: linear-gradient(45deg, #00b4db, #0083b0);
            color: #ffffff;
            font-weight: 700;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            margin-top: 15px;
            box-shadow: 0 4px 15px rgba(0, 180, 219, 0.4);
        }

        .btn-success-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 180, 219, 0.6);
            color: #ffffff;
        }

        .footer-text {
            text-align: center;
            margin-top: 30px;
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.85rem;
        }

        .footer-text a {
            color: #00b4db;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
        }

        .footer-text a:hover {
            color: #00ff87;
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="brand-logo">⚡ SISTEMA WEB DE TIENDA ONLINE
         <span>DE OFERTAS Y DESCUENTOS</span></div>
    <p class="text-center text-white-50 small mb-4" style="letter-spacing: 1px; font-size: 0.75rem;">PANEL DE ACCESO | INFORMÁTICA</p>
    
    <form action="procesar_login.php" method="POST">
        <div class="mb-3">
            <label class="form-label">Correo Electrónico</label>
            <input type="email" name="email" class="form-control" placeholder="ejemplo@correo.com" required autocomplete="off">
        </div>

        <div class="mb-4">
            <label class="form-label">Contraseña</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>

        <button type="submit" class="btn btn-success-custom w-100">Ingresar al Sistema</button>
    </form>
    
    <div class="footer-text">
        ¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a>
    </div>
</div>

</body>
</html>