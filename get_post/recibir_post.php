<?php
//RECIBIR DATOS CON POST
$nombre = $_POST["nombre"] ?? "";
$email = $_POST["email"] ?? "";
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recibir POST</title>
</head>

<body>
    <h1>Datos recibidos con POST</h1>
    <p>Nombre: <?= $nombre ?></p>
    <p>Email: <?= $email ?></p>
    <a href="index.php">Volver a la página principal</a>
</body>

</html>