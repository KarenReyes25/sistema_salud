<?php

include("../config/conexion.php");

/** @var mysqli $conexion */

$carreras = mysqli_query(
    $conexion,
    "SELECT * FROM carreras"
);

$periodos = mysqli_query(
    $conexion,
    "SELECT * FROM periodos"
);

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Registro de Alumno</title>

    <link rel="stylesheet" href="../assets/css/estilos.css">

</head>

<body>

    <div class="container">

        <h2>REGISTRO DE ALUMNO</h2>

        <form action="<form action="../login/guardar_usuario.php" method="POST">
" method="POST">

            <label>Nombre Completo</label>

            <input
                type="text"
                name="nombre"
                required
            >

            <label>Contraseña</label>

            <input
                type="password"
                name="password"
                required
            >

            <label>Carrera</label>

            <select name="id_carrera" required>

                <?php
                while($c = mysqli_fetch_assoc($carreras)){
                ?>

                <option value="<?php echo $c['id_carrera']; ?>">
                    <?php echo $c['nombre']; ?>
                </option>

                <?php
                }
                ?>

            </select>

            <label>Periodo</label>

            <select name="id_periodo" required>

                <?php
                while($p = mysqli_fetch_assoc($periodos)){
                ?>

                <option value="<?php echo $p['id_periodo']; ?>">
                    <?php echo $p['nombre']; ?>
                </option>

                <?php
                }
                ?>

            </select>

            <button type="submit">
                Registrarse
            </button>

        </form>

        <br>

        <form action="login.php" method="GET">
            <button type="submit">
                Volver al Login
            </button>
        </form>

        <div class="footer">
            © TESCHI - Proyecto de Titulación 2026
        </div>

    </div>

</body>
</html>