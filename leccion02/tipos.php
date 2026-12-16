<?php
// Ejercicio 1. Tipos de variables
$var1 = 7 ;
$var2 = 7 ;
$var3 = 7.0 ;
$var4 = false ;
$var5 = "";
var_dump($var1,$var2,$var3,$var4,$var5);
// Tipos esperados:
// $var1, int
// $var2, int
// $var3, float 
// $var4, bool
// $var5, string

if ($var1 == $var2) {
    echo "Son iguales, sin importar el tipo\n";
} 

if ($var1 === $var2) {
    echo "Son iguales en valor y tipo\n" ;
} 
else {
    echo "Son diferentes, $var1 es int y $var2 es string\n";
} 