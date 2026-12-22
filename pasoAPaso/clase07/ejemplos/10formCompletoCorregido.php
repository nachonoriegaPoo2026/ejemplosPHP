<?php
session_start();

// si no existe (primer ciclo de sesión) creo la variable de guardado para la sesión
if (!isset($_SESSION["registros"])) {
  $_SESSION["registros"] = [];
}


if (isset($_GET["borrar"])) {
  $_SESSION["registros"] = [];
}

if (isset($_GET["nombre"]) && !isset($_GET["borrar"])) { // verificamos que NO viaje "borrar", para no añadir
  // un registro fantasma en la tabla (nombre, edad y correo, siguen viajando por el $_GET aunque vayan vacíos)
  $_SESSION["registros"][] = [ // en vez de usar la clave del array, decalrar una variable como clave del array
    "nombre" => $_GET["nombre"],
    "edad" => $_GET["edad"],
    "correo" => $_GET["correo"],
  ];
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Formulario</title>
</head>

<body>
  <form action="10formCompleto.php" method="get"> <!-- con action indicamos  AHORA EL RECEPTOR ES ÉL MISMO!!! 
          - 1.  la creación de un formulario: 
                  emisor: archivo actual
                  receptor: el indicado en "action" ( que ahora vuelver a ser el actual)  
          - 2.  Con el metodo get estamos pidiendo: “cuando pulses Enviar, manda los datos usando 
                  el método GET” (es decir, por la URL): ahora lo que llega por GET en cada envío lo hemos guardado 
                  de forma persistente para TODOS los envíos en $_SESSION["registros"][i], y el ORDEN para pintar los
                  datos en la tabla de forma acumulativa lo podemos indicar 
                  haciendo uso del índice numérico de $_SESSION["registros"]:
                  el 1º envío - índice 0, el 2º envío - índice 1 .....)
    datos antes de 1º envío -  $_SESSION["registros"]       =   []   (array vacío)
    y después, empezamos a crear celdas (arrays de 3 datros):
          datos de 1º envío -  $_SESSION["registros"][0]    =   [nombre1, edad1, correo1]
          datos de 2º envío -  $_SESSION["registros"][1]    =   [nombre2, edad2, correo2]  
          datos de envío i  -  $_SESSION["registros"][i-1] =   [nombre_i, edad_i, correo_i]  -->

    <!-- CAJAS del FORMULARIO: -->
    <div>
      <input type="text" name="nombre" required> <!-- creamos espacio/caja  para introducir dato "nombre"-->
      <label>Nombre</label> <!-- creamos etiqueta de la caja nombre-->
    </div>
    <div>
      <input type="text" name="edad" required>
      <label>Edad</label>
    </div>
    <div>
      <input type="text" name="correo" required>
      <label>Correo</label>
    </div>

    <div>
      <button type="submit">Añadir</button> <!-- creamos botón de añadir:
            Con type submit, estamos diciendo: “tú eres el botón que ENVIA el formulario”.
            (Sin type="submit" a veces funciona igual, pero es mejor ponerlo 
                para que quede claro y funcione bien en todos los casos)    -->
    </div>
    <div>
      <button type="submit" name="borrar" formnovalidate>Borrar Datos</button> <!-- creamos botón de borrado:
            Con type submit, estamos diciendo: “tú eres el botón que envía el formulario”, pero ahora
            además le envíamos también el campo: name "borrar", para tener ese valor en el $_GET y que 
            nos permita usarlo como trigger de la lógica de borrado de TODOS los datos persistentes  -->
    </div>
  </form>

  <table>
    <!-- ********** CABECERA TABLA******** -->
    <tr>
      <th>Nombre</th>
      <th>Edad</th>
      <th>Correo</th>
    </tr>

    <!-- *********** DATOS TABLA ***********
     En vez de $_GET["nombre"], ahora la fuente de info con TODOS los envíos: $_SESSION[registros]:
          datos de 1º envío -  $_SESSION["registros"][0]    =   [nombre1, edad1, correo1]
          datos de 2º envío -  $_SESSION["registros"][1]    =   [nombre2, edad2, correo2]  
          datos de envío i  -  $_SESSION["registros"][i-1] =   [nombre_i, edad_i, correo_i] -->
    <?php
    foreach ($_SESSION["registros"] as $registro) { // recorremos cada bloque de datos de registro (FILAS)
    ?>
      <tr>
        <td><?= $registro["nombre"] ?></td> <!-- … aquí el valor de nombre -->
        <td><?= $registro["edad"] ?></td> <!-- … aquí el valor de edad   -->
        <td><?= $registro["correo"] ?></td> <!-- … aquí el valor de correo -->
      </tr>
    <?php
    }
    ?>

  </table>

</body>

</html>
<!-- NOTA FINAL:
El enfoque de que:"Borrar/inicializar" y "añadir" sí son acciones que se excluyen en el mismo ciclo, es correcta (pero...):
O estás borrando/inicializando
O estás añadiendo
No tiene sentido hacer las dos cosas a la vez en la misma petición.Entonces, ¿por qué se recomienda separarlo?  No es porque sean acciones que puedan ocurrir a la vez, sino por orden y claridad:
Primero se decide el estado del array (¿existe? ¿hay que borrarlo?).
Después, ya con el array en el estado correcto, se decide si se añade algo nuevo.
En tu código actual, al meter el “añadir” dentro del else, estás diciendo:“Solo me planteo añadir si no estoy inicializando ni borrando”.Eso funciona, pero mezcla la pregunta de “¿en qué estado está el array?” con la pregunta de “¿tengo que añadir?”.La versión separada sería más parecida a esto:PHP// 1. Dejo el array listo (existe y/o se ha borrado)
if (!isset($_SESSION["registros"]) || isset($_GET["borrar"])) {
    $_SESSION["registros"] = [];
}

// 2. Ahora, independientemente, miro si hay que añadir
if (isset($_GET["nombre"])) {
    $_SESSION["registros"][] = [ ... ];
}Aquí cada if responde a una sola pregunta, y el código se lee de arriba abajo de forma más lineal.Conclusión honesta:
Tu forma no es incorrecta y te funciona.
La forma separada se considera mejor estilo porque queda más clara y es más fácil de mantener cuando el programa crezca.
Como estás aprendiendo, es bueno que veas las dos maneras.

Puedes dejarlo como lo tienes si te resulta más natural, o cambiarlo a la versión separada para practicar ese estilo. -->