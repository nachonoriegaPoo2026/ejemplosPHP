<?php
//arrays con indices asociativos: ahora veremos el sentido que tiene ( o no) las funciones push, pop.. 
$alumnos = [];

//entradas
$alumnos['ana'] = 'rojo';
$alumnnos['juan'] = 'verde';
var_dump($alumnnos);


//Si ahora uso la función push: AÑADE un elmento en el siguiente elemento "libre" --> 
//              ...eso tendrá sentido para array numerado, pero no para asociativo
// array_push($alumnos, [
//   'maria' => 'azul',
//   'luis' => 'rosa'
// ]);

array_merge($alumnos, [
  'maria' => 'azul',
  'luis' => 'rosa'
]);

$alumnnos = array_merge($alumnos, [
  'maria' => 'azul',
  'luis' => 'rosa'
]);


var_dump($alumnnos);

$colores = [
  'rojo',
  'verde',
];

$colores1 = $colores;
$colorucos = array_push($colores1, 'negro');
var_dump($colores);
var_dump($colores1);
var_dump($colorucos);

// opcion 2:
$colores = [
  'rojo',
  'verde',
];

$colores1 = [...$colores, 'negro']; //<-- Es un PUSH!! un array al que se le añade un elemnto más: 'negro'
//Diferente de:
  $colores1 = [$colores, 'negro']; //<-- metería TODO el array $colores en el primer elemento del nuevo array, 
  //                                          y el segundo elemento sería el 'negro'.

$colorucos = array_push($colores1, 'negro');
var_dump($colores);
var_dump($colores1);
var_dump($colorucos);


