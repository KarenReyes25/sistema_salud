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
include("../config/conexion.php");

$id_usuario = $_GET['id'];

$docs = mysqli_query(

$conexion,

"

SELECT *
FROM documentos
WHERE id_usuario='$id_usuario'

"

);

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Documentos</title>

<style>

body{
font-family:Segoe UI;
background:#f4f6f9;
padding:20px;
}

table{
width:100%;
border-collapse:collapse;
background:white;
}

th,td{
border:1px solid #ccc;
padding:10px;
}

th{
background:#0066cc;
color:white;
}

</style>

</head>
<body>

<h2>Documentos del Alumno</h2>

<table>

<tr>
<th>Documento</th>
<th>Fecha</th>
<th>Descargar</th>
</tr>

<?php

while($d=mysqli_fetch_assoc($docs))
{

?>

<tr>

<td>
<?php echo $d['nombre_documento']; ?>
</td>

<td>
<?php echo $d['fecha_subida']; ?>
</td>

<td>

<a
href="<?php echo $d['url_documento']; ?>"
target="_blank"
>
Ver archivo
</a>

</td>

</tr>

<?php
}
?>

</table>

<br>

<a href="expedientes.php">
<button>
Regresar
</button>
</a>

</body>
</html>