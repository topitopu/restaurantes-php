
<?php

// Inicializamos las variables.
$restaurante = "";
$deshabilitado = "";

// Comprobamos si recibimos el restaurante por URL.
if (isset($_GET["restaurante"])) {

    $restaurante = $_GET["restaurante"];
    $deshabilitado = "disabled";
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de reserva</title>
</head>
<body>

    <h1>Formulario de reserva</h1>

    <!-- Enviamos los datos a la tercera página mediante POST. -->
    <form method="post" action="confirmacion.php">

        <label for="restaurante">Restaurante:</label>

        <input type="text" id="restaurante" name="restaurante"
               value="<?php echo htmlspecialchars($restaurante); ?>"
               <?php echo $deshabilitado; ?> required>

        <?php

        // Enviamos el nombre mediante un campo oculto
        // si el campo visible está deshabilitado.
        if ($deshabilitado == "disabled") {
            echo '<input type="hidden" name="restaurante" value="'
                 . htmlspecialchars($restaurante) . '">';
        }

        ?>

        <br><br>

        <label for="fecha">Fecha de reserva:</label>

        <input type="date" id="fecha" name="fecha" required>

        <br><br>

        <label for="personas">Número de personas:</label>

        <input type="number" id="personas" name="personas"
               min="1" required>

        <br><br>

        <!-- Nuevo campo: correo electrónico. -->
        <label for="correo">Correo electrónico:</label>

        <input type="email" id="correo" name="correo" required>

        <br><br>

        <!-- Nuevo campo: nombre de la persona. -->
        <label for="nombre">Nombre de la reserva:</label>

        <input type="text" id="nombre" name="nombre" required>

        <br><br>

        <input type="submit" name="reservar" value="Reservar">

    </form>

    <br>

    <a href="index.php">Volver al listado de restaurantes</a>

</body>
</html>
