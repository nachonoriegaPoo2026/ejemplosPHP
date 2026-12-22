<?php
// declarao e inicalizo varaiblesvariables
$edad = 0;
$edad = 0;

// entradas
$edad = 25;
$edad1 = $edad;
$edad = 26;

echo "Edad: $edad, Edad1: $edad1 <br>"; // podemos imprimir con esta opción, desde php
echo "Edad: {$edad}, Edad1: {$edad1}";

?>

<div>
  <p>Edad: <?= $edad ?>, Edad1: <?= $edad1 ?></p> <!-- pero es más limpia esta opcion que un echo
</div>