<?php
$servername = "localhost";
$username = "root";
$password = "";
$bdname = "proyetocuba";

$conexion = new mysqli($servername, $username, $password, $bdname);

if($conexion->connect_error){
    die("Conexion fallida: ".$conexion->connect_error);
}

$id = $_POST['id'];
$Nombre = $_POST['Nombre'];
$Fecha = $_POST['Fecha'];
$Estado = $_POST['Estado'];
$nombre_vendedor = $_POST['nombre_vendedor'];

$sql = "UPDATE pedidos SET 
nombre='$Nombre',
fecha='$Fecha',
estado='$Estado',
nombre_vendedor='$nombre_vendedor'
WHERE id='$id'";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Actualizar Pedido</title>



</head>
<body>
<?php include '../header.php'; ?>
<div class="contenedor">

<?php
if($conexion->query($sql) == TRUE){
    echo "<p>El pedido se actualizó con éxito.</p>";
}else{
    echo "<p>No se pudo actualizar el pedido.</p>";
}
?>

<a class="boton" href="leerpedido.php">Volver a Pedidos</a>

</div>

</body>
