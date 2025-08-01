<?php 

include 'conexion.php';

$mensaje = null; // Evita el warnin si se define el POST

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];

    $sql = "UPDATE usuarios SET nombre='$nombre', email='$email' WHERE id=$id";

    if(mysqli_query($conexion, $sql)){
        $mensaje = "✅ Usuario actualizado correctamente<br>";
    }else{
        $mensaje = "❌ Error al actualizar: " . mysqli_error($conexion);
    }
}else{
    echo "Faltan datos";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado de actualización</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background-color: #eef2f3;
            padding: 30px;
            text-align: center;
        }
        .mensaje{
            background-color: #fff;
            border-radius: 10px;
            padding: 20px;
            width: 400px;
            margin: auto;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            color: #333;
        }
        .mensaje.exito{
            border-left: 5px solid #28a745;
        }
        .mensaje.error{
            border-left: 5px solid #dc3545;
        }
        a{
            display: inline-block;
            margin-top: 20px;
            color: #007BFF;
            text-decoration: none;
        }
        a:hover{
            text-decoration: underline;
        }
    </style>
</head>
<body>
    
        <div class="mensaje <?php echo (isset($mensaje) && str_contains($mensaje, '✅')) ? 'exito' : 'error'; ?>">
            <p><?php echo $mensaje; ?></p>
            <a href='mostrar.php'>⬅ Volver a la lista</a>
        </div>
</body>
</html>