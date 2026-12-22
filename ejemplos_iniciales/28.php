<?php
// vamos a crear un array enumerado de arrays asociativos

$alumnos = [
    [
        "nombre" => "Ana", // $alumnos[0]['nombre']
        "edad" => 20,
        "curso" => "PHP"
    ],
    [
        "nombre" => "Juan",
        "edad" => 22,
        "curso" => "JavaScript" // $alumnos[1]['curso']
    ],
    [
        "nombre" => "María",
        "edad" => 21,
        "curso" => "Python"
    ]
];


// mostrar el array en una tabla 

?>

<table>
    <tr>

    </tr>
    <?php
    foreach ($alumnos as  $alumno) {
        echo "<tr>";                            // INDICO que es una FILA de una tabla
        foreach ($alumno as $valor) {
            echo "<td> {$valor} </td>";     // INDICO que es una COLUMNA de una tabla;
            // que junto con la indicación de fila --> queda INDICADA una CELDA de la tabla.
        }
        echo "</tr>";                           // INDICO que cierro la fila de una tabla
    }
    ?>
    <tr>
    </tr>

</table>