<?php
// mostrar 5 cajas con la anchura dada por los siguientes valores del array anchos y los colores cogerlos del array colores

// salida
/*
<div style="display: flex; flex-direction: column; gap: 10px;">
    <div style="width: 100px; height: 50px; background-color: red;"></div>
    <div style="width: 200px; height: 50px; background-color: blue;"></div>
    <div style="width: 150px; height: 50px; background-color: green;"></div>
    <div style="width: 300px; height: 50px; background-color: yellow;"></div>
    <div style="width: 250px; height: 50px; background-color: purple;"></div>
</div>
*/
$anchos = [
  '100px',
  '200px',
  '150px',
  '300px',
  '250px',
  '120px',
  '180px',
  '220px',
  '160px',
];
// var_dump($anchos);
// $anchoNumerico = array_values($anchos);
// var_dump($anchoNumerico);

$colores = [
  'red',
  'blue',
  'green',
  'yellow',
  'purple',
  'orange',
  'pink',
  'brown',
  'gray',
];
// var_dump($colores);
// $coloresNumerico = array_values($colores);
// var_dump($coloresNumerico);

const NUMERO = 5;

// acotamos los arrays al número dado por constante (NUMERO):
$anchosAcotado = array_slice($anchos, 0, NUMERO);
$coloresAcotados = array_slice($colores, 0, NUMERO);
// var_dump($anchosAcotado);
// var_dump($coloresAcotados);
?>
<div style="display: flex; flex-direction: column; gap: 10px;">
  <?php
  $contador = 0;
  foreach ($anchosAcotado as $key => $ancho) {
    $contador++;
  ?>
    <div style="width: <?= $ancho ?>; height: 50px; background-color: <?= $coloresAcotados[$contador - 1] ?>;"></div>
  <?php
  }


// <div style="display: flex; flex-direction: column; gap: 10px;">
//     <div style="width: 100px; height: 50px; background-color: red;"></div>
//     <div style="width: 200px; height: 50px; background-color: blue;"></div>
//     <div style="width: 150px; height: 50px; background-color: green;"></div>
//     <div style="width: 300px; height: 50px; background-color: yellow;"></div>
//     <div style="width: 250px; height: 50px; background-color: purple;"></div>
// </div>