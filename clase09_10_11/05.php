<?php
// mostrar 5 cajas con la anchura dada por los siguientes valores del array anchos

// salida
/*
<div style="display: flex; flex-direction: column; gap: 10px;">
    <div style="width: 100px; height: 50px; background-color: black;"></div>
    <div style="width: 200px; height: 50px; background-color: black;"></div>
    <div style="width: 150px; height: 50px; background-color: black;"></div>
    <div style="width: 300px; height: 50px; background-color: black;"></div>
    <div style="width: 250px; height: 50px; background-color: black;"></div>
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
?>
<div style="display: flex; flex-direction: column; gap: 10px;">
  <?php
  // buclel para crear la lógica de impresión:
  foreach ($anchos as $ancho) {
  ?>
    <!--reto pendiente: array_slice -->
    
    <!-- intento 3 -->
    <div style="width: <?= $ancho ?>; height: 50px; background-color: black;"></span></div>
    <!-- intento 2 -->
    <!-- <div style="width: '$ancho'; height: 50px; background-color: black;"></span></div> -->
    <!-- intento 1 -->
    <!-- <div style="width: '$ancho'; height: 50px; background-color: black;">< style="color: azure;"></div> -->
  <?php
  }
  ?>

</div>

const NUMERO = 5;