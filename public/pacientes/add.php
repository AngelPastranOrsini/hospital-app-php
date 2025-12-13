<?php
// public/pacientes/add.php
require_once __DIR__ . '/../../db/class.DataBase.php';
require_once __DIR__ . '/../../class/dao/PacienteDAO.php';
require_once __DIR__ . '/../../class/class.Paciente.php';

$db = new DataBase();
$dao = new PacienteDAO($db);

$errors = [];
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Sanitize Básico (trim)
        $nombre = trim($_POST['nombre'] ?? '');
        $apellidos = trim($_POST['apellidos'] ?? '');
        $dni = trim($_POST['dni'] ?? '');
        $fecha_nac = trim($_POST['fecha_nacimiento'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $delegacion_id = !empty($_POST['delegacion_id']) ? (int)$_POST['delegacion_id'] : null;

        $p = new Paciente($nombre, $apellidos, $dni, $fecha_nac, $email, $delegacion_id);
        $id = $dao->insert($p);
        $success = "Paciente creado con ID: $id";
    } catch (Exception $e) {
        $errors[] = $e->getMessage();
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Alta Paciente</title></head>
<body>
  <h1>Alta Paciente</h1>
  <?php foreach($errors as $err): ?>
    <p style="color:red;"><?php echo htmlspecialchars($err); ?></p>
  <?php endforeach; ?>
  <?php if ($success): ?><p style="color:green;"><?php echo htmlspecialchars($success); ?></p><?php endif; ?>

  <form method="post">
    Nombre: <input name="nombre" value=""><br>
    Apellidos: <input name="apellidos" value=""><br>
    DNI: <input name="dni" value=""><br>
    Fecha Nac: <input name="fecha_nacimiento" placeholder="YYYY-MM-DD"><br>
    Email: <input name="email" value=""><br>
    Delegación (id): <input name="delegacion_id" value=""><br>
    <button type="submit">Guardar</button>
  </form>
  <p><a href="list.php">Volver a la lista</a></p>
</body>
</html>
