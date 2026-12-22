<?php
$datos = [
  [
    'nombre' => 'Lucia',
    'curso' => 'PHP',
    'nota' => 8    //--------------------- si es >5 :   Aprobado,        si es <5: suspenso
  ],
  [
    'nombre' => 'Juan',
    'curso' => 'PHP',
    'nota' => 7
  ]
];


$Aprobado = false;
$campos = array_keys($datos,1 );
var_dump($campos);


?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Práctica final tabla foreach</title>
  <style>
    .tabla-final {
      border-collapse: collapse;
      width: 100%;
      max-width: 500px;
      margin: 20px auto;
    }

    .tabla-final th,
    .tabla-final td {
      border: 1px solid black;
      padding: 8px;
    }
  </style>
</head>

<body>
  <table class="tabla-final">

    <thead>
      <tr> <!------------------FILA 0 (CABECERA ó "table head")----->
        <th>Nombre</th> <!-- columna 0-->
        <th>Curso</th> <!--- columna 1-->
        <th>Nota</th> <!---- columna 2-->
      </tr>
    </thead> <!--------- (fin de CABECERA)----->

    <tbody> <!-------------- el resto de FILAs (1,2,...) -- (CUERPO ó "table body")----->
      <?php foreach ($datos as $fila): ?>
        <tr>
          <td><?= htmlspecialchars($fila['nombre']) ?></td>
          <td><?= htmlspecialchars($fila['curso']) ?></td>
          <td><?= htmlspecialchars((string) $fila['nota']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody> <!------------- (fin del CUERPO)----->
  </table>
</body>

<br>

<body>
  <table class="tabla-final">

    <thead>
      <tr> <!------------------FILA 0 (CABECERA ó "table head")----->
        <th>Nombre</th> <!-- columna 0-->
        <th>Curso</th> <!--- columna 1-->
        <th>Nota</th> <!---- columna 2-->
      </tr>
    </thead> <!--------- (fin de CABECERA)----->

    <tbody> <!-------------- el resto de FILAs (1,2,...) -- (CUERPO ó "table body")----->
      <?php foreach ($datos as $fila): ?>
        <tr>
          <td><?= htmlspecialchars($fila['nombre']) ?></td>
          <td><?= htmlspecialchars($fila['curso']) ?></td>
          <td><?= htmlspecialchars((string) $fila['nota']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody> <!------------- (fin del CUERPO)----->
  </table>
</body>



</html>