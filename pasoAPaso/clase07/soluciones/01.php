<?php
// declarao e inicalizo varaiblesvariables
$edad = 0;
$edad = 0;

// entradas
$edad = 25;
$edad1 = $edad; // <-- $edad1 tendrá el mismo valor que el contenido en la caja de $edad en ese momento 
//[FOTO-VALOR, ASIGNACIÓN ESTÁTICA]
$edad1 = &$edad; // <-- $edad1 va a estar apuntando a la misma caja que $edad
$edad = 26;

echo "Edad: $edad, Edad1: $edad1 <br>"; // podemos imprimir con esta opción, desde php [ASIGNACIÓN DINAMICA]
echo "Edad: {$edad}, Edad1: {$edad1}";

function sumar(int $num1, int $num2): int
{
  $num1 + $num2;
}


// recuerda: con las funciones push y pop se "pierde" el array original que pasamos por parámetro.
// cuando llamas a POP: quita el último elmento del array (y lo lee)
// cuando llamas a PUSH: añade al array un nuevo elemnto al final (y lo lee)

?>

<div>
  <p>Edad: <?= $edad ?>, Edad1: <?= $edad1 ?></p> <!-- pero es más limpia esta opcion que un echo
</div>