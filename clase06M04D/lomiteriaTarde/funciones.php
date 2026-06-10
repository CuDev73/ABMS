<?php

session_start();

error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_WARNING);

function baseDatos(){
    return mysqli_connect("localhost", "root", "", "lomiteria");
}

function traer($tabla){
    $str = "select * from $tabla";
    $resul = mysqli_query(baseDatos(), $str);
    return $resul;
}

function traerPorID($tabla,$id){
    $str = "select * from $tabla where id = $id";
    logear($str);
    $result = mysqli_query(baseDatos(), $str);
    return mysqli_fetch_object($result);
    
}

function borrar($tabla,$id){
    $str = "DELETE  FROM $tabla WHERE id = $id";
    mysqli_query(baseDatos(), $str);
}

function logear($text){
    echo '<script type="text/javascript">console.log("'.$text.'")</script>';
}

function insertarCliente($nombre,$apellido,$ruc,$direccion,$telefono){
    $str = "INSERT INTO clientes(nombre,apellido,ruc,direccion,telefono) VALUES ('$nombre','$apellido','$ruc','$direccion','$telefono'  )";
    logear($str);
    mysqli_query(baseDatos(), $str);
}

function actualizarCliente($id,$nombre,$apellido,$ruc,$direccion,$telefono){
    $str = "UPDATE clientes SET nombre='$nombre',apellido='$apellido',ruc='$ruc',direccion='$direccion',telefono='$telefono'  WHERE id=$id ";
    logear($str);
    mysqli_query(baseDatos(), $str);
}
function actualizarPerfil($id,$perfil){
    $str = "UPDATE perfiles SET perfil='$perfil' WHERE id=$id ";
    logear($str);
    mysqli_query(baseDatos(), $str);
}
function insertarPerfil($perfil){
    $str = "INSERT INTO perfiles(perfil) VALUES ('$perfil')";
    logear($str);
    mysqli_query(baseDatos(), $str);
}

function insertarProducto($producto,$precio){
    $str = "INSERT INTO productos(producto,precio) VALUES ('$producto','$precio')";
    logear($str);
    mysqli_query(baseDatos(), $str);
}

function actualizarProducto($id,$producto,$precio){
    $str = "UPDATE productos SET producto='$producto', precio = '$precio' WHERE id=$id ";
    logear($str);
    mysqli_query(baseDatos(), $str);
}

function insertarUsuario($usuario,$contrasena,$id_perfil){
    $str = "insert into usuarios (usuario,contrasena,id_perfil) values ('$usuario','$contrasena','$id_perfil')";
    logear($str);
    mysqli_query (baseDatos(), $str);
}

function actualizarUsuario($usuario,$contrasena,$id_perfil,$id){
    $str = "update usuarios set usuario='$usuario',contrasena = '$contrasena', id_perfil='$id_perfil' where id=$id";
    logear($str);
    mysqli_query (baseDatos(), $str);
}

function insertarProveedor($empresa,$telefono,$direccion){
    $str = "INSERT INTO proveedores(empresa,telefono,direccion) VALUES ('$empresa','$telefono','$direccion')";
    logear($str);
    mysqli_query(baseDatos(), $str);
}

function actualizarProveedor($id,$empresa,$telefono,$direccion){    
    $str = "UPDATE proveedores SET empresa='$empresa',telefono='$telefono',direccion='$direccion'  WHERE id=$id ";
    logear($str);
    mysqli_query(baseDatos(), $str);    
}
        
function validarLogin($usuario,$contrasena){
    $str = "SELECT COUNT(*) AS conteo FROM usuarios WHERE usuario='$usuario' AND contrasena='$contrasena'";
    $result= mysqli_query(baseDatos(),$str);
    return mysqli_fetch_object($result)->conteo;
}

function insertarMaterial($descripcion,$cantidad,$precio){
    $str = "INSERT INTO materiales (descripcion,cantidad,precio) VALUES ('$descripcion','$cantidad','$precio')";
    logear($str);
    mysqli_query(baseDatos(), $str);
}

function actualizarMaterial($id,$descripcion,$cantidad,$precio){    
    $str = "UPDATE materiales SET descripcion='$descripcion',cantidad='$cantidad', precio='$precio'  WHERE id=$id ";
    logear($str);
    mysqli_query(baseDatos(), $str);    
}


?>