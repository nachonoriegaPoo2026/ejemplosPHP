<?php
$a = false;
// false como booleano se imprime como cadena vacía ("") en echo:
echo $a;
// Forzado a entero: false -> 0, true -> 1
echo (int)$a;

$a = true;
echo "<br>" . (int)$a . "<br>";
echo gettype($a); // boolean
echo "<br>-------------<br><br>";

// -------------------

$mat = [
  5,
  5.2,
  '5',
  '5.2',
  [5],
  null
];

var_dump($mat);

for ($i = 0; $i < count($mat); $i++) {
  $tipo[$i] = gettype($mat[$i]);
  echo "Tipo " . $i . " : " . $tipo[$i] . "<br>";
}

// Recorrer comprobando si es array para evitar "Array to string conversion"
foreach ($mat as $key => $value) {
  if (is_array($value)) {
    echo '[' . implode(', ', $value) . ']';
  } else {
    echo "{$value}";
  }
  echo "<br>";
}

$datosYo = [
  [
    'nombre' => 'Lucia',
    'edad' => '23',
    'nota' => '8.9'
  ],
  [
    'nombre' => 'juan',
    'edad' => '22',
    'nota' => '7.3'
  ]
];

$datos = [
  [
    'nombre' => 'Lucia',
    'curso' => 'PHP',
    'nota' => 8
  ],
  [
    'nombre' => 'Juan',
    'curso' => 'PHP',
    'nota' => 7
  ]
];
?>

<style>
  .patata {
    border-top: 2px solid black;
  }

  th,
  td {
    border: 1px solid black;
    padding: 6px 10px;
  }

  th {
    font-style: oblique;
  }
</style>

<table class="patata">
  <thead>
    <tr>
      <th>Nombre</th>
      <th>Curso</th>
      <th>Nota</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td><?= $datos[0]['nombre'] ?></td>
      <td><?= $datos[0]['curso'] ?></td>
      <td><?= $datos[0]['nota'] ?></td>
    </tr>
    <tr>
      <td><?= $datos[1]['nombre'] ?></td>
      <td><?= $datos[1]['curso'] ?></td>
      <td><?= $datos[1]['nota'] ?></td>
    </tr>
  </tbody>
</table>

<!-- ------------------- Tabla con formato ---------------------------- -->
<br>

<style>
  .tabla-notas {
    width: 100%;
    max-width: 500px;
    border-collapse: collapse;
    font-family: system-ui, sans-serif;
  }

  .tabla-notas th,
  .tabla-notas td {
    border: 1px solid #cbd5e1;
    padding: 10px 14px;
    text-align: left;
  }

  .tabla-notas th {
    background-color: #f1f5f9;
    font-weight: 700;
  }

  .tabla-notas tr:nth-child(even) {
    background-color: #f8fafc;
  }
</style>

<table class="tabla-notas">
  <thead>
    <tr>
      <th>Nombre</th>
      <th>Curso</th>
      <th>Nota</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($datos as $fila): ?>
      <tr>
        <td><?= htmlspecialchars($fila['nombre']) ?></td>
        <td><?= htmlspecialchars($fila['curso']) ?></td>
        <td><?= htmlspecialchars((string) $fila['nota']) ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<!-- ------------- PRACTICA FINAL TABLA foreach ------------------------ -->
<br><br>

<!-- 
$datos = [
  [
    'nombre' => 'Lucia',
    'curso' => 'PHP',
    'nota' => 8    --------------------- si es >5 :   Aprobado,        si es <5: suspenso
  ],
  [
    'nombre' => 'Juan',
    'curso' => 'PHP',
    'nota' => 7
  ]
]; 
-->


<?php
$Aprobado = false;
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

</html>