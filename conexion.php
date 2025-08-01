<?php

$host = "localhost";
$usuario = "root";
$contrasena = "";
$bd = "prueba_php";

// Conexión a la base de datos
$conexion = new mysqli($host, $usuario, $contrasena, $bd);

// verificar conexion
if($conexion->connect_error){
    die("Conexión fallido" . $conexion->connect_error);
}

?>