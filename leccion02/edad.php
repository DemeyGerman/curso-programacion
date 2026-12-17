<?php
// Ejercicio 2. If-else-elseif
$edad=8;
$tipo="el perro ";

// primero validamos que la edad sea válida
if ($edad < 0) 
    {echo "la edad es " . $edad . ". Edad inválida\n" ;}
    // validamos que la edad corresponda a senior
    elseif ($edad > 7) 
        {echo "la edad es " . $edad . ", " .  $tipo . "es senior\n";}
        // ahora validadmos que la edad corresponda a Adulto
    elseif ($edad >= 1 && $edad <= 7) 
        {echo "la edad es " . $edad . ", " .$tipo . "es adulto\n";}
        // ni no es ningina de las anteriores, es cachorro        
    else 
        {echo "la edad es " . $edad . ", " . $tipo . "es cachorro\n";}
