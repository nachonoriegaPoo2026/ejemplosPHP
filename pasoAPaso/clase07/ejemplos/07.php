
<!-- en PHP, a la hora de crear una variable-array e igualarlo a otro, hay dos posibilidades:
    - NO hay símbolo ampersan (&), quiere decir que se está asignando por valor
              $datos= $_GET   --    (si cambio $datos NO cambia $_GET)
    - SI hay símbolo  ampersan (&), se ha asignado por referencia
              $datos= &$_GET  --    (si cambio $datos SI cambia $_GET)
<<?php 

$datos= $_GET;

?>