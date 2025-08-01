<?php

include 'conexion.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sql = "SELECT * FROM usuarios WHERE id = $id";
    $resultado = mysqli_query($conexion, $sql);

    if($fila = mysqli_fetch_assoc($resultado)){
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar usuario</title>

    <style>
            body{
                font-family: Arial, sans-serif;
                background-color: #f2f2f2;
                padding: 30px;
            }
            h2{
                text-align: center;
                margin-bottom: 20px;
                color: #333;
            }
            .formulario {
                background-color: white;
                border-radius: 10px;
                padding: 30px 40px; /* Aumentamos el padding lateral */
                width: 400px;
                margin: auto;
                box-shadow: 0 0 10px rgba(0,0,0,0.1);
            }
            form{
                background: #fff;
                padding: 20px;
                border-radius: 10px;
                width: 300px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            }
            input[type="text"], input[type="email"]{
                width: 100%;
                padding: 8px;
                margin-top: 5px;
                margin-bottom: 15px;
                border: 1px solid #ccc;
                border-radius: 5px;
            }
            input[type="submit"]{
                background-color: #007BFF;
                color: white;
                padding: 10px 15px;
                border: none;
                border-radius: 5px;
                cursor: pointer;
            }
            input[type="submit"]:hover{
                background-color: #0053b3;
            }
        </style>
</head>        
<body>
    <h2>Editar usuario</h2>
    <div class="formulario">
        <form action="actualizar.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $fila['id']; ?>" />
        Nombre: <input type="text" name="nombre" value="<?php echo $fila['nombre']; ?>"><br>
        Correo: <input type="email" name="email" value="<?php echo $fila['email']; ?>"><br>
        <input type="submit" value="Actualizar">      
    </form>
    </div>
</body>
</html>
    
<?php
    }else{
        echo "Usuario no encontrado";
    }
}else{
    echo "ID no proporcionado";
}

?>

