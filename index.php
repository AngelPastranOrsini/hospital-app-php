<?php
require_once __DIR__."/db/class.DataBase.php";

$db = new DataBase();

try {
    $db->conectar();
} catch (DBConnectionException $e) {
    echo "No se ha podido atender su petición. Inténtelo de nuevo más tarde.";
}


// Creamos la consulta y la intentamos ejecutar
$sql = "SELECT nombre FROM productos WHERE id > 3";
try {
    $datos = $db->ejecutarConsulta($sql);
} catch (DBConnectionException $e) {
    echo "No se ha podido conectar con la DB";
} catch (DBQueryException $e) {
    echo "Error con la consulta";
}

echo "<pre>";
print_r($datos);
echo "</pre>";