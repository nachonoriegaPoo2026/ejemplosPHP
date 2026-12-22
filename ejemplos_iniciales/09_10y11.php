<?php
// imprimir numeros del 1 al 10

// declarar constantes y variables
const INICIO = 1;
const FIN = 10;

//for:
$salida = ''; // el acumulador es un string
$salida1 = []; // el acumulador es un array
for ($i = INICIO; $i <= FIN; $i++) {
  $salida .= "{$i}, ";
  $salida1[] = $i;
}

//while:
$salidaWhile = ''; // el acumulador es un string
$salidaWhile1 = []; // el acumulador es un array
$i = INICIO;
while ($i <= FIN) {
  $salidaWhile .= "{$i}, ";
  $salidaWhile1[] = $i;
  $i++;
}

//array enumerado
$colores = ['red', 'green', 'blue'];
//array asociativo:
$datos = [
  'nombre' => 'Juan',
  'edad' => '35',
  'email' => 'juanm@gmail.com'
];
$salidaForeach = ''; // el acumulador es un string
$salidaForeach1 = []; // el acumulador es un array
foreach ($colores as $indice => $color) {
  $salidaForeach .= "{$color}"; // si solo me interesa poner los colorees
}
foreach ($colores as $color) {
  $salidaForeach .= "  <div style='background-color: red;'> &nbsp </div> ";
}

?>

<div style="color: blueviolet;">
  <div>
    <?= $salida ?>
  </div>
  <div>
    <?= implode(', ', $salida1) ?>
  </div>
</div>

<br>

<div style="color: crimson;">
  <div>
    <?= $salidaWhile ?>
  </div>
  <div>
    <?= implode(', ', $salidaWhile1) ?>
  </div>
</div>

<div style="background-color: red;">

</div>