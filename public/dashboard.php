<?php
session_start();

if(!isset($_SESSION['usuario'])){

    header('Location: auth/login.php');

    exit;
}
require_once __DIR__ . '/../db/class.DataBase.php';

$db = new DataBase();

$totalPacientes = $db->ejecutarConsulta(
    "SELECT COUNT(*) as total FROM pacientes"
)[0]['total'];

$totalDelegaciones = $db->ejecutarConsulta(
    "SELECT COUNT(*) as total FROM delegacion"
)[0]['total'];

$totalFotos = $db->ejecutarConsulta(
    "SELECT COUNT(*) as total FROM pacientes WHERE foto IS NOT NULL"
)[0]['total'];

$ultimoPaciente = $db->ejecutarConsulta(
    "SELECT nombre, apellidos FROM pacientes ORDER BY id DESC LIMIT 1"
);
$delegacionesChart = $db->ejecutarConsulta("
    SELECT delegacion_id, COUNT(*) as total
    FROM pacientes
    GROUP BY delegacion_id
");
$labels = [];
$totales = [];

foreach($delegacionesChart as $d){

    $labels[] = "Delegación " . $d['delegacion_id'];

    $totales[] = $d['total'];
}

$ultimosPacientes = $db->ejecutarConsulta(
    "SELECT nombre, apellidos, email 
     FROM pacientes 
     ORDER BY id DESC 
     LIMIT 5"
);

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Dashboard Hospital</title>

<link rel="stylesheet" href="../db/assets/css/style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
<style>
body{
    margin:0;
    font-family:Arial;
    background:#f4f6f9;
    font-size:16px;
}

.sidebar{

    position:fixed;

    left:0;

    top:0;

    width:200px;

    height:100%;

    background:#0d6efd;

    padding-top:20px;

    box-shadow:2px 0 10px rgba(0,0,0,0.2);

    z-index:1000;

    overflow-y:auto;
}
.sidebar-logo{

    text-align:center;

    color:white;

    margin-bottom:40px;
}
.sidebar-logo h2{

    font-size:24px;

    margin-top:10px;

    margin-bottom:5px;
}

.sidebar-logo p{

    font-size:12px;

    color:#dbeafe;

    text-align:center;

    line-height:18px;

    padding:0 10px;
}
.logo{

    width:120px;

    margin-bottom:15px;

    border-radius:15px;

    background:white;

    padding:8px;
}

.sidebar a{
    display:block;
    color:white;
    padding:14px 20px;
    text-decoration:none;
    font-size:18px;
    transition:0.3s;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.2);
}

.main-content{
    margin-left:220px;
    padding:30px;
}
h1{
    margin-top:20px;
    margin-bottom:30px;
    color:#0d6efd;
}
.dashboard-grid{

    display:grid;

    grid-template-columns: repeat(auto-fit,minmax(250px,1fr));

    gap:20px;

    margin-top:30px;
}

.dashboard-card{

    background:white;
    border-radius:20px;
    padding:30px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
    text-align:center;

    transition:0.3s;
    cursor:pointer;
    position:relative;
    overflow:hidden;
}

.dashboard-card:hover{

    transform:translateY(-8px);

    box-shadow:0 10px 20px rgba(0,0,0,0.15);
}

.dashboard-card::before{

    content:'';

    position:absolute;

    top:0;
    left:0;

    width:100%;
    height:6px;

    background:#0d6efd;
}

.dashboard-card h2{

    font-size:40px;
    color:#0d6efd;
    margin-bottom:10px;
    font-weight:bold;
}

.dashboard-card p{
    color:#666;
    font-size:18px;
}

