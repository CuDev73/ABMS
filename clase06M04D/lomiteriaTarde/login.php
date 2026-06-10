<?php

include("./funciones.php");


$usuario = $_POST["usuario"];
$contrasena = $_POST["contrasena"];


if( isset($usuario) && isset($contrasena) ){
    $_SESSION["usuario"] = $usuario;
    if(validarLogin($usuario,$contrasena) == 1){
        header("Location: index.php");
    }else{
        echo "<h1>hola pusiste mal seguro, aun no tenemos para recuperar tu contrasena y esas cosas no s{e si hagamos pero igual no se capaz quien sabe tengo depresion no tengo amigos, no tengo amigos ni nadie</h1>";
    }
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST" action="">
        <table>
            <tr>
                <th>USUARIO</th>
                <td><input type="text" name="usuario"></td>
            </tr>
            <tr>
                <th>CONTRASE&Ntilde;A</th>
                <td><input type="password" name="contrasena"></td>
            </tr>
            <tr>
                <td colspan="2"><input type="submit" value="Ingresar"></td>
            </tr>
        </table>
    </form>    
</body>
</html>