<?php                 
session_start();  // hay funciones de cabecera que requieren estar  ------INICIAR SESION----
  // arriba del todo (no vale ni meter un intro, cuidado); una de ellas es:      session_stsart()
  // una vez se ha llamado a session_start(), a partir de ahí ya exixte, así que cuidao, al igual que con $_GET,
  // de no llamar mpor error a existe $_SESSION, sin especificar nada más....

  // la SESSION implica que se almacene el estado de la variable durante la seisón.
  //pero detalle importante: se guarda temporalmente en la sesión del CLIENTE (no del servidor). 
if (!isset($_SESSION['contador'])) {  // si no existe la variable, que se cree:
    $_SESSION['contador'] = 0;        // así se crea una variable de sesión (persiste durante la seión)
} // asi es como va bien; si la hubiesemos creado/inicializado antes del if, al principio de la sessón,
//           siempre se resetearía a 0 al repetir (F5)


//      DE  ESTA MANERA, HEMOS AMPLIADO EL CICLO DE VIDA DE UNA VARIABLE:
//         --- de la UNIDAD DE EJECUCIÓN   
//         --- a la DURACIÓN DE LA SESIÓN  (COOKIES - RAM)
// (la siguiente amplizción de duración, sería ya la PERENNE, pasar a gurdar en memoria tipo BBDD  (ROM)  ).

$_SESSION['contador']++;

if ($_SESSION['contador'] > 10) {
    session_destroy();
    echo "Has superado el límite de visitas";
} else {
    echo "Has visitado esta página {$_SESSION['contador']} veces";
}
// -----------------------------------------------------------------
// SESSION y GET son los 2 arrays asociativos que tenemos TODO el rato por ahí irulando
// -----------------------------------------------------------------
// ---- PHP no tiene objetos por defecto, pero los podemos crear, y de he hecho a día 
//        de hoy se hace para ajustarlo al paradigma actual de POO.