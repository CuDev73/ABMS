
<?php 

include "./funciones.php";

$idBorrar = $_REQUEST['idBorrar'];
if(isset($idBorrar)){
    borrar("usuarios", $idBorrar);
}

$idEditar = isset($_REQUEST['idEditar'])? $_REQUEST['idEditar'] : "";
if($idEditar != ""){
    $p = traerPorID("usuarios", $idEditar);
    $usuario = $p -> usuario;
    $contrasena = $p -> contrasena;
    $id_perfil = $p -> id_perfil;
}

if(isset($_REQUEST['guardar'])){
    $id = $_REQUEST['id'];
    $usuario = $_REQUEST['usuario'];
    $contrasena = $_REQUEST['contrasena'];
    $id_perfil = $_REQUEST['id_perfil'];
    if($usuario != ""){
        if($id == ""){ 
            insertarUsuario($usuario,$contrasena,$id_perfil);
        }else{
            actualizarUsuario($usuario,$contrasena,$id_perfil,$id);
        }
    }
    header("Location: abmusuarios.php");
}

$resultado = traer("usuarios");
?>

<table border= "1" >
    <tr>
        <th>ID</th>
        <th>USUARIO</th>
        <th>CONTRASEÑA</th>
        <th>PERFIL</th>
        <th>BORRAR</th>
        <th>EDITAR</th>
    </tr>

<?php
    while ($a = mysqli_fetch_object($resultado)){
        $perfil = traerPorID("perfiles", $a->id_perfil) -> perfil;
?>    
    <tr>
        <td><?= $a -> id ;?></td>
        <td><?= $a -> usuario;?></td>  
        <td><?= $a -> contrasena;?></td>
        <td><?= $perfil ;?></td>
        <td><a href="abmusuarios.php?idBorrar=<?= $a->id;?>">Eliminar</a></td>
        <td><a href="abmusuarios.php?idEditar=<?= $a->id;?>">Editar</a></td>
    </tr>
<?php } ?>
</table>



<form method="get" action="abmusuarios.php">
    <?php $operacion = $idEditar == ""? "Agregar": "Actualizar" ;?>
    <h2><?= $operacion ;?></h2>
    <input type="hidden" name="id" value="<?= $idEditar?>">
    
    <table border="1">
        <tr>
            <td>ID:</td>
            <td><?= $idEditar ?></td>
        </tr>
        <tr>
            <td>Usuario:</td>
            <td><input type="text" name="usuario" value="<?= $usuario ;?>"></td>
        </tr>
        <tr>
            <td>Contraseña:</td>
            <td><input type="text" name="contrasena" value="<?= $contrasena ;?>"></td>
        </tr>
        <tr>
            <td>Perfil:</td>
            <td>
                <select name="id_perfil">
                    <?php
                    $resA = traer("perfiles");
                    while ($a = mysqli_fetch_object($resA)){
                    ?>    
                    <option value="<?= $a->perfil ?>"<?= id_perfil==$a->perfil?"selected":"" ?> > <?= $a->perfil ;?> </option>
                    <?php } ?>
                </select>
            </td>
        </tr>
        <tr>
            <td colspan="2"><input type="submit" name="guardar" value="<?= $operacion ?>"></td>
        </tr>
    </table>
</form>

    

