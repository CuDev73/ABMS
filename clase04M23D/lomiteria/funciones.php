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
    $str = "INSERT INTO clientes (nombre,apellido,ruc,direccion,telefono)
            VALUES ('$nombre','$apellido','$ruc','$direccion','$telefono')";
    mysqli_query(baseDatos(), $str);
}

function actualizarCliente($id,$nombre,$apellido,$ruc,$direccion,$telefono){
    $str = "UPDATE clientes 
            SET nombre='$nombre',
                apellido='$apellido',
                ruc='$ruc',
                direccion='$direccion',
                telefono='$telefono'
            WHERE id=$id";
    mysqli_query(baseDatos(), $str);
}