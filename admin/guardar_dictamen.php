<?php
session_start();
include("../config/conexion.php");

if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 1) {
    header("Location: ../login/login.php");
    exit();
}

include("../config/conexion.php");

/** @var mysqli $conexion */

if(!isset($_SESSION['id_usuario']))
{
    header("Location: ../login/login.php");
    exit();
}

$id_expediente =
$_POST['id_expediente'];

$dictamen =
$_POST['dictamen'];

mysqli_query(

$conexion,

"

UPDATE expedientes
SET dictamen='$dictamen'
WHERE id_expediente='$id_expediente'

"

);

header("Location: expedientes.php");