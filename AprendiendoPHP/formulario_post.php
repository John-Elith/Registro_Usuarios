<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario con POST</title>
</head>
<body>
    
    <form action="formulario_post.php" method="post">
        Nombre: <input type="text" name="nombre"><br>
        Edad: <input type="number" name="edad"><br>
        <input type="submit" value="Enviar">
    </form>

    <?php
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $nombre = $_POST['nombre'];
        $edad = $_POST['edad'];

        echo "<h3>Hola, $nombre</h3>";
        echo "<p>Tienes $edad años de edad</p>";
    }    
    ?>

</body>
</html>