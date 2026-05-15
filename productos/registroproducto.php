<?php
$servername = "localhost";
$username = "root";
$password = "";
$bdname = "proyectocuba";

$conn = new mysqli($servername, $username, $password, $bdname);

if ($conn->connect_error){
    die("Conexion fallida: ". $conn->connect_error);
}


$codigo = $_POST['Codigo'];
$nombre = $_POST['NombreProducto'];
$precio = $_POST['PrecioProducto'];
$descripcion = $_POST['DetalleProducto'];
$stock = $_POST['Stock'];
$costo = $_POST['CostoProducto'];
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