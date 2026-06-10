<?php 

$nombre = isset($_GET["nombre"]) ? $_GET["nombre"] : "";
$edad = isset($_GET["edad"]) ? $_GET["edad"]: "";
$especialidad = isset($_GET["especialidad"]) ? $_GET["especialidad"]: "";
$genero = isset($_GET["genero"]) ? $_GET["genero"]: "";

$deporte = isset($_GET["deporte"]) ? $_GET["deporte"]: "";

$pelicula = isset($_GET["pelicula"]) ? $_GET["pelicula"]: "";

$libro = isset($_GET["libro"]) ? $_GET["libro"]: "";
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <title>Form</title>
    </head>
    <body>
        <p> Nombre: <?= $nombre?></p>
        <p> Edad: <?= $edad?></p>
        <p> Especialidad: <?= $especialidad?></p>
        <p> Genero: <?= $genero?></p>
        <p> Gusto: <?= "$libro $deporte $pelicula" ?></p>
        <p><a href="form.php">Volvere</a></p>
    </body>
</html>