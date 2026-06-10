<?php 

include "./funciones.php";

include "./cabeza.php";
$idBorrar = $_REQUEST['idBorrar'];
if(isset($idBorrar)){
    borrar("proveedores", $idBorrar);
}

$idEditar = isset($_REQUEST['idEditar'])? $_REQUEST['idEditar'] : "";

if($idEditar != ""){
    $p = traerPorID("proveedores", $idEditar);
    $id = $p -> id;
    $empresa = $p -> empresa;
    $telefono = $p -> telefono;
    $direccion = $p -> direccion;
}

if(isset($_REQUEST['guardar'])){
    logear("guardando");
    $id = $_REQUEST['id'];
    $empresa = $_REQUEST['empresa'];
    $telefono = $_REQUEST['telefono'];
    $direccion = $_REQUEST['direccion'];
    if($empresa != ""){
        if($id == ""){
            logear("Insertando");
            insertarProveedor($empresa,$telefono,$direccion);
        }else{
            logear("Actualizando");
            actualizarProveedor($id,$empresa,$telefono,$direccion);
        }
    }
    header("Location: abmproveedores.php");
}

$resultado = traer("proveedores");
?>

<table border= "1" >
    <tr>
        <th>ID</th>
        <th>NOMBRE</th>
        <th>APELLIDO</th>
        <th>RUC</th>
        <th>DIRECCION</th>
        <th>TELEFONO</th>
        <th>BORRAR</th>
        <th>EDITAR</th>
    </tr>

<?php
while ($fila = mysqli_fetch_assoc($resultado)){
?>    
    <tr>
        <td><?= $fila["id"] ?></td>
        <td><?= $fila["empresa"] ?></td>
        <td><?= $fila["telefono"] ?></td>
        <td><?= $fila["direccion"] ?></td>
        <td><?= $fila["direccion"] ?></td>
        <td><?= $fila["telefono"] ?></td>
        <td><a href="abmproveedores.php?idBorrar=<?= $fila['id']?>">Delete</a></td>
        <td><a href="abmproveedores.php?idEditar=<?= $fila['id']?>">Editar</a></td>
    </tr>
<?php } ?>
</table>



<form method="get" action="abmproveedores.php">
    <?php $operacion = $idEditar == ""? "Agregar": "Actualizar" ?>
    <h2><?= $operacion ?></h2>
    <input type="hidden" name="id" value="<?= $idEditar?>">
    
    <table border="1">
        <tr>
            <td>ID:</td>
            <td><?= $idEditar ?></td>
        </tr>
        <tr>
            <td>Empresa:</td>
            <td><input type="text" name="empresa" value="<?= $empresa ?>"></td>
        </tr>
        <tr>
            <td>Telefono:</td>
            <td><input type="text" name="telefono" value="<?= $telefono ?>"></td>
        </tr>
        <tr>
            <td>Direccion:</td>
            <td><input type="text" name="direccion" value="<?= $direccion ?>"></td>
        </tr>
            <td colspan="2"><input type="submit" name="guardar" 
                                   value="<?= $operacion ?>"></td>
        </tr>
    </table>
</form>

    

