<?php
$a = false;
// el false no es nada, por tanto no se puede imprimir:
echo $a; // <-- no es nada (no se mprime nada, no tiene sentido
//No obstante, si forzamos el entero del booleano:
echo (int)$a; //el false como entero es un 0 (y el true un 1)
$a = true;
echo "<br>" . (int)$a . "<br>";
echo gettype($a); // imprime el tipado de la variable ("boolean en este caso)
echo "<br>-------------<br><br>";

//-------------------

$mat = [
  5,
  5.2,
  '5',
  '5.2',
  [5],
  null
];

var_dump($mat);

for ($i = 0; $i < 6; $i++) {
  $tipo[$i] = gettype($mat[$i]);
  //echo $tipo[$i];
  echo "Tipo" . $i . " : " . $tipo[$i] . "<br>";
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
  table {
    border-collapse: collapse;
  }
  th, td {
    border: 1px solid black;
    padding: 6px 10px;
  }
</style>

<table>

  <thead>
    <tr>
      <th>Nombre</th>
      <th>Curso</th>
      <th>Nota</th>
    </tr>
  </thead>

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

</table>
<!-- Para darle mejor formato visual necesitas dos cosas: cabeceras (<thead> y <th>), 
  que los navegadores muestran en negrita y centradas por defecto, y CSS para dibujar las líneas divisoras, 
  el espacio interior (padding) y el aspecto general. -->

<!-- ------------------- Tabla con formato ---------------------------- -->
<!-- <style>
  .tabla-notas {
    width: 100%;
    max-width: 500px;
    border-collapse: collapse;
    /* Une los bordes en una sola línea limpia */
    font-family: system-ui, sans-serif;
  }

  .tabla-notas th,
  .tabla-notas td {
    border: 1px solid #cbd5e1;
    /* Líneas divisoras entre celdas */
    padding: 10px 14px;
    text-align: left;
  }

  .tabla-notas th {
    background-color: #f1f5f9;
    font-weight: 700;
    /* Negrita explícita en cabecera */
  }

  .tabla-notas tr:nth-child(even) {
    background-color: #f8fafc;
    /* Alterna color en filas pares */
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
</table> -->
<!-- ---------------------------------------------------------------- -->