<?php
session_start();
include 'conexion.php';

if (isset($_SESSION['nombre'])){
    header("location: privado.php");
    exit();
}

$error="";

if($_SERVER['REQUEST_METHOD']=="POST"){
    $email=trim($_POST['email']);
    $pass=trim($_POST['password']);

    try{
        $stmt=$pdo->prepare("SELECT email, password, id, nombre FROM ecs4 WHERE email= :email LIMIT 1");
        $stmt->execute([':email'=>$email]);
        $user=$stmt->fetch();
        var_dump($user);
        if($user && password_verify($pass, $user->password)){
            $_SESSION['id']=$user->id;
            $_SESSION['nombre']=$user->nombre;
            $_SESSION['email']=$user->email;
            
            header("location: privado.php");
            exit();
        }
    }catch(PDOexcepcion $e){
        echo "error" . $e->getMessage();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesion</title>
</head>
<body>
    <form action="" method="POST">
        <label for="" name="email">Correo:</label> <br>
        <input type="text" name="email" placeholder="Ingrese su correo" required> <br>
        <label for="" name="password">Contraseña:</label><br>
        <input type="password" name="password" placeholder="Ingrese Contrasenia"required> <br>
        <button type="submit">Ingresar</button>
    </form>
</body>
</html>