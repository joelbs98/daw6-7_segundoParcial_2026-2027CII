<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi primer proyecto PHP</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>
    <h1>Bienvenido a mi sitio web</h1>

    <?php
    // Aquí puedes agregar tu código PHP
    $usuario = "Joel";
    echo "<p>Hola, $usuario! Bienvenido a mi sitio web.</p>";
    ?>
    <p>Hola, <?= $usuario ?>! Bienvenido a mi sitio web.</p>

    <button onclick="saludar()">Saludar</button>
    <script src="js/script.js"></script>

</body>

</html>