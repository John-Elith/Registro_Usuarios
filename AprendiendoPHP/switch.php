<?php

$dia = "viernes";

switch($dia){
    case "lunes":
        echo "Ánimo, es el inicio de semana";
        break;
    case "viernes":
        echo "¡Por fin es viernes!";
        break;
    case "sábado":
    case "domingo":
        echo "Es fin de semana";
        break;
    default:
        echo "Es un día normal";
}
?>