<?php
// Ejercicio 4. 
// solo pares entre dos valores (robusto)
// mostrar los números pares entre dos valores, uno por línea.

// Nota particular: Cambiando los valores iniciales de $inicio y $limite se puede variar el rango
// para la selección de los números pares entre dos valores

$inicio = 40 ;
$limite = 30 ;

if ($limite < $inicio) {
    echo "valores de inicio y límite son incongruentes\n" ;
}
else {
    for ($i = $inicio; $i <= $limite; $i++){
        if ($i % 2 == 0) {
            echo $i . "\n";
        }
    }
}