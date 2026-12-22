<?php
// IMPORTANTISIMO: en PHP, los ARRAYS No son OBJETOS!!!!
//Php no es un lenguaje orientado a objetog (como Java) sino un lenguaje procedimental

//inicializar array
$colores = [];

//for (i=1; i<colores.length() ;)
//echo $colores;
echo gettype($colores);


$colores = [
  'rojo',
  'verde',
  'azul'
];
//un array no puede imprmirse con un echo porque no es un OBJETO; para "simular" su imprsión, hay 2 opciones:

//opción 1:
var_dump($colores);

//opción 2:
//  (foreach): 
echo "<pre>";
print_r($colores);
echo "</pre>";


// echo $colores(0);
// echo $colores(1);
// echo $colores(2);
