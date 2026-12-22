<?php

// OBJETIVO del PROGRAMA: leo un precio y me debe indicar el descuento a aplicar

// los descuentos son:
// - si el precio es menor de 100, no hay descuento
// - si el precio es mayor o igual de 100 y menor de 200, 10%
// - si el precio es mayor o igual de 200 y menor de 300, 20%
// - si el precio es mayor o igual de 300, 30%

// Instrucciones:
// crear una funcion llamada calcularDescuento que reciba el precio y devuelva el descuento aplicado
// (aquí: el IMPORTE en euros que se descuenta, no el porcentaje)
function calcularDescuento(float $precio): float
{
  // de más exigente a menos: PHP se queda con la primera condición verdadera
  if ($precio >= 300) {
    $porcentaje = 30;
  } elseif ($precio >= 200) {
    $porcentaje = 20;
  } elseif ($precio >= 100) {
    $porcentaje = 10;
  } else {
    $porcentaje = 0; // menor de 100: sin descuento
  }

  return $precio * $porcentaje / 100;
}

// LECTURA: solo calculo si ha llegado un precio que sea un número válido
// (primera carga: no existe; caja vacía: is_numeric("") es false)
$precio = null;
$descuento = null;
$precioFinal = null;

if (isset($_GET["precio"]) && is_numeric($_GET["precio"]) && $_GET["precio"] >= 0) { //logica de controlador:
  // planteo el caso de que venga el campo precio relleno con valor (descarto null con is_numeric).
  $precio = (float) $_GET["precio"];
  $descuento = calcularDescuento($precio); // la CLAVE algoritmica la llamo aquí
  $precioFinal = $precio - $descuento;
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Formulario</title>
  <style>
    .caja {
      width: 320px;
      margin-top: 16px;
      padding: 12px 16px;
      border: 2px solid #167D57;
      border-radius: 8px;
      background-color: #E8F5EE;
      font-family: sans-serif;
    }
  </style>
</head>

<body>
  <form action="03_IA.php" method="get">

    <div>
      <input type="number" name="precio" step="0.01" min="0" required>
      <label>Precio</label>
    </div>

    <div>
      <button type="submit">Calcular Descuento</button>
    </div>

  </form>

  <?php
  echo "hola que tal";
  if ($precioFinal !== null) { ?>
    <div class="caja">
      <p>Precio: <?= number_format($precio, 2, ',', '.') ?> €</p>
      <p>Descuento: <?= number_format($descuento, 2, ',', '.') ?> €</p>
      <p><strong>Precio final: <?= number_format($precioFinal, 2, ',', '.') ?> €</strong></p>
    </div>
  <?php } ?>
</body>

</html>