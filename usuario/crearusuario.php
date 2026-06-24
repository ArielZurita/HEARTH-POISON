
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
    background: #0a0a0a;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.contenedor{
    width: 400px;
    background: rgba(20,20,20,0.95);
    padding: 40px;
    border-radius: 10px;
    border: 10px solid rgba(255, 75, 246, 0.83);
    box-shadow: 0 0 30px rgba(0,0,0,.6);
}

h2{
    text-align: center;
    color: white;
    font-weight: 300;
    letter-spacing: 4px;
    text-transform: uppercase;
    margin-bottom: 30px;
}

label{
    display: block;
    color: #d0d0d0;
    margin-bottom: 8px;
    letter-spacing: 1px;
    text-transform: uppercase;
    font-size: 13px;
}

input{
    width: 100%;
    padding: 14px;
    margin-bottom: 20px;
    box-sizing: border-box;
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.15);
    color: white;
    outline: none;
    transition: all .3s ease;
}

input:focus{
    border-color: white;
    background: rgba(255,255,255,0.08);
}

input::placeholder{
    color: #888;
}

button{
    width: 100%;
    padding: 14px;
    background: transparent;
    border: 1px solid white;
    color: white;
    text-transform: uppercase;
    letter-spacing: 2px;
    cursor: pointer;
    transition: all .3s ease;
}

button:hover{
    background: white;
    color: black;
}

.error{
    color: #ff6b6b;
    font-size: 13px;
    margin-top: -10px;
    margin-bottom: 15px;
    display: none;
}
    </style>
</head>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido</title>
    
    <div class="capa"></div>

   
    <div class="tra">

       <form action="registrousuario.php" method="post" id="CrearUsuario">

    <h2>Bienvenido</h2>

    <label>Carnet de Identidad</label>
    <input type="text" placeholder="CARNET IDENTIDAD" name="CI" id="CI">

    <label>Nombre</label>
    <input type="text" placeholder="NOMBRE(s)" name="Nombre" id="Nombre">

    <label>Dirección</label>
    <input type="text" placeholder="DIRECCIÓN" name="Direccion" id="Direccion">

    <label>Número de Celular</label>
    <input type="number" placeholder="NÚMERO DE CELULAR" name="Numero" id="Numero">

    <label>Rol</label>
    <input type="text" placeholder="ROL" name="Rol" id="Rol">

    <label>Estado</label>
    <input type="text" placeholder="ESTADO" name="Estado" id="Estado">

    <input class="button" type="submit" value="Registrar">

</form>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
   
    document.getElementById("CrearUsuario").addEventListener("submit", function(event) {
        
        event.preventDefault();

        var a = document.getElementById("CI");
        var b = document.getElementById("Nombre");
        var c = document.getElementById("Direccion");
        var d = document.getElementById("Numero");
        var e = document.getElementById("Rol");
        var f = document.getElementById("Estado");
        
        var ex = /^[0-9]*$/;
        var expRegNombre = /^[a-zA-ZÑñÁáÉéÍíÓóÚúÜü\s]+$/;
        var expRegMinuscula=/^[a-zÑñÁáÉéÍíÓóÚúÜü\s]+$/;

       
        function mostrarAlerta(mensaje, elemento) {
            Swal.fire({
                icon: 'error',
                title: '¡Oops!',
                text: mensaje,
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Entendido'
            }).then(() => {
                elemento.focus(); 
            });
        }

   
        if (a.value.trim() == "") {
            mostrarAlerta("El campo Carnet de Identidad no puede ir vacío", a);
            return;
        }
        if (!ex.exec(a.value)) {
            mostrarAlerta("Introduce solo números en el Carnet de Identidad", a);
            return;
        }

       
        if (b.value.trim() == "") {
            mostrarAlerta("El campo Nombre no puede ir vacío", b);
            return;
        }
        if (!expRegNombre.exec(b.value)) {
            mostrarAlerta("Introduce solo letras en el Nombre", b);
            return;
        }

        
        if (c.value.trim() == "") {
            mostrarAlerta("El campo Dirección no puede ir vacío", c);
            return;
        }

        
        if (d.value.trim() == "") {
            mostrarAlerta("El campo Número de Celular no puede ir vacío", d);
            return;
        }
        if (!ex.exec(d.value)) {
            mostrarAlerta("Introduce solo números en el Celular", d);
            return;
        }

    
        if (e.value.trim() == "") {
            mostrarAlerta("El campo Rol no puede ir vacío", e);
            return;
        }
         if (!expRegMinuscula.exec(e.value)) {
            mostrarAlerta("Introduce solo minusculas en el Rol", e);
            return;
        }

        if (f.value.trim() == "") {
            mostrarAlerta("El campo Estado no puede ir vacío", f);
            return;
        }
        if (!expRegNombre.exec(f.value)) {
            mostrarAlerta("Introduce solo letras en el Estado", f);
            return;
        }

       
        this.submit();
    });
</script>
    </div>


</body>
</html>