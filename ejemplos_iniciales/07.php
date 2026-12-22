<?php

// obteniendo los datos del formulario
//    (en el php cuya ejución crea y envía datos de formulario, 
//    ya va indicado que esa información viaje a este archivo

// obtengo siempre
// var_dump($_REQUEST);

// obtengo los datos si los he mandando por GET
// var_dump($_GET);
// obtengo los datos si los he mandando por POST
// var_dump($_POST);

// el valor que llega del formulario, contenido en el campo 'nombre/apellidos'
// se le asignamos a la variable $nombre/apellidos de este archivo 
$nombre = $_GET['nombre'];
$apellidos = $_GET['apellidos'];
// usar el mismo método de recuperación que de envío (GET o POST); 
// usando REQUEST para pedir, si se envio por GET o POST... qué oocurre 
// (probar en el navegador)

?>

<!-- lista desordenada; los elementos que la componen se inidicarán con <li></li> 
 y eso les dejará indicados con un "guión" de lista -->
<ul>
  <!-- fijarse en diferencias entre
  llamar directamente al valor del campo 'nombre' que envía el formulario... -->
  <li>Nombre: <?= $_GET['nombre'] ?> </li>
  <!-- usar una variable intermedia ($apellidos) -->
  <li>Apellidos: <?= $apellidos ?></li>
</ul>