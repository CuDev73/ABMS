<?php
 include './funciones.php';
 include "./cabeza.php";
 if (isset ($_REQUEST['idBorrar'])) { //si recibo algo para borrar
     $idBorrar = $_REQUEST['idBorrar'];
     borrar("usuarios", $idBorrar);
 }
 
 $idEditar = isset($_REQUEST['idEditar']) ? $_REQUEST['idEditar'] : "";
 if ($idEditar !=""){
     $p = traerPorID("usuarios", $idEditar);
     $usuario =$p->usuario;
     $contrasena =$p->contrasena;
     $id_perfil =$p->id_perfil;
 }
 if (isset($_REQUEST['guardar'])) {
     $id = $_REQUEST['id'];
     $usuario = $_REQUEST['usuario'];
     $contrasena = $_REQUEST['contrasena'];
     $id_perfil = $_REQUEST['id_perfil'];
     
     if ($usuario != "") { //solo si estos datos no estan vacios
         if ($id == "") { //si esta vacio, es un registro nuevo
             insertarUsuario($usuario,$contrasena,$id_perfil);
         } else {
             actualizarUsuario($usuario,$contrasena,$id_perfil, $id);
         }
     }
    header("Location: abmusuarios.php"); //volvemos a cargar la pagina
 }
 $resultado=traer("usuarios"); //aca traemos los datos de la tabla
 ?>
<h1>USUARIOS</h1>
<table border="1" id="tabla">
     <tr>
         <th>ID</th>           <th>USUARIO</th>    <th>CONTRASENA</th> 
         <th>PERFIL</th>
         <th>EDITAR</th>       <th>BORRAR</th>
     </tr>
     <?php
     while ($a = mysqli_fetch_object($resultado)) {
         $perfil =traerPorID("perfiles", $a->id_perfil)->perfil;
         ?>
     <tr>
         <td><?= $a->id ?></td>                       <td><?= $a->usuario ?></td>   
         <td><?= $a->contrasena ?></td>                <td><?= $perfil ?></td>
         <td><a href="abmusuarios.php?idEditar=<?= $a->id ?>">EDITAR</a></td>
         <td><a href="abmusuarios.php?idBorrar=<?= $a->id ?>">BORRAR</a></td>
     </tr>
     <?php
     }
     ?>
 </table>  
<form method="get" action="abmusuarios.php">
    <?php $operacion = $idEditar == "" ? "AGREGAR" : "ACTUALIZAR" ?>
    <h2><?= $operacion ?></h2>
    <input type="hidden" name="id" value="<?= $idEditar ?>">
        
        <table border="1">
            <tr>
                <td>ID:</td>                     <td><?= $idEditar ?></td>
            </tr>
            
            <tr>
                <td>USUARIO:</td>
                <td><input type="text" name="usuario" value="<?= $usuario ?>"></td>
            </tr>
            <tr>
                <td>CONTRASE&Ntilde;A:</td>
                <td><input type="text" name="contrasena" value="<?= $contrasena ?>"></td>
            </tr>
            <tr>
                <td>ID PERFIL:</td>
                <td>
                    <select name="id_perfil">
                        <?php
                        $resA = traer("perfiles");
                        while ($a =mysqli_fetch_object($resA)) {
                            ?>
                            <option value="<?= $a->id ?>"
                            <?=$id_perfil==$a->id?"selected":"" ?>><?= $a->perfil ?></option>
                            <?php
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <th colspan="2">
                    <input type="submit" name="guardar" value="<?= $operacion ?>">
                </th>
            </tr>
        </table>
</form>
