
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuarios</title>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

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

    <div class="contenedor">

        <h2>Crear Usuario</h2>

        <form id="formulario" action="registrousuario.php" method="POST">

            <label>CI</label>
            <input type="text" name="codigo" id="codigo">
            <div class="error">Ingrese su CI</div>

            <label>Nombre</label>
            <input type="text" name="nombre" id="nombre">
            <div class="error">Ingrese el nombre</div>

            <label>Direccion</label>
            <input type="text" name="descripcion" id="descripcion">
            <div class="error">Ingrese la dirección</div>

            <label>Celular</label>
            <input type="number" name="celular" id="celular">
            <div class="error">Ingrese el número de celular</div>

            <label>Rol</label>
            <input type="text" name="rol" id="rol">
            <div class="error">Ingrese el rol</div>

            <label>Estado</label>
            <input type="text" name="estado" id="estado">
            <div class="error">Ingrese el estado</div>

            <button type="submit">Guardar Usuario</button>

        </form>

    </div>

  <script>

$(document).ready(function(){

    $("#formulario").submit(function(e){

        var codigo = $("#codigo").val();
        var nombre = $("#nombre").val();
        var descripcion = $("#descripcion").val();
        var celular = $("#celular").val();
        var rol = $("#rol").val();
        var estado = $("#estado").val();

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

        if(celular == ""){
            $("#errorCelular").show();
            validar = false;
        }else{
            $("#errorCelular").hide();
        }

        if(rol == ""){
            $("#errorRol").show();
            validar = false;
        }else{
            $("#errorRol").hide();
        }

        if(estado == ""){
            $("#errorEstado").show();
            validar = false;
        }else{
            $("#errorEstado").hide();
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
</html>
