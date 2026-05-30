<?php

session_start();

require_once __DIR__ . '/../../db/class.DataBase.php';

$db = new DataBase();

$error = null;

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $usuario = $_POST['usuario'] ?? '';
    $password = $_POST['password'] ?? '';

    $sql = "
        SELECT * FROM usuarios
        WHERE usuario = :usuario
        AND password = :password
    ";

    $res = $db->ejecutarConsulta($sql, [
        ':usuario' => $usuario,
        ':password' => $password
    ]);

    if($res){

        $_SESSION['usuario'] = $usuario;

        header('Location: ../dashboard.php');

        exit;

    }else{

        $error = "Usuario o contraseña incorrectos";

    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Login</title>

<link rel="stylesheet" href="../../db/assets/css/style.css">

<style>

.login-box{

    width:400px;

    margin:100px auto;

    background:white;

    padding:40px;

    border-radius:15px;

    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

.login-box h1{

    text-align:center;

    color:#0d6efd;

    margin-bottom:30px;
}

.error{

    background:#f8d7da;

    color:#842029;

    padding:10px;

    border-radius:10px;

    margin-bottom:20px;
}

</style>

</head>

<body>

<div class="login-box">

    <h1>🏥 Login Hospital</h1>

    <?php if($error): ?>

        <div class="error">

            <?= $error ?>

        </div>

    <?php endif; ?>

    <form method="POST">

        <label>Usuario</label>

        <input
            type="text"
            name="usuario"
            required
        >

        <br><br>

        <label>Contraseña</label>

        <input
            type="password"
            name="password"
            required
        >

        <br><br>

        <button type="submit" class="btn">

            Iniciar Sesión

        </button>

    </form>

</div>

</body>
</html>