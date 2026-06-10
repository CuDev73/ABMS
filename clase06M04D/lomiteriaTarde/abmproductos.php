<?php 

include "./funciones.php";

include "./cabeza.php";
$idBorrar = $_REQUEST['idBorrar'];
if(isset($idBorrar)){
    borrar("productos", $idBorrar);
}

$idEditar = isset($_REQUEST['idEditar'])? $_REQUEST['idEditar'] : "";

if($idEditar != ""){
    $p = traerPorID("productos", $idEditar);
    $id = $p -> id;
    $producto = $p -> producto;
    $precio = $p -> precio;
}

if(isset($_REQUEST['guardar'])){
    $id = $_REQUEST['id'];
    $producto = $_REQUEST['producto'];
    $precio = $_REQUEST['precio'];
    if($precio != "" && $producto != ""){
        if($id == ""){
            logear("Insertando");
            insertarProducto($producto,$precio);
        }else{
            logear("Actualizando");
            actualizarProducto($id,$producto,$precio);
        }
    }
    header("Location: abmproductos.php");
}

$resultado = traer("productos");
?>

<table border= "1" >
    <tr>
        <th>ID</th>
        <th>PRODUCTOS</th>
        <th>PRECIOS</th>
        <th>ELIMINAR</th>
        <th>INSERTAR</th>
    </tr>

<?php
while ($fila = mysqli_fetch_assoc($resultado)){
?>    
    <tr>
        <td><?= $fila["id"] ?></td>
        <td><?= $fila["producto"] ?></td>
        <td><?= $fila["precio"] ?></td>
        <td><a href="abmproductos.php?idBorrar=<?= $fila['id']?>">Delete</a></td>
        <td><a href="abmproductos.php?idEditar=<?= $fila['id']?>">Editar</a></td>
    </tr>
<?php } ?>
</table>



<form method="get" action="abmproductos.php">
    <?php $operacion = $idEditar == ""? "Agregar": "Actualizar" ?>
    <h2><?= $operacion ?></h2>
    <input type="hidden" name="id" value="<?= $idEditar?>">
    
    <table border="1">
        <tr>
            <td>ID:</td>
            <td><?= $idEditar ?></td>
        </tr>
        <tr>
            <td>Nombre Producto:</td>
            <td><input type="text" name="producto" value="<?= $producto ?>"></td>
        </tr>
        <tr>
            <td>Precio:</td>
            <td><input type="text" name="precio" value="<?= $precio ?>"></td>
        </tr>
            <td colspan="2"><input type="submit" name="guardar" 
                                   value="<?= $operacion ?>"></td>
        </tr>
    </table>
</form>

    

