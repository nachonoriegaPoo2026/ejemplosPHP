<?php
session_start();  // activar sesión
// a partir de aquí, ya existe el array $_SESSION, pero está VACÍO (en la primera ejecución tras iniciar sesión)
//siguientes pasos:
// Guardar los datos recibidos en un array dentro de la sesión
//        $_SESSION[] no se le evalua / da valores aquí porque queremos que esté dentro del if para que 
//            evalue si es la primera vuelta de la sesión o no.
// Cada vez que envíes el formulario, añadir un nuevo registro a ese array
// Mostrar en la tabla todos los registros guardados

if (!isset($_SESSION["registros"])  ||  isset($_GET["borrar"])) { //añadimos condición de BORRADO!!!!!!!!
  $_SESSION["registros"] = []; // ...** incializamos el sub-array VACIO (mismo concepto que variables normales)  
} else {  // NOTA = otra opción es "unset" (investígalo).
  //si es la primera vez que se ha iniciado sesión, aún no se ha guardado info en el array que 
  //  crea por defecto el inicio; si no existía sesión anteriormente), creamos/inicializamos contador:
  //if (!isset($_SESSION["registros"])) { //añadimos condición de BORRADO!!!!!!!!
  // el array $_SESSION existe desde el mismo momento que inciamos sesion y si estamos en el primer ciclo/ejecución, 
  // aún no habremos guardado nada en él. LO QUE NO EXISTE en el primer ciclo es el 
  // campo/subarray:  $_SESSION["registros"] --> instrucción: crearlo 
  // Como en la primera ejecución y antes de la recepción del envío del formulario no tenemos info que guardar...**
  //  $_SESSION["registros"] = []; // ...** incializamos el sub-array VACIO (mismo concepto que variables normales)  

  //Ahora tenemos que evaluar CUANDO guardamos información nueva en nuestro campo PERSISTENTE 
  //            ( en el subarray "registros" del que estamos hablando)
  if (isset($_GET["nombre"])) { // $_GET se reinicializa en cada envío con la info de ese último envío 
    //                                (y SOLO de ese envío, RECUERDA: no persiste nada que no este dentro de $_SESSION)
    // así que, si ha habido envío/recepción, $_GET ya está poblado con info, es decir:
    //  ***************** Si hay info en $_GET = ha habido envío  ********
    //  *************** ( guardamos de forma persistente esa info, ******
    //  ********************* para pintar la tabla ACUMULATIVA)**********
    $_SESSION["registros"][] = [  // método PUSH: add nuevo registro con la info de $_GET en campo persistente a continuación del anterior
      "nombre" => $_GET["nombre"],
      "edad" => $_GET["edad"],
      "correo" => $_GET["correo"],
    ];
  }
}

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
      <button type="submit">Añadir</button> <!-- creamos botón de añadir:
            Con type submit, estamos diciendo: “tú eres el botón que ENVIA el formulario”.
            (Sin type="submit" a veces funciona igual, pero es mejor ponerlo 
                para que quede claro y funcione bien en todos los casos)    -->
    </div>
    <div>
      <button type="submit" name="borrar">Borrar Datos</button> <!-- creamos botón de borrado:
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