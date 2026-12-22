<?php
const INICIO = 1;
const FIN = 1000;

// Mostrar los numeros del 1 al 1000 en pantala separados por comas

//opcion 1 (principiante)
// for ($numero = 1; $numero <= 1000; $numero++) {
//     echo "{$numero}, ";
// }

//opcion 2 (avanzado: separando lógica de impresión / dando inicio y fin por constantes)
$salida = "";
for ($numero = INICIO; $numero <= FIN; $numero++) {
    $salida .= "{$numero}, ";
}
// RECUERDA:
// | Operador | Significado             | Equivalente completo |
// | .=       | Concatenar y asignar    | $salida = $salida . "texto"; |
// | +=       | Sumar y asignar         | $num = $num + 5; |
// | -=       | Restar y asignar        | $num = $num - 3; |

echo "<br>";
echo $salida;

// veaos el for each, para moverse por arrays asociativos
// el foreach puede llegar a ser muy relevante porque va a ser la manera de leer 
// los arrays en los que se van a volcar los datos que obtengamos de bases de datos.

$dias = [
    "lunes",
    "martes",
    "miercoles",
    "jueves",
    "viernes",
    "sabado",
    "domingo"
];

foreach ($dias as $indice => $valor) {
    echo "<div>{$valor}</div>";
    //opcion 2:
    echo "<di>{$dias[$indice]}</di>";
}
