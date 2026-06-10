<?php 

include "./funciones.php";

$idBorrar = $_REQUEST['idBorrar'];
if(isset($idBorrar)){
    borrar("clientes", $idBorrar);
}

$idEditar = isset($_REQUEST['idEditar'])? $_REQUEST['idEditar'] : "";
$idEditar = $_REQUEST['idEditar'] ?? "";
$id = "";
$nombre = "";
$apellido = "";
$ruc = "";
$direccion = "";
$telefono = "";

if($idEditar != ""){
    $p = traerPorID("clientes", $idEditar);
    $id = $p -> id;
    $nombre = $p -> nombre; 
    $apellido = $p -> apellido;
    $ruc = $p -> ruc;
    $direccion = $p -> direccion;
    $telefono = $p -> telefono;
}

if(isset($_REQUEST['guardar'])){
    $id = $_REQUEST['id'];
    $nombre = $_REQUEST['nombre'];
    $apellido = $_REQUEST['apellido'];
    $ruc = $_REQUEST['ruc'];
    $direccion = $_REQUEST['direccion'];
    $telefono = $_REQUEST['telefono'];
    if($nombre != ""){
        if($id == ""){
            logear("Insertando");
            insertarCliente($nombre,$apellido,$ruc,$direccion,$telefono);
        }else{
            logear("Actualizando");
            actualizarCliente($id,$nombre,$apellido,$ruc,$direccion,$telefono);
        }
    }
    header("Location: abmclientes.php");
}

$resultado = traer("clientes");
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
        <td><?= $fila["nombre"] ?></td>
        <td><?= $fila["apellido"] ?></td>
        <td><?= $fila["ruc"] ?></td>
        <td><?= $fila["direccion"] ?></td>
        <td><?= $fila["telefono"] ?></td>
        <td><a href="abmclientes.php?idBorrar=<?= $fila['id']?>">Delete</a></td>
        <td><a href="abmclientes.php?idEditar=<?= $fila['id']?>">Editar</a></td>
    </tr>
<?php } ?>
</table>



<form method="get" action="abmclientes.php">
    <?php $operacion = $idEditar == ""? "Agregar": "Actualizar" ?>
    <h2><?= $operacion ?></h2>
    <input type="hidden" name="id" value="<?= $idEditar?>">
    
    <table border="1">
        <tr>
            <td>ID:</td>
            <td><?= $idEditar ?></td>
        </tr>
        <tr>
            <td>Nombre:</td>
            <td><input type="text" name="nombre" value="<?= $nombre ?>"></td>
        </tr>

        <tr>
            <td>Apellido:</td>
            <td><input type="text" name="apellido" value="<?= $apellido ?>"></td>
        </tr>

        <tr>
            <td>Ruc:</td>
            <td><input type="text" name="ruc" value="<?= $ruc ?>"></td>
        </tr>

        <tr>
            <td>Direccion:</td>
            <td><input type="text" name="direccion" value="<?= $direccion ?>"></td>
        </tr>

        <tr>
            <td>Telefono:</td>
            <td><input type="text" name="telefono" value="<?= $telefono ?>"></td>
        </tr>
        <tr>
            <td colspan="2"><input type="submit" name="guardar" value="<?= $operacion ?>"></td>
        </tr>
    </table>
</form>

    

