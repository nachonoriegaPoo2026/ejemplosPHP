<?php

//declaro e inicializo variable
$registro = [];   //almacena los datos del formulario

// Preguntamos si exsite boton dentro del get
// (cuidado: no caer en el error de preguntar si "existe get" a secas, porque existe siempre).
if (isset($_GET['boton'])) {
//              if (isset($_GET)) { ... }   // ← Esto casi siempre es true (NO RECOMENDABLE)

//              if (isset($_GET['boton'])) {
//                        El usuario ha pulsado "Enviar"
//                    }
  $registro = $_GET;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>
  <form method="get">
    <div>
      <label for="nombre">Nombre</label>
      <input type="text" name="nombre" id="nombre">
    </div>
    <div>
      <label for="apellido">Apellido</label>
      <input type="text" name="apellido" id="apellido">
    </div>
    <div>
      <button type="submit" name="boton">Enviar</button>
    </div>
  </form>
  
<!-- aquí podemos incluir código para que la tabla no se muestre hasta 
    que no enviemos los datos del formulario -->

  <table>
    <tr>
      <th>Nombre</th>
      <th>Apellido</th>
    </tr>
    <tr>
      <?php
      foreach ($registro as $valor) {
        echo "<td>$valor</td>";
      }
      ?>
    </tr>
  </table>
</body>

</html>