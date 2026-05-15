<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $bdname = "proyectocuba";

    $conexion = new mysqli($servername, $username, $password, $bdname);

    if ($conexion->connect_error){
        die("Conexion fallida: ". $conexion->connect_error);
    }
    $CI=$_POST['CI'];
    $nombre=$_POST['nombre'];
    $direccion=$_POST['direccion'];
    $celular=$_POST['celular'];
    $rol=$_POST['rol'];
    $estado=$_POST['estado'];

    $sql = "UPDATE productos SET CI = '$CI', nombre = '$nombre', direccion = '$direccion', celular = '$celular', rol = '$rol', estado = '$estado' WHERE CI = $CI";
    if($conexion -> query($sql) == TRUE ){
        echo "El usuario se actualizo: ";
    }
    ?>