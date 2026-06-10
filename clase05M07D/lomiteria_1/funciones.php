<?php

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