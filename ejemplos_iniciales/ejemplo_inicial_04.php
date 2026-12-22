<?php
$nombre = "Alpe";

// opcion 1
echo "<p>{$nombre}</p>";
// RECOMNDADO: uso de comillas dobles y llaves, 
// así mezclamos texto plano y llamada a variables 
// de forma más segura

// opcion 2
echo "<p>";
echo "{$nombre}";
echo "</p>";

// opcion 3
echo "<p>" . $nombre . "</p>";

// RECUERDA: La separación por párrafos, asegura
// una linea en blanco entre el párrafo y el resto de elementos previos/posteriores.