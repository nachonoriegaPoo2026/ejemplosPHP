<?php

$datos = [
  [
    'nombre' => 'Lucia',
    'curso' => 'PHP',
    'nota' => 8,
    'aprobado' => true,
    'comentario' => 'Excelente trabajo'

  ],
  [
    'nombre' => 'Juan',
    'curso' => 'PHP',
    'nota' => 7,
    'aprobado' => false,
    'comentario' => 'Necesita mejorar'
  ],
  [
    'nombre' => 'Maria',
    'curso' => 'PHP',
    'nota' => 9,
    'aprobado' => true,
    'comentario' => 'Sobresaliente'
  ]
];

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <style>
    table {
      border-collapse: collapse;
      width: 100%;
      margin: 20px auto;
    }

    th,
    td {
      border: 1px solid black;
      padding: 8px;
    }
  </style>
</head>

<body>
  <table>
    <thead>
      <tr>
        <?php
        // opcion1 
        // foreach ($datos[0] as $campo => $valor) {
        //     echo "<th>{$campo}</th>";
        // }

        // opcion2
        $campos = array_keys($datos[0]);
        foreach ($campos as $campo) {
          echo "<th>{$campo}</th>";
        }
        ?>
      </tr>
    </thead>
    <tbody>
      <?php
      foreach ($datos as $registro) {
        echo "<tr>";
        foreach ($registro as $valor) {
          if (is_bool($valor)) {
            // if ($valor) {
            //     $valor = '👌';
            // } else {
            //     $valor = '⛔';
            // }
            // $valor = $valor ? '👌' : '⛔';
            $emojis = [
              '⛔',
              '👌',
            ];
            $valor = $emojis[(int)$valor];
          }

          echo "<td>$valor</td>";
        }
        echo "</tr>";
      }
      ?>
    </tbody>
  </table>
</body>

</html>