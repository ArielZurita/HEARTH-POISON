<?php
$servername = "localhost";
$username = "root";
$password = "";
$bdname = "proyectocuba";

$conn = new mysqli($servername, $username, $password, $bdname);

if ($conn->connect_error){
    die("Conexion fallida: ". $conn->connect_error);
}


$codigo = $_POST['codigo'];
$nombre = $_POST['nombre'];
$precio = $_POST['precio'];
$descripcion = $_POST['descripcion'];
$stock = $_POST['stock'];
$costo = $_POST['costo'];
$sql = "INSERT INTO productos (codigo, nombre, precio, descripcion, stock, costo)
VALUES ('$codigo','$nombre','$precio', '$descripcion', '$stock', '$costo' )";

if($conn->query($sql) == TRUE){
    echo "Nuevo producto creado.";
}
else{
    echo"Error: ".$sql. "". $conn->error;
}

$conn->close();
?>