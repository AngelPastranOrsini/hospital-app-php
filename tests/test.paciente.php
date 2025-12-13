<?php
// tests/test.paciente.php
require_once __DIR__ . '/../db/class.DataBase.php';
require_once __DIR__ . '/../class/dao/PacienteDAO.php';
require_once __DIR__ . '/../class/class.Paciente.php';

$db = new DataBase();
$dao = new PacienteDAO($db);

echo "TEST: crear paciente válido\n";
try {
    $p = new Paciente("Prueba", "Automatica", "12345678Z", "1990-01-01", "prueba@test.com", 1);
    $id = $dao->insert($p);
    echo "  -> OK id={$id}\n";
} catch (Exception $e) {
    echo "  -> ERROR: " . $e->getMessage() . "\n";
}

echo "TEST: DNI inválido\n";
try {
    $p2 = new Paciente("X", "Y", "00000000A"); // DNI incorrecto
    $dao->insert($p2);
    echo "  -> ERROR: se esperaba InvalidDniException\n";
} catch (Exception $e) {
    echo "  -> Capturada excepción (esperada): " . get_class($e) . " - " . $e->getMessage() . "\n";
}
