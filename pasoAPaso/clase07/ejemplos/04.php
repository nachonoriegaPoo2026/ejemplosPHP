<?php
//deckarar e ubucuakuzar:

$numeroElementos = 0; // <-- variable auxiliar
$alumnos = [];        // array vacío
$ultimoElemnto = '';

var_dump($alumnos);
count($alumnos);  // función que lee el número de elementos que tiene el array y te lo devuelve.

$numeroElementos = count($alumnos);
echo "El número de elementos del array es: {$numeroElementos}";


//entradas:
$alumnos = [          // array con 3 elemntos
  'Juan',
  'María',
  'Pedro'
];
var_dump($alumnos);
$numeroElementos = count($alumnos);
echo "El número de elementos del array es: {$numeroElementos}";



//añadir dos nuevos
$alumnos[] = 'Ana';     // array con 2 más --> 5 alumnos
$alumnos[] = 'Luis';
//Hemos usado esta forma de "añadir" elementos, pero...
//... sería mejor usar la función array_push**
array_push($alumnos, 'Silvia', 'Carlos');
$numeroElementos = array_push($alumnos, 'Silvia', 'Carlos');
//array_PUSH tiene 2 ventajas:
//     - añades VARIOS elementos de golpe;
//     - devuelve el valor numerico (entero) del número de elementos con que queda el array tras la adición.

var_dump($alumnos);
$numeroElementos = count($alumnos);
echo "El número de elementos del array es: {$numeroElementos}<br>";
$ultimoElemnto = array_pop($alumnos);
echo "El úlitmo elementos del array es: {$numeroElementos}<br>";
