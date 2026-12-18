<?php
// Ejercicio 3. 
// suma acumulada del 1 al 100
// sumar los números del 1 al 100 y mostrar el total.

$suma = 0 ;
$limite = 100;

for ($i = 1; $i <= $limite; $i++) {
    $suma = $suma + $i ;
}
echo "Suma total: " . $suma . "\n" ;