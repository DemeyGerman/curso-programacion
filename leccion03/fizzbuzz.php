<?php
// Ejercicio 5 
// ciclo con decisión
//
// Recorre desde $inicio hasta $limite 
//  Si el número es múltiplo de 3 muestra Fizz 
//  Si es múltiplo de 5 muestra Buzz
//  si es múltiplo de ambos muestra FizzBuzz
//  si no, el número. 

$inicio = 1 ;
$limite = 20 ;

if ($limite < $inicio) {
    echo "valores de inicio y límite son incongruentes\n" ;
}
else {
    for ($i = $inicio; $i <= $limite; $i++) {
        if ($i % 3 == 0 && $i % 5 == 0) {
            echo "FizzBuzz\n";
        }
        elseif ($i % 3 == 0) {
            echo "Fizz\n";
        }
        elseif ($i % 5 == 0) {
            echo "Buzz\n";
        }
        else {
            echo $i . "\n" ;
        }
    }
}
