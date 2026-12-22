<?php
declare(strict_types=1);

// ==========================================================
// Clases 8, 9 y 10 · Bucles, acumuladores y arrays
// Objetivo: imprimir los números del 1 al 10 de varias formas
// ==========================================================

// --- Constantes ---
const INICIO = 1;
const FIN = 10;

// --- for: cuando sabemos cuántas vueltas hay que dar ---
$salidaFor = '';      // el acumulador es un string
$salidaForArray = []; // el acumulador es un array
for ($i = INICIO; $i <= FIN; $i++) {
  $salidaFor .= "{$i}, ";   // deja una coma sobrante al final
  $salidaForArray[] = $i;   // añade el número al final del array
}

// --- while: la inicialización va ANTES del bucle ---
$salidaWhile = '';      // el acumulador es un string
$salidaWhileArray = []; // el acumulador es un array
$i = INICIO;
while ($i <= FIN) {
  $salidaWhile .= "{$i}, ";
  $salidaWhileArray[] = $i;
  $i++;                     // sin esta línea: bucle infinito
}

// --- do...while: primero hace y después pregunta (al menos 1 vez) ---
$salidaDoWhile = '';
$i = INICIO;
do {
  $salidaDoWhile .= "{$i}, ";
  $i++;
} while ($i <= FIN);        // el punto y coma final es obligatorio

// --- Arrays ---
// array indexado (numérico): posiciones 0, 1, 2
$colores = ['red', 'green', 'blue'];
// array asociativo: claves con nombre
$datos = [
  'nombre' => 'Juan',
  'edad' => '35',
  'email' => 'juanm@gmail.com',
];

// --- foreach: solo el valor (no necesito la clave) ---
$salidaColores = '';      // el acumulador es un string
$salidaColoresArray = []; // el acumulador es un array
foreach ($colores as $color) {
  $salidaColores .= "{$color}, ";
  $salidaColoresArray[] = $color;
}

// --- foreach: clave (índice) y valor ---
$salidaIndices = '';
foreach ($colores as $indice => $color) {
  $salidaIndices .= "{$indice} → {$color}<br>";
}

// --- foreach generando HTML: una caja de cada color ---
$salidaCajas = '';
foreach ($colores as $color) {
  $salidaCajas .= "<div style='background-color: {$color};'>&nbsp;</div>";
}

// --- foreach sobre el asociativo: clave => valor ---
$salidaDatos = '';
foreach ($datos as $clave => $valor) {
  $salidaDatos .= "<li><strong>{$clave}:</strong> {$valor}</li>";
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Clases 8, 9 y 10 · Bucles</title>
</head>

<body>

  <h3>for</h3>
  <div style="color: blueviolet;">
    <div><?= $salidaFor ?></div>                     <!-- con coma final -->
    <div><?= implode(', ', $salidaForArray) ?></div> <!-- sin coma final -->
  </div>

  <h3>while</h3>
  <div style="color: crimson;">
    <div><?= $salidaWhile ?></div>
    <div><?= implode(', ', $salidaWhileArray) ?></div>
  </div>

  <h3>do...while</h3>
  <div><?= $salidaDoWhile ?></div>

  <h3>foreach: solo valores</h3>
  <div><?= $salidaColores ?></div>
  <div><?= implode(', ', $salidaColoresArray) ?></div>

  <h3>foreach: índice y valor</h3>
  <div><?= $salidaIndices ?></div>

  <h3>foreach: cajas de color</h3>
  <?= $salidaCajas ?>

  <h3>foreach: array asociativo</h3>
  <ul><?= $salidaDatos ?></ul>

</body>

</html>