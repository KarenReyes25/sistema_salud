<?php
session_start();
include("../config/conexion.php");

// Validar que sea admin
if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 1) {
    header("Location: ../login/login.php");
    exit();
}
/** @var mysqli $conexion */

// Estadísticas: alumnos por carrera
$carreras = mysqli_query($conexion, "
    SELECT c.nombre AS carrera, COUNT(u.id_usuario) AS total
    FROM usuarios u
    INNER JOIN carreras c ON u.id_carrera = c.id_carrera
    WHERE u.id_rol = 2
    GROUP BY c.nombre
");

// Estadísticas: alumnos por periodo
$periodos = mysqli_query($conexion, "
    SELECT p.nombre AS periodo, COUNT(u.id_usuario) AS total
    FROM usuarios u
    INNER JOIN periodos p ON u.id_periodo = p.id_periodo
    WHERE u.id_rol = 2
    GROUP BY p.nombre
");

// Estadísticas: enfermedades más comunes
$enfermedades = mysqli_query($conexion, "
    SELECT e.nombre AS enfermedad, COUNT(ee.id_enfermedad) AS total
    FROM expediente_enfermedades ee
    INNER JOIN enfermedades e ON ee.id_enfermedad = e.id_enfermedad
    GROUP BY e.nombre
    ORDER BY total DESC
    LIMIT 5
");

// Estadísticas: consumos más comunes
$consumos = mysqli_query($conexion, "
    SELECT c.nombre AS consumo, COUNT(ec.id_consumo) AS total
    FROM expediente_consumos ec
    INNER JOIN consumos c ON ec.id_consumo = c.id_consumo
    GROUP BY c.nombre
    ORDER BY total DESC
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Informes</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
    <style>
        table { border-collapse: collapse; margin: 20px auto; }
        th, td { border: 1px solid #ccc; padding: 8px 12px; text-align: center; }
        h2 { text-align: center; margin-top: 30px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Informes y Estadísticas</h2>

        <h3>Alumnos por Carrera</h3>
        <table>
            <tr><th>Carrera</th><th>Total</th></tr>
            <?php while($row = mysqli_fetch_assoc($carreras)) { ?>
            <tr>
                <td><?php echo $row['carrera']; ?></td>
                <td><?php echo $row['total']; ?></td>
            </tr>
            <?php } ?>
        </table>

        <h3>Alumnos por Periodo</h3>
        <table>
            <tr><th>Periodo</th><th>Total</th></tr>
            <?php while($row = mysqli_fetch_assoc($periodos)) { ?>
            <tr>
                <td><?php echo $row['periodo']; ?></td>
                <td><?php echo $row['total']; ?></td>
            </tr>
            <?php } ?>
        </table>

        <h3>Enfermedades más comunes</h3>
        <table>
            <tr><th>Enfermedad</th><th>Total</th></tr>
            <?php while($row = mysqli_fetch_assoc($enfermedades)) { ?>
            <tr>
                <td><?php echo $row['enfermedad']; ?></td>
                <td><?php echo $row['total']; ?></td>
            </tr>
            <?php } ?>
        </table>

        <h3>Consumos más comunes</h3>
        <table>
            <tr><th>Consumo</th><th>Total</th></tr>
            <?php while($row = mysqli_fetch_assoc($consumos)) { ?>
            <tr>
                <td><?php echo $row['consumo']; ?></td>
                <td><?php echo $row['total']; ?></td>
            </tr>
            <?php } ?>
        </table>

        <br>
        <a href="menu_admin.php">Volver al menú</a>
    </div>
</body>
</html>
