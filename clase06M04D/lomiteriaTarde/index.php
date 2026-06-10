<?php
include "funciones.php";

?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>LOGIN</title>
    </head>
    <body>
        <?php
        echo "Bienvenido: ".$_SESSION["usuario"];
        include 'cabeza.php';
        ?>
    </body>
</html>
