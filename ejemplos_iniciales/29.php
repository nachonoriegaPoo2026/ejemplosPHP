<?php
include 'conexion.php';
var_dump($alumnos);
var_dump($resultado);
// HACER UNA TABLA EN LA QUE SE VEA LA INFO QUE HEMOS COMPROBADO
// QUE LLEGA POR VAR_DUMP



// Creamos un array enumerado de arrays asociativos, con los
// valores observados en el var_dum obtenido de la consulta a BBDD

$alumnosCursoWeb = [
  [
    'nombre' => 'Jano',
    'curso' => 'Desarrollo Web',
    'nota' => 8.50
  ],
  [
    'nombre' => 'Julio',
    'curso' => 'Sistemas',
    'nota' => 7.20
  ],
  [
    'nombre' => 'Shabi',
    'curso' => 'Bases de Datos',
    'nota' => 9.00
  ],
  [
    'nombre' =>  'Antonio',
    'curso' =>  'Redes',
    'nota' =>  6.80
  ],
  [
    'nombre' =>  'Pablete',
    'curso' =>  'Desarrollo Web',
    'nota' =>  9.60
  ],
  [
    'nombre' => 'Hans',
    'curso' => 'Ciberseguridad',
    'nota' => 9.50
  ],
];


// mostrar el array en una tabla 

?>

<table>
  <tr> 
    <?php
    // opcion1
    $campos = array_keys($alumnosCursoWeb[0]); // ['nombre', 'curso', 'nota']
    foreach ($campos as $campo) {
      echo "<th>$campo</th>";
    }
    // opcion2
    // $campos = array_keys($alumnos[0]);
    // echo "<th>" . implode("</th><th>", $campos) . "</th>";

    // opcion3
    // foreach ($alumnos[0] as $campo => $valor) {
    //     echo "<th>$campo</th>";
    // }

    // opcion4
    // foreach(array_keys($alumnos[0]) as $campo) {
    //     echo "<th>$campo</th>";
    // }
    ?>
  </tr> 
  <?php 
  foreach ($alumnosCursoWeb as $alumno) {
    // moviendo por los registros (alumnos)
    echo "<tr>"; // indico columna
    foreach ($alumno as $valor) {
      // mostrandos los datos de cada alumno
      echo "<td>{$valor}</td>";
    }
    echo "</tr>";
  }
  ?>
</table>