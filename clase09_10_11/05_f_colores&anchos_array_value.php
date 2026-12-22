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
$anchoNumerico = array_values($anchos);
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
$coloresNumerico = array_values($colores);
// var_dump($coloresNumerico);

//Arrays asociativos Vs numéricos
//función array_value() para convertir asociativo en numérico (hay pérdida de información.)

// Asociativo: claves de texto
$anchosCajas = [
  'caja1' => '100px',
  'caja2' => '200px',
  'caja3' => '150px',
];
var_dump($anchosCajas);                // claves: caja1, caja2, caja3
var_dump(array_values($anchosCajas));  // claves: 0, 1, 2

// Numérico con huecos: borramos la posición 1
$numeros = [
  10,
  20,
  30,
  40,
];
unset($numeros[1]);
var_dump($numeros);                    // claves: 0, 2, 3 (hay un hueco)
var_dump(array_values($numeros));      // claves: 0, 1, 2
?>

<!-- pruebas con <pre></pre>  RECUERDA: el var_dump normal de PHP que mostraría Laragon ha sido alterado por
 Xdebug, que  ya devuelve el resultado como HTML formateado (por eso probaremos con print_r en vez de var_dumpo) -->
<?php $numeros = [10, 30, 40]; ?>
<?php print_r($numeros); ?>
<pre><?php print_r($numeros); ?></pre>
<!-- que cómodo visualmente el Xdebug !!! -->

<?php
$listaAlumnos = [
  'nombre' => ['Carmen', 'Paco',],
  'edad' => ['33', '41',],
  'correo' => ['carmen@ejemplo.com', 'paco@ejemplo.com',],
];
?>
<p style="color: crimson;"> Ahora con arrays bidimensionales:</p>
<?php
var_dump($listaAlumnos);
var_dump(array_values($listaAlumnos));
?>





<?php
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