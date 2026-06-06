<?php
session_start();
include("../config/conexion.php");

/** @var mysqli $conexion */

// Activar errores para depuración
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre   = trim($_POST['nombre']);
    $password = trim($_POST['password']);

    // Buscar usuario por nombre
    $stmt = $conexion->prepare("SELECT id_usuario, expediente, password, id_rol FROM usuarios WHERE nombre = ?");
    $stmt->bind_param("s", $nombre);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $usuario = $result->fetch_assoc();

        // Verificar contraseña
        if (password_verify($password, $usuario['password'])) {
            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['expediente'] = $usuario['expediente'];
            $_SESSION['id_rol']     = $usuario['id_rol'];

            // Redirigir según rol
            if ($usuario['id_rol'] == 1) {
                header("Location: ../admin/menu_admin.php");
                exit();
            } else {
                // Mostrar mensaje de bienvenida con expediente
                echo "
                <!DOCTYPE html>
                <html lang='es'>
                <head>
                    <meta charset='UTF-8'>
                    <title>Bienvenido</title>
                    <style>
                        body { font-family: Arial, sans-serif; text-align: center; margin-top: 50px; }
                        h2 { color: green; }
                        p { font-size: 16px; }
                        a { display: inline-block; margin-top: 20px; text-decoration: none; color: #0066cc; }
                    </style>
                </head>
                <body>
                    <h2>Bienvenido, $nombre</h2>
                    <p>Tu número de expediente es: <b>".$usuario['expediente']."</b></p>
                    <p>Accede a tu panel de alumno desde aquí:</p>
                    <a href='../alumno/menu_alumno.php'>Ir al Panel de Alumno</a>
                </body>
                </html>
                ";
                exit();
            }
        } else {
            echo "<script>alert('Contraseña incorrecta'); window.location='login.php';</script>";
        }
    } else {
        echo "<script>alert('Usuario no encontrado'); window.location='login.php';</script>";
    }

    $stmt->close();
    $conexion->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body>
    <div class="container">
        <h2>LOGIN</h2>
        <form action="login.php" method="POST">
            <label>Nombre</label>
            <input type="text" name="nombre" required>
            <label>Contraseña</label>
            <input type="password" name="password" required>
            <button type="submit">Ingresar</button>
        </form>
        <br>
        <form action="registro.php" method="GET">
            <button type="submit">Registrarse</button>
        </form>
    </div>
</body>
</html>
