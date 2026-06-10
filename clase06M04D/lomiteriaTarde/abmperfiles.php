<?php 

include "./funciones.php";

include "./cabeza.php";
$idBorrar = $_REQUEST['idBorrar'];
if(isset($idBorrar)){
    borrar("perfiles", $idBorrar);
}

$idEditar = isset($_REQUEST['idEditar'])? $_REQUEST['idEditar'] : "";

if($idEditar != ""){
    $p = traerPorID("perfiles", $idEditar);
    $id = $p -> id;
    $perfil = $p -> perfil;
}

if(isset($_REQUEST['guardar'])){
    $id = $_REQUEST['id'];
    $perfil = $_REQUEST['perfil'];
    if($perfil != ""){
        if($id == ""){
            logear("Insertando");
            insertarPerfil($perfil);
        }else{
            logear("Actualizando");
            actualizarPerfil($id,$perfil);
        }
    }
    header("Location: abmperfiles.php");
}

$resultado = traer("perfiles");
?>

<table border= "1" >
    <tr>
        <th>ID</th>
        <th>PERFIL</th>
        <th>ELIMINAR</th>
        <th>INSERTAR</th>
    </tr>

<?php
while ($fila = mysqli_fetch_assoc($resultado)){
?>    
    <tr>
        <td><?= $fila["id"] ?></td>
        <td><?= $fila["perfil"] ?></td>
        <td><a href="abmperfiles.php?idBorrar=<?= $fila['id']?>">Delete</a></td>
        <td><a href="abmperfiles.php?idEditar=<?= $fila['id']?>">Editar</a></td>
    </tr>
<?php } ?>
</table>



<form method="get" action="abmperfiles.php">
    <?php $operacion = $idEditar == ""? "Agregar": "Actualizar" ?>
    <h2><?= $operacion ?></h2>
    <input type="hidden" name="id" value="<?= $idEditar?>">
    
    <table border="1">
        <tr>
            <td>ID:</td>
            <td><?= $idEditar ?></td>
        </tr>
        <tr>
            <td>Nombre Perfil:</td>
            <td><input type="text" name="perfil" value="<?= $perfil ?>"></td>
        </tr>
            <td colspan="2"><input type="submit" name="guardar" 
                                   value="<?= $operacion ?>"></td>
        </tr>
    </table>
</form>

    

<?php




