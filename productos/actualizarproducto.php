<?php     
$servername  = "localhost";
$username = "root";
$password = "";
$bdname = "proyetocuba";
$conn = new mysqli ($servername, $username, $password, $bdname);
if($conn -> connect_error){
    die ("Conexion fallida:".$conn->connect_error);
}
$codigo=$_GET['codigo'];
$sql="SELECT * FROM productos WHERE codigo='$codigo'";
$resultado=$conn->query($sql);
    if($resultado->num_rows > 0){
        while($fila=$resultado->fetch_assoc()){
            $nombre=$fila['nombre'];
            $precio=$fila['precio'];
            $descripcion=$fila['descripcion'];
            $stock=$fila['stock'];
            $costo=$fila['costo'];
        }
    }
?>

<!DOCTYPE html>
<!-- aqui html -->



















?>
