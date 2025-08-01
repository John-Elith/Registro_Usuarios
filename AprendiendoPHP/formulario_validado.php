<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario validado</title>
</head>
<body>
    
    <form action="formulario_validado.php" method="post">
        Nombre: <input type="text" name="nombre"><br>
        Edad: <input type="number" name="edad"><br>
        <input type="submit" value="Enviar">
    </form>

    <?php
    
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $nombre = trim($_POST['nombre']);
        $edad = $_POST['edad'];

        if($nombre == "" && $edad == ""){
            echo "<p style='color:red;'>Por favor, completa todos los campos.</p>";
        }
        else{
            echo "<h3>Hola, $nombre</h3>";
            echo "<p>Tiene $edad años.</p>";
        }
    }
    
    ?>

</body>
</html>