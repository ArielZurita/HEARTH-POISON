<?php
$servername = "localhost";
$username = "root";
$password = "";
$bdname = "proyectocuba";

$conexion = new mysqli($servername, $username,$password,$bdname);

if($conexion -> connect_error){
    echo "Hubo un error";
}
$codigo = $_GET['codigo'];
$sql = "DELETE FROM productos WHERE codigo = '$codigo'";
if ($conexion->query($sql) === TRUE) {
    echo "Producto eliminado correctamente.";
}
 else {
    echo "Error: " . $conexion->error;
}
?>