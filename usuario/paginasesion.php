<?php
session_start();
$nombre = $_SESSION['nombre'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso | HEARTH POISON</title>
    <link rel="stylesheet" href="urielgood.css">
    <style>
        /* Estilos específicos de caja luxury para el Login */
        .login-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: calc(80vh - 110px);
        }
        .login-box {
            background: #111;
            border: 1px solid #1a1a1a;
            padding: 50px 40px;
            width: 100%;
            max-width: 450px;
            text-align: center;
        }
        .input-group {
            margin-bottom: 20px;
        }
        .input-group input {
            width: 100%;
            padding: 14px;
            background: transparent;
            border: 1px solid #333;
            color: #fff;
            font-size: 13px;
            letter-spacing: 1px;
            outline: none;
            transition: border-color 0.3s ease;
        }
        .input-group input:focus {
            border-color: #fff;
        }
        .login-box .btn-block {
            width: 100%;
            background: #fff;
            color: #000;
            border: none;
            padding: 14px;
            font-size: 12px;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            margin-top: 10px;
            transition: all 0.3s ease;
        }
        .login-box .btn-block:hover {
            background: #d4d4d4;
        }
        .login-box .btn-secondary {
            display: inline-block;
            margin-top: 20px;
            color: #666;
            text-decoration: none;
            font-size: 11px;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: color 0.3s ease;
        }
        .login-box .btn-secondary:hover {
            color: #fff;
        }
    </style>
</head>
<body>

    <header>
        <h1>HEARTH POISON</h1>
        <nav>
            <a href="/HEARTH-POISON/paginaprincipal.php">Inicio</a>
            <a href="/HEARTH-POISON/paginanosotros.php">Nosotros</a>
            <a href="/HEARTH-POISON/paginaproductos.php">Productos</a>
            <a href="/HEARTH-POISON/usuario/paginasesion.php" class="active">Iniciar Sesión</a>
        </nav>
    </header>

    <main>
        <div class="login-wrapper animate-fade">
            <div class="login-box">
                <h2 style="font-size: 20px; font-weight: 300; letter-spacing: 4px; margin-bottom: 30px; text-transform: uppercase;">Maison Account</h2>
                <form  action="val.php" method="POST">
                    <div class="input-group">
                        <input type="text" name="nombre" placeholder="CORREO ELECTRÓNICO / USUARIO" required>
                    </div>
                    <div class="input-group">
                        <input type="password" name="CI" placeholder="CONTRASEÑA" required>
                    </div>
                    <button type="submit" class="btn-block">Identificarse</button>
                    <a href="crearusuario.php" class="btn-secondary">Crear una Cuenta</a>
                </form>
            </div>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-brand">
                <h3>HEARTH POISON</h3>
                <p style="color: #666; font-size: 12px; letter-spacing: 2px;">LUXURY • STYLE • POWER</p>
            </div>
            <div class="footer-info">
                <p>📍 Cochabamba - Bolivia</p>
                <p>📞 +591 70000000 | contacto@hearthpoison.com</p>
            </div>
        </div>
    </footer>

</body>
</html>