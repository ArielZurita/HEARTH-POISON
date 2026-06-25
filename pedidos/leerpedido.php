<?php
$servername = "localhost";
$username = "root";
$password = "";
$bdname = "proyetocuba";

$conn = new mysqli($servername, $username, $password, $bdname);

if ($conn->connect_error) {
    die("Conexion fallida: " . $conn->connect_error);
}

$sql = "SELECT * FROM Pedidos";
?>
<?php include '../header.php'; ?>

<div class="contenedor">

    <h1>Gestión de Pedidos</h1>
    <p class="subtitulo">Lista completa de pedidos registrados</p>

<?php

echo "<table class='tabla-estilo'>";

echo "
<tr>
    <th>Id</th>
    <th>Nombre</th>
    <th>Fecha</th>
    <th>Estado</th>
    <th>Nombre Vendedor</th>
    <th>Acciones</th>
</tr>
";

$resultado = $conn->query($sql);

if ($resultado->num_rows > 0){

    while($fila = $resultado->fetch_assoc()){

        $id = $fila['id'];

        echo "<tr>";

        echo "
        <td>".$fila['id']."</td>
        <td>".$fila['Nombre']."</td>
        <td>".$fila['Fecha']."</td>
        <td>".$fila['Estado']."</td>
        <td>".$fila['nombre_vendedor']."</td>

        <td>
            <a href='actualizarpedido.php?id=$id'>
                <button class='editar'>Editar</button>
            </a>

            

            <a href='../carrito/miCarrito.php?idPedido=$id'>
                <button class='mostrar'>Mostrar</button>
            </a>
             <a href='eliminarpedido.php?id=$id'>
                <button class='eliminar'>Eliminar</button>
            </a>
        </td>
        ";

        echo "</tr>";
    }
}

echo "</table>";
?>

<div class="boton-centro">
    <a href="crearpedido.php">
        <button class="nuevo">Nuevo Pedido</button>
    </a>
</div>

</div>