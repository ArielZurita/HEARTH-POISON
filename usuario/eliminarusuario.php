<?php
$servername = "localhost";
$username = "root";
$password = "";
$bdname = "proyectocuba";

$conexion = new mysqli($servername, $username,$password,$bdname);

if($conexion -> connect_error){
    echo "Hubo un error";
}
$CI = $_GET['CI'];
$sql = "DELETE FROM productos WHERE CI = '$CI'";
if ($conexion->query($sql) === TRUE) {
    echo "Producto eliminado correctamente.";
}
 else {
    echo "Error: " . $conexion->error;
}
?>