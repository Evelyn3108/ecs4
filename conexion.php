<?php
$dsn = "mysql:host=localhost;dbname=ecs;charset=utf8";
$usuario = "root";
$password = "";

$opciones = [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_OBJ];

try{
    $pdo = new PDO($dsn,$usuario, $password, $opciones);

}catch(PDOexcepcion $e){
    die("Error de conexion". $e ->getmessage());
}
