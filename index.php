
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Restaurantes</title>
</head>
<body>

    <h1>Reserva de restaurantes</h1>
    <p>Selecciona el restaurante donde deseas reservar:</p>

    <?php

    // Creamos un array con los nombres de los restaurantes.
    $restaurantes = array(
        "La Toscana",
        "El Olivo",
        "Sakura",
        "La Brasa",
        "Casa Mediterranea"
    );

    ?>

    <ul>

        <?php

        // Recorremos el array de restaurantes.
        foreach ($restaurantes as $restaurante) {

            // Creamos un enlace para cada restaurante.
            echo '<li><a href="reserva.php?restaurante=' 
                //Gestiona carácteres especiales de carácteres del restaurante
                . urlencode($restaurante) . '">'  
                . htmlspecialchars($restaurante) . '</a></li>';
        }

        ?>

    </ul>

</body>
</html>
