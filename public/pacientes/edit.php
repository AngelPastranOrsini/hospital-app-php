<?php
session_start();

if(!isset($_SESSION['usuario'])){

    header('Location: ../auth/login.php');

    exit;
}
require_once __DIR__ . '/../../db/class.DataBase.php';
require_once __DIR__ . '/../../class/dao/PacienteDAO.php';
require_once __DIR__ . '/../../class/class.Paciente.php';

$db = new DataBase();
$dao = new PacienteDAO($db);

$id = $_GET['id'] ?? null;

if(!$id){
    die("ID no recibido");
}

$paciente = $dao->findById((int)$id);

if(!$paciente){
    die("Paciente no encontrado");
}

$errors = [];
$success = null;

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    try{

        $paciente->setNombre($_POST['nombre']);
        $paciente->setApellidos($_POST['apellidos']);
        $paciente->setDni($_POST['dni']);
        $paciente->setFechaNacimiento($_POST['fecha_nacimiento']);
        $paciente->setEmail($_POST['email']);
        $paciente->setDelegacionId($_POST['delegacion_id']);

        // FOTO
        if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0){

            $nombreFoto = time() . "_" . $_FILES['foto']['name'];

            move_uploaded_file(
                $_FILES['foto']['tmp_name'],
                "../../db/assets/uploads/" . $nombreFoto
            );

            $paciente->setFoto($nombreFoto);
        }

        $dao->update($paciente);

        $success = "Paciente actualizado correctamente";

    }catch(Exception $e){

        $errors[] = $e->getMessage();

    }

}

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Editar Paciente</title>

<link rel="stylesheet" href="../../db/assets/css/style.css">

</head>

<body>

<div class="navbar">
🏥 Hospital App - Editar Paciente
</div>

<div class="container">

<div class="card">

<h1>Editar Paciente</h1>

<?php foreach($errors as $err): ?>
<p style="color:red;"><?= $err ?></p>
<?php endforeach; ?>

<?php if($success): ?>
<p style="color:green;"><?= $success ?></p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

<label>Nombre</label>
<input type="text" name="nombre" value="<?= $paciente->getNombre() ?>">

<label>Apellidos</label>
<input type="text" name="apellidos" value="<?= $paciente->getApellidos() ?>">

<label>DNI</label>
<input type="text" name="dni" value="<?= $paciente->getDni() ?>">

<label>Fecha Nacimiento</label>
<input type="date" name="fecha_nacimiento" value="<?= $paciente->getFechaNacimiento() ?>">

<label>Email</label>
<input type="email" name="email" value="<?= $paciente->getEmail() ?>">

<label>Delegación</label>
<input type="number" name="delegacion_id" value="<?= $paciente->getDelegacionId() ?>">

<br><br>

<?php if($paciente->getFoto()): ?>

<img
src="../../db/assets/uploads/<?= $paciente->getFoto() ?>"
width="100"
style="border-radius:10px;"
>

<?php endif; ?>

<br><br>

<label>Nueva Foto</label>
<input type="file" name="foto">

<br><br>

<button type="submit" class="btn">
Guardar Cambios
</button>

</form>

</div>

</div>

</body>
</html>