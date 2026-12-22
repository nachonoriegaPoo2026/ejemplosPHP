<?php
// 1- Declaro e incializo la variable

//    1.a - variables que almacena la ciudad
$ciudad = '';
$miCiudad = ''; //almacenar mi ciudad sin perder la ciudad anterior en la variable

// 2- Entradas
$ciudad = 'Santander';
echo "Ciudad: {$ciudad}<br>";

$ciudad = 'Laredo';
echo "Ciudad: {$ciudad}<br>";

$miCiudad = 'Torrelavega';
echo "Mi ciudad: {$miCiudad}<br>";
?>

<div>
  <ul>
    <li>Ciudad: <?= $ciudad ?></li>
    <li>Mi ciudad: <?= $miCiudad ?></li>
  </ul>
</div>