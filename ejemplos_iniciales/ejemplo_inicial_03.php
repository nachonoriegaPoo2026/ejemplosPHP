<?php
// vamos a usar nuestra primera variable; 
// no hay que declararlas, ni inicializarlas, ni tiparlas
$nombre = 'Nacho';
var_dump($nombre) #comentario en línea de código: empezar con almohadilla
?>
<!DOCTYPE html>

<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- ponemos título con los "hn", n=1,...,6  -->
  <title>Documentuco</title>
</head>

<body>
  <!-- ponemos encabezado con los "hi", i=1,...,6 
     (de más grande (h1) a más pequeño(h6)) -->
  <h1> Mi primera página web </h1>
  <!--  indicamos que queremos contener en un PÁRRAFO con "p"-->
  <p>
    <!-- impresión larga: -->
    Hoy es <?php echo date('d/m/Y'); ?>
  </p>
  <p>
    <!-- impresión corta -->
    Hoy es <?= date('d/m/Y') ?>
  </p>
  <!-- div es un CONTENEDOR; como p pero para contener cualquier cosa, no solo 
   un parrafo; será útil por ejemplo, para aplicar un mismo estilo a una caja-div-->

  <div>
    Me llamo <?= $nombre ?>
  </div>
  <div>
    Me llamo <?= "-$nombre-" ?>
  </div>
  <!-- para que no se confunda el texto que es parte de la nomenclatura de
     una varible con el texto que le ponemos a continuación, conviene usar llaves -->
  <div>
    <!-- RECOMENDADO: uso de comillas dobles y llaves, 
    así mezclamos texto plano y llamada a variables de forma más segura -->
    Me llamo <?= "{$nombre}" ?>
  </div>
  <!-- aquí ya no bastaría comillas simples, deben ser dobles
     porque si ponemos simples entiende que $nombre es texto, no una llamada
     a una variable -->
</body>

</html>