<?php     
$servername  = "localhost";
$username = "root";
$password = "";
$bdname = "proyetocuba";
$conn = new mysqli ($servername, $username, $password, $bdname);
if($conn -> connect_error){
    die ("Conexion fallida:".$conn->connect_error);
}
$CI=$_GET['CI'];
$sql="SELECT * FROM productos WHERE CI='$CI'";
$resultado=$conn->query($sql);
    if($resultado->num_rows > 0){
        while($fila=$resultado->fetch_assoc()){
            $CI=$fila['CI'];                                             
            $nombre=$fila['nombre'];
          $direccion=$fila['direccion'];
            $celular=$fila['celular'];
            $rol=$fila['rol'];
            $estado=$fila['estado'];
        }
    }
?>
