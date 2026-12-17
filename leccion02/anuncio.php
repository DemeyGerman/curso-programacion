<?php
// Ejercicio 3. Crear anuncio
// Un anuncio de mascota se publica solo si tiene nombre, teléfono y foto

$nombre = "Pet Shop Caracas" ;
$telefono = "+99 123 7654321" ;
$foto = true ;

if  ($nombre === "") {
    echo "falta Nombre\n" ;
}
elseif ($telefono === "") {
    echo "falta Teléfono\n" ;
}
elseif (!$foto) {
    echo "falta Foto\n" ;
}
else {
    echo "Publicado\n" ;
}