.section{
    background:white;
    margin-top:30px;
    padding:25px;
    border-radius:15px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

.section h2{
    margin-bottom:20px;
    color:#0d6efd;
}

.activity-table{
    width:100%;
    border-collapse:collapse;
}

.activity-table th{
    background:#0d6efd;
    color:white;
    padding:12px;
}

.activity-table td{
    padding:12px;
    border-bottom:1px solid #ddd;
}

.activity-table tr:hover{
    background:#f4f4f4;
}

.nav-links{
    float:right;
}

.nav-links a{
    color:white;
    margin-left:20px;
    text-decoration:none;
    font-weight:bold;
}
@media(max-width:900px){

    .main-content{

        margin-left:0;

        padding:20px;
    }

    .sidebar{

        width:100%;

        height:auto;

        position:relative;
    }

    .dashboard-grid{

        grid-template-columns:1fr;
    }
}
.footer{

    margin-top:40px;

    padding:20px;

    text-align:center;

    background:white;

    border-radius:15px;

    color:#666;

    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}
</style>
</head>

<body>
<div class="sidebar">

    <div class="sidebar-logo">

        <img src="../db/assets/img/logo.png" class="logo">

        <h2>Centro Médico Serenidad</h2>

    <p>Salud y Bienestar a su Alcance</p>

    </div>

    <a href="dashboard.php">📊 Dashboard</a>

    <a href="pacientes/list.php">👥 Pacientes</a>

    <a href="reporte.php">📄 Reportes</a>

    <a href="auth/logout.php">🚪 Cerrar Sesión</a>

</div>

<div class="main-content">

            
                Centro Médico Serenidad
            </div>

            <div style="
                font-size:13px;
                color:#dbeafe;
            ">
                Salud y Bienestar a su Alcance
            </div>

        </div>

    </div>



<div class="container">

<h1>Dashboard General</h1>

<div class="dashboard-grid">

    <div class="dashboard-card">

        <div style="font-size:40px;">👥</div>

        <h2><?= $totalPacientes ?></h2>

        <p>Total Pacientes</p>

    </div>

    <div class="dashboard-card">

        <div style="font-size:40px;">🏥</div>

        <h2><?= $totalDelegaciones ?></h2>

        <p>Delegaciones</p>

    </div>

    <div class="dashboard-card">

        <div style="font-size:40px;">📸</div>

        <h2><?= $totalFotos ?></h2>

        <p>Pacientes con Foto</p>

    </div>

    <div class="dashboard-card">

        <div style="font-size:40px;">🧑</div>

        <h2>

            <?php if($ultimoPaciente): ?>

                <?= $ultimoPaciente[0]['nombre'] ?>

            <?php endif; ?>

        </h2>

        <p>Último Paciente</p>

    </div>

</div>

<div class="section">

    <h2>Actividad Reciente</h2>

    <table class="activity-table">

        <thead>

            <tr>
                <th>Nombre</th>
                <th>Apellidos</th>
                <th>Email</th>
            </tr>

        </thead>

        <tbody>

        <?php foreach($ultimosPacientes as $p): ?>

            <tr>

                <td><?= $p['nombre'] ?></td>

                <td><?= $p['apellidos'] ?></td>

                <td><?= $p['email'] ?></td>

            </tr>

        <?php endforeach; ?>

        </tbody>

    </table>

</div>

<br>
<div class="section">

    <h2>Comparativa Delegaciones</h2>

    <div style="height:400px;">

        <div style="height:300px; max-width:800px; margin:auto;">
    <canvas id="graficoBarras"></canvas>
</div>

    </div>

</div>


<div class="section">

    <h2>Pacientes por Delegación</h2>

    <div style="width:450px; height:450px; margin:auto;">

        <div style="height:350px; max-width:500px; margin:auto;">
    <canvas id="graficoPacientes"></canvas>
</div>

    </div>

</div>
<a href="pacientes/list.php" class="btn">
    👥 Ver Pacientes
</a>

</div>
<script>

const ctx = document.getElementById('graficoPacientes');

new Chart(ctx, {

    type: 'doughnut',

    data: {

        labels: <?= json_encode($labels) ?>,

        datasets: [{

            label: 'Pacientes',

            data: <?= json_encode($totales) ?>,

            borderWidth: 1

        }]
    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        plugins: {

            legend: {
                position: 'top'
            },

            datalabels: {

                color: '#fff',

                font: {
                    weight: 'bold',
                    size: 16
                },

                formatter: (value, context) => {

                    let total = context.chart.data.datasets[0].data
                        .reduce((a, b) => a + b, 0);

                    let percentage = (value / total * 100).toFixed(1);

                    return percentage + "%";
                }

            }

        }

    },

    plugins: [ChartDataLabels]

});
const ctxBar = document.getElementById('graficoBarras');

new Chart(ctxBar, {

    type: 'bar',

    data: {

        labels: <?= json_encode($labels) ?>,

        datasets: [{

            label: 'Cantidad Pacientes',

            data: <?= json_encode($totales) ?>,

            borderWidth: 1,

            borderRadius: 10

        }]
    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        scales: {

            y: {
                beginAtZero: true
            }

        },

        plugins: {

            legend: {
                display: false
            }

        }

    }

});
</script>
<footer class="footer">

    © 2026 Centro Médico Serenidad | Sistema de Gestión Hospitalaria

</footer>
</style>


</style>
</body>
</div>
</html>