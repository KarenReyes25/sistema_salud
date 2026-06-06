<?php
session_start();
include("../config/conexion.php");

if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 1) {
    header("Location: ../login/login.php");
    exit();
}
/** @var mysqli $conexion */
// Ejemplo de estadísticas rápidas
$total_alumnos = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS total FROM usuarios WHERE id_rol=2"))['total'];
$total_expedientes = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS total FROM expedientes"))['total'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body>
    <div class="container">
        <h2>Dashboard Administrador</h2>
        <p>Total de alumnos registrados: <b><?php echo $total_alumnos; ?></b></p>
        <p>Total de expedientes creados: <b><?php echo $total_expedientes; ?></b></p>
        <a href="menu_admin.php">Volver al menú</a>
    </div>
</body>
</html>
