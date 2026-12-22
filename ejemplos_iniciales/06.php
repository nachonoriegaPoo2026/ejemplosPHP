<!-- FORMULARIO de envío de datos -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=º, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <div>
        <!-- envío de datos (indica a qué página se envían, 
         y el método de lectura de datos (GET)) -->
        <form action="07.php" method="get">

            <!-- CAJA 1 del FORMULARIO -->
            <div>
                <!-- Pide por teclado valor para ¿variable? "nombre" 
                 (esto si/no inicializa una variable "nombre")  -->
                <input type="text" name="nombre">
                <!-- (prepara caja con etiqueta "Nombre") -->
                <label>Nombre</label>
            </div>

            <!-- CAJA 2 del FORMULARIO -->
            <div>
                <!-- Pide por teclado valor para la ¿variable? "apellidos" 
                 (esto si/no inicializa una variable "apellidos")  -->
                <input type="text" name="apellidos">
                <!-- (prepara caja con etiqueta indicada "Apellidos") -->
                <label>Apellidos</label>
            </div>

            <!-- CAJA 3 del FORMULARIO -->
            <div>
                <!-- No pide valor; solo admite opción de clickar para enviar... -->
                <button>Enviar</button>
            </div>

        </form>

    </div>
</body>

</html>