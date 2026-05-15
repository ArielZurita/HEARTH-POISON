<?php
$servername = "localhost";
$username = "root";
$password = "";
$bdname = "proyectocuba";

$conn = new mysqli($servername, $username, $password, $bdname);

if ($conn->connect_error){
    die("Conexion fallida: ". $conn->connect_error);
}


$CI = $_POST['CI'];
$nombre = $_POST['nombre'];
$direccion = $_POST['direccion'];
$celular = $_POST['celular'];
$rol = $_POST['rol'];
$estado = $_POST['estado'];
$sql = "INSERT INTO productos (CI, nombre, direccion, celular, rol, estado)
VALUES ('$CI','$nombre','$direccion', '$celular', '$rol', '$estado' )";

if($conn->query($sql) == TRUE){
    echo "Nuevo usuario creado.";
}
else{
    echo"Error: ".$sql. "". $conn->error;
}

$conn->close();
?>