<?php
include("../config/conexion.php");

/** @var mysqli $conexion */

error_reporting(E_ALL);
ini_set('display_errors', 1);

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

    if (!$stmt) {
        die("Error en la preparación de la consulta: " . $conexion->error);
    }

    $stmt->bind_param("sssii", $expediente, $nombre, $password, $id_carrera, $id_periodo);

    if ($stmt->execute()) {
        ?>
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <title>Registro exitoso</title>
            <style>
                body { font-family: Arial, sans-serif; text-align: center; margin-top: 50px; }
                h2 { color: green; }
                p { font-size: 16px; }
                .btn {
                    display: inline-block;
                    margin-top: 20px;
                    padding: 10px 20px;
                    background-color: #28a745;
                    color: white;
                    font-size: 16px;
                    border: none;
                    border-radius: 5px;
                    text-decoration: none;
                    cursor: pointer;
                    transition: background-color 0.3s ease;
                }
                .btn:hover {
                    background-color: #218838;
                }
            </style>
        </head>
        <body>
            <h2>Alumno registrado correctamente</h2>
            <p>Número de expediente: <b><?php echo $expediente; ?></b></p>
            <p>Haz clic en el botón para ir al login:</p>
            <a href="/SISTEMA_SALUD/login/login.php" class="btn">Ir al Login</a>
        </body>
        </html>
        <?php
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

