<!DOCTYPE html>
<html lang="es">
    <head>
        <title>Formulario</title>
        <meta charset="UTF-8">
        
    </head>
    <body>
        <form method="get" action="index.php">
            <p>
                <label>Nombre: <input type="text" name="nombre"></label>
            </p>
            <p>
                <label>Edad: <input type="number" name="edad"></label>
            </p>
            <p>
                <select name="especialidad">
                    <option value="Sin especialidad">Sin especialidad</option>
                    <option value="Informatica">Informatica</option>
                    <option value="Electronica">Electronica</option>
                </select>
            </p>
            <p>
                <label>Femenino:<input type="radio" name="genero" value="Femenino"></label>
                <label>Masculino:<input type="radio" name="genero" value="Masculino"></label>
            </p>
            <p>
                <label>Pelicula: <input type="checkbox" name="pelicula" value="pelicula"></label>
            </p>
            <p>
                <label>Libro<input type="checkbox" name="libro" value="libro"></label>
            </p>
            <p>
                <label>Deporte<input type="checkbox" name="deporte" value="deporte"></label>
            </p>
            <p><input type="submit" value="Envie pe"></p>
            
        </form>
    </body>
</html>