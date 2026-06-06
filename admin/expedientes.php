<?php
session_start();
include("../config/conexion.php");

if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 1) {
    header("Location: ../login/login.php");
    exit();
}
/** @var mysqli $conexion */
$expedientes = mysqli_query($conexion, "
    SELECT e.id_expediente, u.nombre, e.nombre_completo, e.edad, e.carrera_seleccionada
    FROM expedientes e
    INNER JOIN usuarios u ON e.id_usuario = u.id_usuario
");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Expedientes</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body>
    <div class="container">
        <h2>Lista de Expedientes</h2>
        <table border="1" cellpadding="5">
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Nombre Completo</th>
                <th>Edad</th>
                <th>Carrera</th>
                <th>Acciones</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($expedientes)) { ?>
            <tr>
                <td><?php echo $row['id_expediente']; ?></td>
                <td><?php echo $row['nombre']; ?></td>
                <td><?php echo $row['nombre_completo']; ?></td>
                <td><?php echo $row['edad']; ?></td>
                <td><?php echo $row['carrera_seleccionada']; ?></td>
                <td><a href="ver_expediente.php?id=<?php echo $row['id_expediente']; ?>">Ver</a></td>
            </tr>
            <?php } ?>
        </table>
        <br>
        <a href="menu_admin.php">Volver al menú</a>
    </div>
</body>
</html>
