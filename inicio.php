<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - HEARTH POISON</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>

    <!-- Video de Fondo -->
    <video autoplay muted loop id="video-fondo">
        <source src="imagenes/perfume.mp4" type="video/mp4">
    </video>

    <div class="overlay"></div>

    <div class="login-container">

        <h1>HEARTH POISON</h1>
        <p>Veneno en la piel, poder en el aire</p>

        <form>

            <div class="input-box">
                <input type="text" placeholder="Nombre de Usuario" required>
            </div>

            <div class="input-box">
                <input type="password" placeholder="Contraseña" required>
            </div>

            <button type="submit" class="btn-login">
                Iniciar Sesión
            </button>

            <button type="button" class="btn-register">
                Registrarse
            </button>

        </form>

    </div>

</body>
</html>