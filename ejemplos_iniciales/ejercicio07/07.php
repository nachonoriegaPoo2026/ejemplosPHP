<?php
// crear una salida como la siguiente
// *
// **
// ***
// ****
// *****
// como dato tendremos el numero de filas
$filas = 5;
$asterisco = "";
$triangulo = []; // array para guardar *'s, cuya impresión representará un triángulo
for ($i = 0; $i < $filas; $i++) {
  $asterisco .= "*";
  $triangulo[$i] = $asterisco;
}
var_dump($triangulo);
//con el var_dump se ve que el array es el deseado, ahora quedaría la lógica de "vista" (impresión).
//-------------------------------------------------------------------------------------
//------------------------------ lógica de "vista" ------------------------------------
$texto = implode("", array_map(function ($a) {
  return "<div> $a </div>";
}, $triangulo));
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Document</title>
</head>

<body>
  <!-- Impresión del triángulo mediante array: -->
  <div> <?= $texto ?> </div>
  <!-- Fin de la impresión mediante array  -->
  <br>
  <!-- opcion 2:
  mas sencillo: sin array, con el echo directamente y dos lazos i y j -->
  <?php
  for ($i = 1; $i <= $filas; $i++) {
    for ($j = 1; $j <= $i; $j++) {
      echo "*";
    }
    echo "<br>"; // imprimir salto de línea; ¿por qué no ha hecho falta cerrar y abrir php?
  }
  ?>
</body>

</html>