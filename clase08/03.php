<?php

// leo un precio y me debe indicar el descuento a aplicar
$precio = 0;


// crear una funcion llamada calcularDescuento que reciba el precio y devuelva el descuento aplicado
function calcularDescuento(int $precio): int
{
  // los descuentos son:
  // - si el precio es menor de 100, no hay descuento
  if ($precio > 300) {
    $resultado = $precio * 0.30;
  } else if ($precio > 200) {
    $resultado = $precio * 0.20;
  } else if ($precio > 100) {
    $resultado = $precio * 0.10;
  } else {
    $resultado = $precio;
  }
  // - si el precio es mayor o igual de 100 y menor de 200, 10%
  // - si el precio es mayor o igual de 200 y menor de 300, 20%
  // - si el precio es mayor o igual de 300, 30%
  return $resultado; // me devuelve el valor final que quiero mostrar 
  // por pantalla cuando la aplique al precio leido por formulario; ahora quiero enviar este valor resultado y mostrarlo:
}



?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Formulario</title>
</head>

<body>
  <form action="03.php" method="get">

    <div>
      <input type="int" name="precio">
      <label>Precio</label>
    </div>

    <div>
      <button type="submit">Calcular Descuento</button>
    </div>

  </form>
</body>

</html>