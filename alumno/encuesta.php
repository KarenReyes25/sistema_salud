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

<title>Encuesta</title>

<link rel="stylesheet"
href="../assets/css/estilos.css">

</head>

<body>

<div class="container">

<h2>ENCUESTA INICIAL</h2>

<form
action="guardar_encuesta.php"
method="POST">

<label>

¿Acepta responder la encuesta?

</label>

<select
name="respuesta"
required>

<option value="">
Seleccione
</option>

<option value="SI">
SI
</option>

<option value="NO">
NO
</option>

</select>

<button type="submit">

Guardar

</button>

</form>

<div class="footer">
© TESCHI - Proyecto de Titulación 2026
</div>

</div>

</body>
</html>