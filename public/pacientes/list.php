<?php
// public/pacientes/list.php
session_start();

if(!isset($_SESSION['usuario'])){

    header('Location: ../auth/login.php');

    exit;
}

require_once __DIR__ . '/../../db/class.DataBase.php';
require_once __DIR__ . '/../../class/dao/PacienteDAO.php';

$db = new DataBase();
$dao = new PacienteDAO($db);

$buscar = trim($_GET['buscar'] ?? '');

if($buscar){
    $pacientes = $dao->buscar($buscar);
}else{
    $pacientes = $dao->findAll();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Hospital App</title>

    <link rel="stylesheet" href="../../db/assets/css/style.css">
</head>

<body>

    <div class="navbar">

    🏥 Hospital App

    <div class="nav-links">

        <a href="../dashboard.php">
            Dashboard
        </a>

        <a href="list.php">
            Pacientes
        </a>

    </div>

</div>

    <div class="container">

        <div class="card">

            <h1>Lista de Pacientes</h1>
            <form method="GET" style="margin-bottom:20px;">

    <input
        type="text"
        name="buscar"
        placeholder="Buscar por nombre o DNI"
        value="<?= htmlspecialchars($buscar) ?>"
        style="
            padding:10px;
            width:300px;
            border-radius:8px;
            border:1px solid #ccc;
        "
    >

    <button type="submit" class="btn">
        🔍 Buscar
    </button>

</form>

            <a href="add.php" class="btn">
                ➕ Nuevo Paciente
            </a>

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Foto</th>
                        <th>Nombre</th>
                        <th>Apellidos</th>
                        <th>DNI</th>
                        <th>Email</th>
                        <th>Delegación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach($pacientes as $p): ?>

                    <tr>

                        <td><?= $p->getId() ?></td>

                        <td>

                            <?php if($p->getFoto()): ?>

                                <img
                                    src="../../db/assets/uploads/<?= $p->getFoto() ?>"
                                    width="70"
                                    height="70"
                                    style="border-radius:50%; object-fit:cover;"
                                >

                            <?php else: ?>

                                <img
                                    src="https://cdn-icons-png.flaticon.com/512/149/149071.png"
                                    width="70"
                                    height="70"
                                    style="border-radius:50%; object-fit:cover;"
                                >

                            <?php endif; ?>

                        </td>

                        <td><?= $p->getNombre() ?></td>

                        <td><?= $p->getApellidos() ?></td>

                        <td><?= $p->getDni() ?></td>

                        <td><?= $p->getEmail() ?></td>

                        <td><?= $p->getDelegacionId() ?></td>

                        <td>

                            <a
                                href="edit.php?id=<?= $p->getId() ?>"
                                class="btn-edit"
                            >
                                Editar
                            </a>

                            <a
                                href="delete.php?id=<?= $p->getId() ?>"
                                class="btn-delete"
                                onclick="return confirm('¿Eliminar paciente?')"
                            >
                                Eliminar
                            </a>

                        </td>

                    </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</body>

</html>