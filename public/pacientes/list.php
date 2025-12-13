<?php
// public/pacientes/list.php
require_once __DIR__ . '/../../db/class.DataBase.php';
require_once __DIR__ . '/../../class/dao/PacienteDAO.php';

$db = new DataBase();
$dao = new PacienteDAO($db);
$pacientes = $dao->findAll();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Lista Pacientes</title></head><body>
<h1>Lista Pacientes</h1>
<p><a href="add.php">Nuevo paciente</a></p>
<table border="1" cellpadding="6">
  <tr><th>ID</th><th>Nombre</th><th>Apellidos</th><th>DNI</th><th>Email</th><th>Delegación</th></tr>
  <?php foreach($pacientes as $p): ?>
    <tr>
      <td><?php echo htmlspecialchars($p->getId()); ?></td>
      <td><?php echo htmlspecialchars($p->getNombre()); ?></td>
      <td><?php echo htmlspecialchars($p->getApellidos()); ?></td>
      <td><?php echo htmlspecialchars($p->getDni()); ?></td>
      <td><?php echo htmlspecialchars($p->getEmail()); ?></td>
      <td><?php echo htmlspecialchars($p->getDelegacionId()); ?></td>
    </tr>
  <?php endforeach; ?>
</table>
</body></html>
