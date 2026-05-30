<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../db/class.DataBase.php';

use Dompdf\Dompdf;

$db = new DataBase();

$pacientes = $db->ejecutarConsulta("
    SELECT *
    FROM pacientes
    ORDER BY id DESC
");

$totalPacientes = count($pacientes);
$logo = 'data:image/png;base64,' . base64_encode(
    file_get_contents(__DIR__ . '/../db/assets/img/logo.png')
);
$html = '

<style>

body{

    font-family:Arial;

    color:#333;

    padding:20px;
}

h1{
    color:#0d6efd;
}

table{

    border-collapse:collapse;

    width:100%;

    margin-top:20px;
}

th{

    background:#0d6efd;

    color:white;

    font-size:13px;
}

th,td{

    border:1px solid #ddd;

    padding:12px;

    text-align:left;

    font-size:12px;
}

</style>

<div style="text-align:center;">

    <img
    src="'.$logo.'"
    width="120"
    >

    <h1>Centro Médico Serenidad</h1>

    <p style="color:gray;">
        Sistema de Gestión Hospitalaria
    </p>

</div>

<h3>Reporte Ejecutivo</h3>

<p><strong>Fecha:</strong> '.date("d/m/Y H:i").'</p>

<p><strong>Total Pacientes:</strong> '.$totalPacientes.'</p>

<hr>

<h3>Listado de Pacientes</h3>

<table>

<tr>

    <th>ID</th>
    <th>Nombre</th>
    <th>Apellidos</th>
    <th>DNI</th>
    <th>Email</th>

</tr>

';

foreach($pacientes as $p){

    $html .= '

    <tr>

        <td>'.$p['id'].'</td>

        <td>'.$p['nombre'].'</td>

        <td>'.$p['apellidos'].'</td>

        <td>'.$p['dni'].'</td>

        <td>'.$p['email'].'</td>

    </tr>

    ';
}

$html .= '

</table>

<br><br>

<hr>

<p style="text-align:center; color:gray; font-size:11px;">

© 2026 Centro Médico Serenidad |
Reporte generado automáticamente

</p>

';

$dompdf = new Dompdf();

$dompdf->loadHtml($html);

$dompdf->setPaper('A4', 'portrait');

$dompdf->render();

$dompdf->stream("reporte_hospital.pdf", [
    "Attachment" => false
]);