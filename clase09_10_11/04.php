<?php
// utilizar el array de colores para colocar 3 divs con el fondo de cada color
/*
<div style="background-color:red"> </div>
<div style="background-color:green"> </div>
<div style="background-color:blue"> </div>
*/

// mostrar el array de datos utilizando una lista no numerada
/*
<ul>
<li>nombre: Juan</li>
<li>edad: 30</li>
<li>email: juan@ejemplo.com</li>
</ul>
*/

$salida = '';
// array enumerado
$colores = ['red', 'green', 'blue'];

// array asociativo
$datos = [
  'nombre' => 'Juan',
  'edad' => 30,
  'email' => 'juan@ejemplo.com'
];

?>
<ul>
  <?php
  $salida1 = '';
  foreach ($datos as $nombreCampo => $valorCampo) {
    $salida1 .= "<li> $nombreCampo: $valorCampo </li>";
  }
  ?>
</ul>

<?php
// si solo quiero mostrar el array
// opcion1
// foreach ($colores as $color) {
//     $salida .= "{$color} ";
// }
//opcion2
// $salida = join('', $colores);


foreach ($colores as $color) {
  $salida .= "<div style='background-color:{$color}'>&nbsp; </div>";
}


?>

<?= $salida ?>

<?= $salida1 ?>