<?php
$servername = "localhost";
$username = "root";
$password = "";
$bdname = "proyetocuba";

$conn = new mysqli($servername, $username, $password, $bdname);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

if (
    isset($_POST['CI']) &&
    isset($_POST['nombre']) &&
    isset($_POST['direccion']) &&
    isset($_POST['celular']) &&
    isset($_POST['rol']) &&
    isset($_POST['estado'])
) {

    $CI = $_POST['CI'];
    $nombre = $_POST['nombre'];
    $direccion = $_POST['direccion'];
    $celular = $_POST['celular'];
    $rol = $_POST['rol'];
    $estado = $_POST['estado'];

    $sql = "INSERT INTO usuario
            (CI, nombre, direccion, celular, rol, estado)
            VALUES
            ('$CI', '$nombre', '$direccion', '$celular', '$rol', '$estado')";

    $registroExitoso = $conn->query($sql);

}else {
    $registroExitoso = false;
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro</title>

<style>

body{
    font-family: 'Arial', sans-serif;
    background: #0a0a0a;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    margin:0;
    color:white;
}

.mensaje{
    background: rgba(20,20,20,0.95);
    padding:50px;
    border:1px solid rgba(255,255,255,0.1);
    border-radius:10px;
    text-align:center;
    box-shadow:0 0 30px rgba(0,0,0,.6);
    max-width:500px;
    width:90%;
}

.mensaje h2{
    font-size:32px;
    font-weight:300;
    letter-spacing:3px;
    margin-bottom:20px;
    text-transform:uppercase;
}

.mensaje p{
    color:#bdbdbd;
    font-size:16px;
    letter-spacing:1px;
    line-height:1.6;
}

.exito{
    color:#ffffff;
}

.error{
    color:#d9534f;
}

a{
    display:inline-block;
    margin-top:30px;
    padding:14px 35px;
    border:1px solid #ffffff;
    background:transparent;
    color:white;
    text-decoration:none;
    text-transform:uppercase;
    letter-spacing:2px;
    transition:all .3s ease;
}

a:hover{
    background:white;
    color:black;
}
</style>

</head>
<body>

<div class="mensaje">

<?php

if($registroExitoso){

    echo "<h1 class='exito'>✓ Usuario Registrado</h1>";
    echo "<p>El nuevo usuario fue creado con éxito.</p>";

}else{

    echo "<h1 class='error'>✕ Error</h1>";
    echo "<p>No se pudo registrar el usuario.</p>";

    if($conn->error){
        echo "<p class='error'>" . $conn->error . "</p>";
    }
}

$conn->close();

?>
<a href="leerusuario.php">Regresar</a>

</div>

</body>
</html>