<?php
// Ejercicio 1. 
// Generar tabla del 7
// Mostrar del 7 x 1 al 7 x 10, una operación por línea, con el formato 7 x 3 = 21.

$tabla = 7 ;
 
for ($i = 1; $i <= 10; $i++) {
    $valor = $tabla * $i ;
    echo $tabla . " x " . $i . " = " . $valor . "\n" ;
    
}