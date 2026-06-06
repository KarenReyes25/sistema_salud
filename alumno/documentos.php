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

<title>Documentos</title>

<link rel="stylesheet"
href="../assets/css/estilos.css">

</head>

<body>

<div class="container">

<h2>SUBIR DOCUMENTOS</h2>

<form
action="guardar_documento.php"
method="POST"
enctype="multipart/form-data">

<label>

Seleccionar archivo

</label>

<input
type="file"
name="archivo"
required
>

<button>

Subir Documento

</button>

</form>

<div class="footer">
© TESCHI - Proyecto de Titulación 2026
</div>

</div>

</body>
</html>