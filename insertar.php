<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insertar usuario</title>
</head>
<body>
    <h2>Formulario de registro</h2>
    <form action="insertar.php" method="POST">
        Nombre: <input type="text" name="nombre"><br>
        Correo: <input type="email" name="email"><br>
        <input type="submit" value="Enviar">
    </form>

    <?php
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        include 'conexion.php';

        $nombre = isset($_POST["nombre"]) ? $_POST["nombre"] : "";
        $email = isset($_POST["email"]) ? $_POST["email"] : "";

        $sql = "INSERT INTO usuarios (nombre, email) VALUES ('$nombre', '$email')";

        if($conexion->query($sql) == TRUE){
            echo "<p>✅ Usuario registrado correctamente</p>";
        }else{
            echo "<p>❌ Error:" . $conexion->error . "</p>";
        }

        $conexion->close();
    }
    ?>
</body>
</html>