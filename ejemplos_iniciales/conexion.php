<?php
//conexion opcion 1
//estableciendo una conexion con BBDD (con servidor de mysql)
$conexion = mysqli_connect("localhost", "root","Padawan_1984!"); //esto hace lo mismo que el cilindro
//Padawan_1984! ---> contraseña de MySQL; en el pc de clase, como no hay contraseña, este parámetro 
//va vacío (no hace falta pasarle)

//conexion opcion 2
//cambiar la BBDD activa:
mysqli_select_db($conexion, 'curso_web'); //<-- más específica que la anterior.
//Añade a los parametros de antes ("localhost", "root"), uno más ()'curso_web'),
// quedando ahora estos: ("localhost", "root", 'curso_web')
//Ahora las querys que se hagan estarán apuntando a este BBDD

//coloco mi consulto como texto.
$consulta = 'select * from alumnos'; //parametro mysqli $mysql -->
//para la función mysqli_query(mysqli $mysql, string $query
//Ejecutamos la consulta sobre la conexion que hemos hecho 
//    (pasar por parámetros conexion y query es más limpio)

//ejecutando la consulta sobre la conexion:
$resultado = mysqli_query($conexion, $consulta);

//obteniendo todos los registros:
$alumnos = mysqli_fetch_all($resultado, MYSQLI_ASSOC);
