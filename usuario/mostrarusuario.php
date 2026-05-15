<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $bdname = "proyectocuba";

    $conexion = new mysqli($servername, $username, $password, $bdname);

    if ($conexion->connect_error){
        die("Conexion fallida: ". $conexion->connect_error);
    }
    $CI = $_GET['CI'];
    $sql="SELECT * FROM productos WHERE CI='$CI'";

    $resultado = $conexion -> query($sql);
    if($resultado -> num_rows > 0){
        while($fila=$resultado->fetch_assoc()){
            echo $fila['CI']." ".$fila["nombre"]." ".$fila["direccion"]." ".$fila["celular"]." ".$fila["rol"]." ".$fila ['estado'];
            $CI=$fila['CI'];
        }
    }
?>