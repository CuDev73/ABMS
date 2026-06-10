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

function insertarCliente($perfil){
    $str = "INSERT INTO perfiles(perfil) VALUES ('$perfil')";
    logear($str);
    mysqli_query(baseDatos(), $str);
}

function actualizarCliente($id,$perfil){
    $str = "UPDATE perfiles SET perfil='$perfil' WHERE id=$id ";
    logear($str);
    mysqli_query(baseDatos(), $str);
}
