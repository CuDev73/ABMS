<?php 

include "./funciones.php";

include "./cabeza.php";
$idBorrar = $_REQUEST['idBorrar'];
if(isset($idBorrar)){
    borrar("materiales", $idBorrar);
}

$idEditar = isset($_REQUEST['idEditar'])? $_REQUEST['idEditar'] : "";

if($idEditar != ""){
    $p = traerPorID("materiales", $idEditar);
    $id = $p -> id;
    $descripcion = $p -> descripcion;
    $cantidad = $p -> cantidad;
    $precio = $p -> precio;
}

if(isset($_REQUEST['guardar'])){
    logear("guardando");
    $id = $_REQUEST['id'];
    $descripcion = $_REQUEST['descripcion'];
    $cantidad = $_REQUEST['cantidad'];
    $precio = $_REQUEST['precio'];
    if($empresa != ""){
        if($id == ""){
            logear("Insertando");
            insertarMaterial($descripcion,$cantidad,$precio);
        }else{
            logear("Actualizando");
            actualizarMaterial($descripcion,$cantidad,$precio,$id);
        }
    }
    header("Location: abmmateriales.php");
}

$resultado = traer("materiales");
?>

<table border= "1" >
    <tr>
        <th>ID</th>
        <th>Descripcion</th>
        <th>Cantidad</th>
        <th>Precio</th>
    </tr>

<?php
while ($fila = mysqli_fetch_assoc($resultado)){
?>    
    <tr>
        <td><?= $fila["id"] ?></td>
        <td><?= $fila["descripcion"] ?></td>
        <td><?= $fila["cantidad"] ?></td>
        <td><?= $fila["precio"] ?></td>
        <td><a href="abmmateriales.php?idBorrar=<?= $fila['id']?>">Delete</a></td>
        <td><a href="abmmateriales.php?idEditar=<?= $fila['id']?>">Editar</a></td>
    </tr>
<?php } ?>
</table>



<form method="get" action="abmmateriales.php">
    <?php $operacion = $idEditar == ""? "Agregar": "Actualizar" ?>
    <h2><?= $operacion ?></h2>
    <input type="hidden" name="id" value="<?= $idEditar?>">
    
    <table border="1">
        <tr>
            <td>ID:</td>
            <td><?= $idEditar ?></td>
        </tr>
        <tr>
            <td>Descripcion:</td>
            <td><input type="text" name="descripcion" value="<?= $descripcion?>"></td>
        </tr>
        <tr>
            <td>Cantidad:</td>
            <td><input type="text" name="cantidad" value="<?= $cantidad ?>"></td>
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

    

