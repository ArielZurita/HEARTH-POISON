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

$resultado=$conn->query($sql);
if ($resultado->num_rows > 0){
    while($fila=$resultado->fetch_assoc()){
        echo $fila ['codigo']."<br>".$fila['nombre']."<br>".$fila ['precio']."<br>".$fila ['descripcion']."<br>".$fila ['stock']."<br>".$fila ['costo'];
        $codigo=$fila['codigo'];
        echo"<a href='actualizarproducto.php?codigo=$codigo'><button>Editar</button></a>";
        echo "<a href='eliminarproducto.php?codigo=$codigo'><button>Eliminar</button></a>";
         echo"<a href='mostrarproducto.php?codigo=$codigo'><button>Mostrar</button></a>";
        

    }
}
echo"</table>"
?>
<a href="crearproducto.php"><button>Nuevo producto</button></a>
<?php