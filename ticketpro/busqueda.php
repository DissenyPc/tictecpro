<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/header.css">
    <title>Busqueda</title>
</head>
<body>

<?php

include 'header.php';

// Comprueba si la variable 'seccion' existe en la URL
if (isset($_GET['seccion'])) {
    $seccion = $_GET['seccion'];

    // Usa un switch para mostrar el contenido según el valor de la sección
    switch ($seccion) {
        case 'conciertos':
            echo "<h1>Eventos de Conciertos</h1>";
            echo "<p>Aquí se mostrarían todos los conciertos.</p>";
            // Aquí iría el código para consultar la base de datos y mostrar los conciertos
            break;

        case 'deportes':
            echo "<h1>Eventos Deportivos</h1>";
            echo "<p>Aquí se mostrarían todos los eventos deportivos.</p>";
            // Aquí iría el código para consultar la base de datos y mostrar los deportes
            break;

        case 'teatro':
            echo "<h1>Eventos de Teatro y Cine</h1>";
            echo "<p>Aquí se mostrarían todas las obras de teatro.</p>";
            // Aquí iría el código para consultar la base de datos y mostrar el teatro
            break;

        case 'familia':
            echo "<h1>Eventos de Familia</h1>";
            echo "<p>Aquí se mostrarían todas las opciones familiares.</p>";
            // Aquí iría el código para consultar la base de datos y mostrar el teatro
            break;

         case 'vip':
            echo "<h1>Eventos vip</h1>";
            echo "<p>Aquí se mostrarían todas vip.</p>";
            // Aquí iría el código para consultar la base de datos y mostrar el teatro
            break;
            
        default:
            echo "<h1>Bienvenido</h1>";
            echo "<p>Selecciona una categoría del menú.</p>";
            break;
    }
} else {
    // Si no se especifica ninguna sección, comprueba si viene de post
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Capturar los valores
    $busqueda = $_POST['busqueda'];
    $hasta = $_POST['hasta'];
    $desde = $_POST['desde'];
    // Puedes guardarlos en la base de datos, enviarlos por email, etc.
    echo "pagina de busqueda";
    }
} 

?>
    
</body>
</html>