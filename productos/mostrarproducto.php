<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $bdname = "proyectocuba";

    $conexion = new mysqli($servername, $username, $password, $bdname);

    if ($conexion->connect_error){
        die("Conexion fallida: ". $conexion->connect_error);
    }
    $codigo = $_GET['codigo'];
    $sql="SELECT * FROM productos WHERE codigo='$codigo'";

    $resultado = $conexion -> query($sql);
    if($resultado -> num_rows > 0){
        while($fila=$resultado->fetch_assoc()){
            echo $fila['codigo']." ".$fila["nombre"]." ".$fila["precio"]." ".$fila["descripcion"]." ".$fila["stock"]." ".$fila ['costo'];
            $codigo=$fila['codigo'];
        }
    }
?>