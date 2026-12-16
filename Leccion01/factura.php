<?php
// Factura PHP
// con un precio y una cantidad en variables, calcula el subtotal, 
// un IVA del 16 % y el total. Muestra los tres valores con su etiqueta.
$precio = 150.00 ;
$cantidad = 3 ;
$iva = 16 ;
echo "Precio    = " . $precio . "\n" ;
echo "Cantidad  = " . $cantidad . "\n" ;
$sub_total = $precio * $cantidad ;
echo "Sub-total = " . $sub_total . "\n" ;
$calc_iva = $precio * $cantidad * ($iva / 100) ;
echo "IVA       = " . $calc_iva . "(" . $iva . "%)" . "\n"  ;
echo "Total     = " . $sub_total + $calc_iva ;
// Se señaló la línea 7 porque al no tener (;) la linea anterior lo asumió como continuación de la instrucción