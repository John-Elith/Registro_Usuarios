<?php

$conexion = new mysqli("localhost", "root", "", "prueba_php");

if($conexion->connect_error){
    die("Error de conexión" . $conexion->connect_error);
}

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $conexion->query("DELETE FROM usuarios WHERE id=$id");
}

header("Location: lista_usuarios.php"); // Redirige después de eliminar.
exit();
?>