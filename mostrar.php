<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mostrar datos</title>

    <style>
        body{
            font-family: Arial, serif;
            background-color: #eef2f3;
            padding: 40px;
            text-align: center;
        }
        h2{
            color: #333;
            margin-bottom: 20px;
            text-align: center;
        }
        .tabla{
            width: 80%;
            margin: auto;
            background-color: #fff;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .tabla th, .tabla td{
            padding: 15px;
            border-bottom: 1px solid #ddd;
        }
        .tabla th{
            background-color: #007BFF;
            color: white;
        }
        .acciones a{
            margin: 0 5px;
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 5px;
            font-size: 0.9em;
        }
        .acciones a:hover{
            opacity: 0.8;
        }
        .eliminar{
            background: #dc3545;
            color: white;
        }
        .editar{
            background-color: #28a745;
            color: white;
        }
    </style>
</head>
<body>

        <h2>Lista de usuarios registrados</h2>
        <table class="tabla">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Acciones</th>
            </tr>

            <?php
            
            // Conexión
                $conexion = new mysqli("localhost", "root", "", "prueba_php");

                // Verificar conexión
                if($conexion->connect_error){
                    die("Conexión fallida" . $conexion->error);
                }

                // Consulta select
                $resultado = $conexion->query("SELECT * FROM usuarios");

                while($fila = $resultado->fetch_assoc()){
                    echo "<tr>";
                    echo "<td>{$fila['id']}</td>";
                    echo "<td>{$fila['nombre']}</td>";
                    echo "<td>{$fila['email']}</td>";
                    echo "<td class='acciones'>";
                    echo "<a class='editar' href='editar.php?id={$fila['id']}'>🖍 Editar</a>";
                    echo "<a class='eliminar' href='eliminar.php?id={$fila['id']}' onclick='return confirm(\"¿Seguro que deseas eliminar este usuario?\");'>❌ Eliminar</a>";
                    echo "</td>";
                    echo "</tr>";
                }
  
            ?>
        </table>
</body>
</html>

