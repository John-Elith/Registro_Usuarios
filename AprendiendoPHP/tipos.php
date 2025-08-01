<?php

$nombre = "Carlos";
$edad = 36;
$altura = 1.75;
$activo = true;

echo "Hola, mi nombre es $nombre<br>";
echo "Tengo $edad años de edad<br>";
echo "Mi altura es $altura metros<br>";
echo "¿Estoy activo? " . ($activo ? "Sí" : "No") . "<br>";
echo gettype($altura);
?>