<?php

session_start();

if(!isset($_SESSION['nombre'])){
    header('location:login.php');
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privado</title>
</head>
<body>
    <a href="logout.php">Cerrar sesion</a>
</body>
</html>