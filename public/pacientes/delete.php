<?php
session_start();

if(!isset($_SESSION['usuario'])){

    header('Location: ../auth/login.php');

    exit;
}
require_once __DIR__ . '/../../db/class.DataBase.php';
require_once __DIR__ . '/../../class/dao/PacienteDAO.php';

$db = new DataBase();

$dao = new PacienteDAO($db);

$id = $_GET['id'] ?? null;

if($id){

    $dao->delete((int)$id);

}

header("Location: list.php");

exit;