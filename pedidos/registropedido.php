<?php
$servername = "localhost";
$username = "root";
$password = "";
$bdname = "proyetocuba";

$conn = new mysqli($servername, $username, $password, $bdname);

if($conn->connect_error){
    die("Conexion fallida: ".$conn->connect_error);
}

$Nombre = $_POST['Nombre'];
$Fecha = $_POST['Fecha'];
$Estado = $_POST['Estado'];
$nombre_vendedor = $_POST['nombre_vendedor'];

$sql = "INSERT INTO Pedidos 
(Nombre, Fecha, Estado, nombre_vendedor) VALUES 
('$Nombre','$Fecha','$Estado','$nombre_vendedor')";

if($conn->query($sql)){
    header("location:../carrito/miCarrito.php?idPedido=".$conn->insert_id);
}else{
    echo "Error: " . $conn->error;
}

$conn->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registrar Pedido</title>



</head>
<body>
  <?php include '../header.php'; ?>

<div class="contenedor">

<?php



$conn->close();

?>

<a class="boton" href="leerpedido.php">Volver a Pedidos</a>

</div>

</body>
</html>
