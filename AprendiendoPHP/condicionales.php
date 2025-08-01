<?php

$edad = 20;


    if($edad >= 18){
        echo "Eres mayor de edad<br>";
    }
    elseif($edad >= 13){
        echo "Eres adolescente<br>";
    }
    else{
        echo "Eres menor de edad<br>";
    }

    $usuarioActivo = true;
    $tienePermiso = false;

    if(($edad > 18 || $tienePermiso) && $usuarioActivo){
        echo "Acceso concedido";
    }
    else{
        echo "Acceso denegado";
    }

?>