<?php
include("../config/conexion.php");

/** @var mysqli $conexion */

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre     = trim($_POST['nombre']);
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $id_carrera = intval($_POST['id_carrera']);
    $id_periodo = intval($_POST['id_periodo']);
    $expediente = "ALU" . rand(10000, 99999);

    $stmt = $conexion->prepare("
        INSERT INTO usuarios 
        (expediente, nombre, password, id_carrera, id_periodo, id_rol) 
        VALUES (?, ?, ?, ?, ?, 2)
    ");

    $stmt->bind_param("sssii", $expediente, $nombre, $password, $id_carrera, $id_periodo);

    if ($stmt->execute()) {
        // Mostrar mensaje en HTML y redirigir al login después de 3 segundos
        echo "
        <!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <meta http-equiv='refresh' content='3;url=login.php'>
            <title>Registro exitoso</title>
            <style>
                body { font-family: Arial, sans-serif; text-align: center; margin-top: 50px; }
                h2 { color: green; }
                p { font-size: 16px; }
                a { display: inline-block; margin-top: 20px; text-decoration: none; color: #0066cc; }
            </style>
        </head>
        <body>
            <h2>Alumno registrado correctamente</h2>
            <p>Número de expediente: <b>$expediente</b></p>
            <p>Serás redirigido al login en unos segundos...</p>
            <a href='login.php'>Ir al Login ahora</a>
        </body>
        </html>
        ";
    } else {
        echo "
        <script>
            alert('Error al registrar: " . addslashes($stmt->error) . "');
            window.location = 'registro.php';
        </script>
        ";
    }

    $stmt->close();
    $conexion->close();
} else {
    header("Location: registro.php");
    exit;
}
?>
