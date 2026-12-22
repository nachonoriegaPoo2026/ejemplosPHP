<?php
// | Campo del formulario | Cómo se recoge en PHP |
// | ---                  | ---                   |
// | name="nombre"        | $_GET["nombre"]       |
// | name="edad"          | $_GET["edad"]         |
// | name="correo"        | $_GET["correo"]       |

// recibo por GET que es un array, asi que recupero valores llamándolos  así:
// $_GET["nombre"];
// $_GET["edad"];
// $_GET["correo"];
?>

<table>
  <tr>
    <th>Nombre</th>
    <th>Edad</th>
    <th>Correo</th>
  </tr>
  <tr>
    <td><?= $_GET["nombre"] ?></td> <!-- … aquí el valor de nombre -->
    <td><?= $_GET["edad"] ?></td> <!-- … aquí el valor de edad -->
    <td><?= $_GET["correo"] ?></td> <!-- … aquí el valor de correo -->
  </tr>
</table>