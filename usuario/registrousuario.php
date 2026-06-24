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
    !empty($_POST['CI']) &&
    !empty($_POST['nombre']) &&
    !empty($_POST['direccion']) &&
    !empty($_POST['celular']) &&
    !empty($_POST['rol']) &&
    !empty($_POST['estado'])
) {

    $CI = $_POST['CI'];
    $nombre = $_POST['nombre'];
    $direccion = $_POST['direccion'];
    $celular = $_POST['celular'];
    $rol = $_POST['rol'];
    $estado = $_POST['estado'];

    $sql = "INSERT INTO productos
            (CI, nombre, direccion, celular, rol, estado)
            VALUES
            ('$CI', '$nombre', '$direccion', '$celular', '$rol', '$estado')";

    $registroExitoso = $conn->query($sql);

}

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro</title>

<style>

body{
    font-family: Arial, sans-serif;
    background:#f4f4f4;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

.mensaje{
    background:white;
    padding:40px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 0 10px rgba(0,0,0,.2);
}

.exito{
    color:green;
}

.error{
    color:red;
}

a{
    display:inline-block;
    margin-top:20px;
    padding:10px 20px;
    background:#007bff;
    color:white;
    text-decoration:none;
    border-radius:8px;
}

</style>

</head>
<body>

<div class="mensaje">

<?php

if($registroExitoso){

    echo "<h2 class='exito'>Usuario registrado correctamente</h2>";
    echo "<p>Los datos fueron guardados en la base de datos.</p>";

}else{

    echo "<h2 class='error'>No se pudo registrar el usuario</h2>";

    if($conn->error){
        echo "<p class='error'>" . $conn->error . "</p>";
    }else{
        echo "<p class='error'>Faltan datos por completar.</p>";
    }

}

$conn->close();

?>

<a href="leerusuario.php">Regresar</a>

</div>

</body>
</html>