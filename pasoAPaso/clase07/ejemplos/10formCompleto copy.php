<?php
session_start(); 
// ********************* CORRECCIÓN de RAMÓN *********************************

if   if (isset($_GET["nombre"])) { 



if (!isset($_SESSION["registros"])  ||  isset($_GET["borrar"])) { 
  $_SESSION["registros"] = []; 
} else {
  

// comprobar si se ha enviado el formjulario:


  if (isset($_GET["nombre"])) { 
    
    $_SESSION["registros"][] = [  
      "edad" => $_GET["edad"],
      "correo" => $_GET["correo"],
    ];
  }
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Formulario</title>
</head>

<body>
  <form action="10formCompleto.php" method="get"> 

    <div>
      <input type="text" name="nombre">
      <label>Nombre</label> 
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
      <button type="submit">Añadir</button> 
    </div>
    <div>
      <button type="submit" name="borrar">Borrar Datos</button> 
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
          datos de 1º envío -  $_SESSION["registros"][0]    =   [nombre1, edad1, correo 1]
          datos de 2º envío -  $_SESSION["registros"][1]    =   [nombre2, edad2, correo 2]  
          datos de envío i  -  $_SESSION["registros"][i-1] =   [nombre_i, edad_i, correo_1] -->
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
No tiene sentido hacer las dos cosas a la vez en la misma petición.Entonces, ¿por qué se recomienda separarlo?No es porque sean acciones que puedan ocurrir a la vez, sino por orden y claridad:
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