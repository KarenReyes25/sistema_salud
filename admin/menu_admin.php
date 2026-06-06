<?php
session_start();
include("../config/conexion.php");

// Validar que sea admin
if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 1) {
    header("Location: ../login/login.php");
    exit();
}
/** @var mysqli $conexion */
// Registrar acceso en bitácora
mysqli_query($conexion, "
    INSERT INTO bitacora (id_usuario, accion, fecha) 
    VALUES ('".$_SESSION['id_usuario']."', 'Acceso a menú admin', NOW())
");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Menú Administrador</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body>
    <div class="container">
        <h2>Panel de Administración</h2>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="expedientes.php">Ver Expedientes</a></li>
            <li><a href="informes.php">Generar Informes</a></li>
            <li><a href="guardar_dictamen.php">Dictámenes</a></li>
            <li><a href="ver_documentos.php">Documentos</a></li>
        </ul>
        <br>
        <a href="../login/logout.php">Cerrar Sesión</a>
    </div>
</body>
</html>
