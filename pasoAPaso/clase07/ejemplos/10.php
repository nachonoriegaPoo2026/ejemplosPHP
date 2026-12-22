<?php

//crea formulario que muestre los valores de estos datos, y todos los anteriores introducidos
//    $nombre = "";
//    $edad = 0;
//    $correo = "";
//     *** IMPORTANTE: En el archivo emisor (actual) de momento no hace falta declarar estas variables 
//    mientras sea un formulario sencillo (una sola ejecución, sin persistencia de datos anteriores).

//boton añadir
//boton borrar datos de sesión

// ---------- estructura de la interfaz de la página:
//----        formulario
//----        boton añadir
//----        boton borrar datos
//----        tabla

?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Formulario</title>
</head>

<body>
  <form action="10receptor.php" method="get"> <!-- con action indicamos 
          - 1.  la creación de un formulario: 
                  emisor: archivo actual
                  receptor: el indicado en "action"   
          - 2.  Con el metodo get estamos pidiendo: “cuando pulses Enviar, manda los datos usando 
                  el método GET” (es decir, por la URL)        -->
    <div>
      <input type="text" name="nombre"> <!-- creamos espacio/caja  para introducir dato "nombre"-->
      <label>Nombre</label> <!-- creamos etiqueta de la caja nombre-->
    </div>
    <div>
      <input type="text" name="edad">
      <label>Edad</label>
    </div>
    <div>
      <input type="text" name="correo">
      <label>Correo</label>
    </div>

    <div>
      <button type="submit">Enviar</button> <!-- creamos botón de envío:
            Con type submit, estamos diciendo: “tú eres el botón que envía el formulario”.
            (Sin type="submit" a veces funciona igual, pero es mejor ponerlo 
                para que quede claro y funcione bien en todos los casos)    -->
    </div>

  </form>
</body>

</html>