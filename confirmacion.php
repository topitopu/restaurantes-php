
<?php

// Iniciamos la sesión.
session_start();

// Comprobamos si se ha enviado el formulario.
if (isset($_POST["reservar"])) {

    // Recuperamos los datos.
    $restaurante = $_POST["restaurante"];
    $fecha = $_POST["fecha"];
    $personas = $_POST["personas"];
    $correo = $_POST["correo"];
    $nombre = $_POST["nombre"];

    // Inicializamos el mensaje de error.
    $error = "";

    // Validamos el nombre del restaurante.
    if (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ ]+$/u", $restaurante)) {

        $error = "El nombre del restaurante no es válido.";

    // Validamos el formato de la fecha.
    } elseif (!preg_match("/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/", $fecha)) {

        $error = "La fecha no es válida.";

    // Validamos el número de personas.
    } elseif (!preg_match("/^[1-9][0-9]*$/", $personas)) {

        $error = "El número de personas no es válido.";

    // Validamos el correo electrónico.
    } elseif (!preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/", $correo)) {

        $error = "El correo electrónico no es válido.";

    // Validamos el nombre del cliente.
    } elseif (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ ]+$/u", $nombre)) {

        $error = "El nombre del cliente no es válido.";
    }

    // Guardamos los datos en variables de sesión.
    $_SESSION["restaurante"] = $restaurante;
    $_SESSION["fecha"] = $fecha;
    $_SESSION["personas"] = $personas;
    $_SESSION["correo"] = $correo;
    $_SESSION["nombre"] = $nombre;
    $_SESSION["error"] = $error;

    // Redirigimos para evitar el reenvío del formulario.
    header("Location: confirmacion.php");
    exit();
}

// Si no existen datos de reserva, volvemos al listado.
if (!isset($_SESSION["restaurante"])) {

    header("Location: index.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado de la reserva</title>
</head>
<body>

    <?php

    // Comprobamos si existe algún error.
    if ($_SESSION["error"] == "") {

        echo "<h1>Confirmación de reserva</h1>";

        echo "<p>Los datos de la reserva son correctos.</p>";

        echo "<p>Restaurante: "
             . htmlspecialchars($_SESSION["restaurante"]) . "</p>";

        echo "<p>Fecha: "
             . htmlspecialchars($_SESSION["fecha"]) . "</p>";

        echo "<p>Número de personas: "
             . htmlspecialchars($_SESSION["personas"]) . "</p>";

        echo "<p>Correo electrónico: "
             . htmlspecialchars($_SESSION["correo"]) . "</p>";

        echo "<p>Nombre de la reserva: "
             . htmlspecialchars($_SESSION["nombre"]) . "</p>";

        echo '<a href="index.php">Volver al listado</a>';

    } else {

        // Mostramos la página de error.
        echo "<h1>Error en la reserva</h1>";

        echo "<p>"
             . htmlspecialchars($_SESSION["error"]) . "</p>";

        // Creamos un botón para volver al formulario.
        // Conservamos el nombre del restaurante.
        echo '<form method="get" action="reserva.php">';

        echo '<input type="hidden" name="restaurante" value="'
             . htmlspecialchars($_SESSION["restaurante"]) . '">';

        echo '<input type="submit" value="Volver al formulario">';

        echo '</form>';
    }

    ?>

</body>
</html>
