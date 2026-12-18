<?php
// Ejercicio 4. 
// solo pares entre 1 y 30
// mostrar los números pares entre 1 y 30, uno por línea.

// solo funciona si $inicio es par; para cualquier rango, ver solo_pares_robusto.php

$inicio = 2 ;
$limite = 30 ;

for ($i = $inicio; $i <= $limite; $i += 2){
    echo $i . "\n";
}