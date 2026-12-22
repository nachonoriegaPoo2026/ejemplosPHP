<?php
$frutas = ['lemon', 'orange', 'banana'];

$etiquetas = array_map(function ($fruta) {
  return "fruit: {$fruta}";
}, $frutas);

print_r($frutas);      // ['lemon', 'orange', 'banana']  ← intacto
print_r($etiquetas);   // ['fruit: lemon', 'fruit: orange', 'fruit: banana']
var_dump($frutas);
var_dump($etiquetas);
