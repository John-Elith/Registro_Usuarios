<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario con GET</title>
</head>
<body>
    
    <form action="formulario_get.php" method="get">
        Nombre: <input type="text" name="nombre"><br>
        Edad: <input type="number" name="edad"><br>
        <input type="submit" value="Enviar">
    </form>

    <?php

        if(isset($_GET['nombre']) && isset($_GET['edad'])){
            echo "<h3>Hola, " . $_GET['nombre'] . "</h3>";
            echo "<p>Tienes " . $_GET['edad'] . " años.</p>";
        }    
    ?>

</body>
</html>