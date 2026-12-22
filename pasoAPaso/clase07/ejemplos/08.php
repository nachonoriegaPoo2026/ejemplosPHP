<?php
$registro = [];
if (isset($_GET['boton'])) {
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