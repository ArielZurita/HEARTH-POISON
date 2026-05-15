<?php
$servername  = "localhost";
$username = "root";
$password = "";
$bdname = "proyectocuba";

$conn = new mysqli ($servername, $username, $password, $bdname);
if($conn -> connect_error){
    die ("Conexion fallida:".$conn->connect_error);
}
$sql="SELECT * FROM productos";
?>
<style>
//añadan estilos//
</style>

<?php
echo "<table border=2 class=tabla-estilo>";
echo "<td>codigo</td><td>nombre</td><td>precio</td><td>descripcion</td><td>stock</td><td>costo</td>";
$resultado=$conn->query($sql);
if ($resultado->num_rows > 0){
    while($fila=$resultado->fetch_assoc()){
        echo "<tr>";
        echo "<td>".$fila ['codigo']."".$fila['nombre']."".$fila ['precio']."".$fila ['descripcion']."".$fila ['stock']."".$fila ['costo'];
        $codigo=$fila['codigo'];
        echo"</td><td><a href='actualizarproducto.php?codigo=$codigo'><button>Editar</button></a>";
        echo "<a href='eliminarproducto.php?codigo=$codigo'><button>Eliminar</button></a>";
         echo"<a href='mostrarproducto.php?codigo=$codigo'><button>Mostrar</button></a>";
        

    }
}
echo"</table>"
?>
<a href="crearproducto.php"><button>Nuevo producto</button></a>