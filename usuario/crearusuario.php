<?php
$servername = "localhost";
$username = "root";
$password = "";
$bdname = "proyectocuba";

<<<<<<< HEAD
   $conexion = new mysqli($servername, $username,$password,$bdname);

    if($conexion->error){
        echo "Hubo un error al conectar a la base de datos";
    }
    $CI=$_POST ['CI']
    $nombre=$_POST['nombre'];
    $direccion=$_POST['direccion'];
    $celular=$_POST['celular'];
    $rol=$_POST['rol'];
    $estado=$_POST['estado'];

    $sql = "INSERT INTO usuario(CI, nombre, direccion, celular, rol, estado)
            VALUES ('$CI','$nombre','$direccion','$celular','$rol','$estado')";

    if ($conexion->query($sql) === TRUE){
        echo "Se registró correctamente";
    }
    else{
        echo $conexion->error;
    }
=======
$conn = new mysqli($servername, $username, $password, $bdname);

if ($conexion->connect_error) {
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

    $sql = "INSERT INTO productos(codigo, nombre, descripcion, precio, costo, stock)
            VALUES ('$codigo','$nombre','$descripcion','$precio','$costo','$stock')";

    if ($conexion->query($sql) === TRUE) {
        echo "Se registró correctamente";
    } else {
        echo $conexion->error;
    }
}
>>>>>>> d3f63e2869b45b5f36673d659462645eb6991b89
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
<<<<<<< HEAD
    <title>Registro de Usuarios</title>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
=======
    <title>Registro de Perfumes</title>

    <script src="https://code.jquery.com/jquery-3.6.3.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.js"></script>
>>>>>>> d3f63e2869b45b5f36673d659462645eb6991b89

    <style>
        body{
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(to right, #f8d7e3, #f3c4d6);
        }

        .contenedor{
            width: 400px;
            margin: 50px auto;
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.2);
        }

        h2{
            text-align: center;
            color: #c2185b;
        }

        label{
            color: #880e4f;
            font-weight: bold;
        }

        input{
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            outline: none;
        }

        input:focus{
            border: 1px solid #e91e63;
        }

        button{
            width: 100%;
            padding: 12px;
            border: none;
            background: #e91e63;
            color: white;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover{
            background: #c2185b;
        }

        .error{
            color: red;
            font-size: 13px;
            display: none;
            margin-top: -10px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<<<<<<< HEAD
    <div class="contenedor">

        <h2>Registro de Perfumes</h2>

        <form id="formulario" action="registro.php" method="POST">

            <label>CI</label>
            <input type="text" name="codigo" id="codigo">
            <div class="error">Ingrese su CI</div>

            <label>Nombre</label>
            <input type="text" name="nombre" id="nombre">
            <div class="error">Ingrese el nombre</div>

            <label>Direccion</label>
            <input type="text" name="descripcion" id="descripcion">
            <div class="error">Ingrese la dirección</div>

            <label>Precio</label>
            <input type="number" name="precio" id="precio">
            <div class="error">Ingrese el precio</div>

            <label>Costo</label>
            <input type="number" name="costo" id="costo">
            <div class="error">Ingrese el costo</div>

            <label>Stock</label>
            <input type="number" name="stock" id="stock">
            <div class="error">Ingrese el stock</div>

            <button type="submit">Guardar Perfume</button>

        </form>

    </div>

  <script>
=======
<div class="contenedor">

    <h2>Registro de Perfumes</h2>

    <form id="formulario" action="" method="POST">

        <label>Código</label>
        <input type="text" name="codigo" id="codigo">
        <div class="error" id="errorCodigo">Ingrese el código</div>

        <label>Nombre</label>
        <input type="text" name="nombre" id="nombre">
        <div class="error" id="errorNombre">Ingrese el nombre</div>

        <label>Descripción</label>
        <input type="text" name="descripcion" id="descripcion">
        <div class="error" id="errorDescripcion">Ingrese la descripción</div>

        <label>Precio</label>
        <input type="number" name="precio" id="precio">
        <div class="error" id="errorPrecio">Ingrese el precio</div>

        <label>Costo</label>
        <input type="number" name="costo" id="costo">
        <div class="error" id="errorCosto">Ingrese el costo</div>

        <label>Stock</label>
        <input type="number" name="stock" id="stock">
        <div class="error" id="errorStock">Ingrese el stock</div>

        <button type="submit">Guardar Perfume</button>

    </form>

</div>

<script>
>>>>>>> d3f63e2869b45b5f36673d659462645eb6991b89

$(document).ready(function(){

    $("#formulario").submit(function(e){

        var codigo = $("#codigo").val();
        var nombre = $("#nombre").val();
        var descripcion = $("#descripcion").val();
        var precio = $("#precio").val();
        var costo = $("#costo").val();
        var stock = $("#stock").val();

        var validar = true;

        if(codigo == ""){
            $("#errorCodigo").show();
            validar = false;
        }else{
            $("#errorCodigo").hide();
        }

        if(nombre == ""){
            $("#errorNombre").show();
            validar = false;
        }else{
            $("#errorNombre").hide();
        }

        if(descripcion == ""){
            $("#errorDescripcion").show();
            validar = false;
        }else{
            $("#errorDescripcion").hide();
        }

        if(precio == ""){
            $("#errorPrecio").show();
            validar = false;
        }else{
            $("#errorPrecio").hide();
        }

        if(costo == ""){
            $("#errorCosto").show();
            validar = false;
        }else{
            $("#errorCosto").hide();
        }

        if(stock == ""){
            $("#errorStock").show();
            validar = false;
        }else{
            $("#errorStock").hide();
        }

        if(validar == false){
            e.preventDefault();
        }

    });

});

</script>

</body>
<<<<<<< HEAD
</html>
=======
</html>
>>>>>>> d3f63e2869b45b5f36673d659462645eb6991b89
