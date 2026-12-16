<?php
// Factura PHP
// con un precio y una cantidad en variables, calcula el subtotal, 
// un IVA del 16 % y el total. Muestra los tres valores con su etiqueta.
$precio = 150.00 ;
$cantidad = 3 ;
$iva = 16 ;
echo "Precio    = " . $precio . "\n" ;
echo "Cantidad  = " . $cantidad . "\n" ;
$sub_total = $precio * $cantidad . "\n" ;
echo "Sub-total = " . $sub_total . "\n" ;
$calc_iva = $precio * $cantidad * ($iva / 100) . "\n" ;
echo "IVA       = " . $calc_iva . "(" . $iva . "%)" . "\n"  ;
echo "Total     = " . $sub_total + $calc_iva ;
