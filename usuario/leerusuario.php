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
        echo $fila ['CI']."<br>".$fila['nombre']."<br>".$fila ['direccion']."<br>".$fila ['celular']."<br>".$fila ['rol']."<br>".$fila ['estado']."<br>";
        $CI=$fila['CI'];
        echo"<a href='actualizarusuario.php?CI=$CI'><button>Editar</button></a>";
        echo "<a href='eliminarusuario.php?CI=$CI'><button>Eliminar</button></a>";
         echo"<a href='mostrarusuario.php?CI=$CI'><button>Mostrar</button></a>";
        

    }
}
echo"</table>"
?>
<a href="crearusuario.php"><button>Nuevo usuario</button></a>
<?php