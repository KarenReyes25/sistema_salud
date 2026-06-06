<?php
session_start();
if(!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 2){
    header("Location: ../login/login.php");
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Panel Alumno</title>

<link rel="stylesheet"
href="../assets/css/estilos.css">

</head>

<body>

<div class="container">

<h2>BIENVENIDO</h2>

<h3>

<?php
echo $_SESSION['nombre'];
?>

</h3>

<h4>

<?php
echo $_SESSION['expediente'];
?>

</h4>

<form action="encuesta.php">

<button>
Contestar Encuesta
</button>

</form>

<form action="examen.php">

<button>
Mi Expediente
</button>

</form>

<form action="documentos.php">

<button>
Mis Documentos
</button>

</form>

<form action="../login/logout.php">

<button>
Cerrar Sesión
</button>

</form>

<div class="footer">
© TESCHI - Proyecto de Titulación 2026
</div>

</div>

</body>
</html>