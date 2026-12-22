<?php
// realizar la tabla de multiplicar del 1 al 10 de los numeros del 1 al 5 

$numero = 0;
const INICIO = 1;           //  inicio multiplicadores
const FIN = 10;             //     fin multiplicadores
const NUMERO_INICIAL = 1;   //  inicio multiplicados
const NUMERO_FINAL = 5;     //     fin multiplicados

ob_start();
for ($i = INICIO; $i <= FIN; $i++) {
    for ($j = NUMERO_INICIAL; $j <= NUMERO_FINAL; $j++) {
        echo $i . ' x ' . $j . ' = ' . ($i * $j) . '<br>';
    }
    echo '<hr>';
}

$output = ob_get_clean();
echo $output;

echo "fin del programa";