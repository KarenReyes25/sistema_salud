<?php

session_start();

include("../config/conexion.php");

/** @var mysqli $conexion */

$expediente = $_POST['expediente'];

$password = $_POST['password'];

$sql = "
SELECT *
FROM usuarios
WHERE expediente='$expediente'
";

$res = mysqli_query(
$conexion,
$sql
);

if(mysqli_num_rows($res)==0){

die("Usuario no encontrado");

}

$usuario =
mysqli_fetch_assoc($res);

if(
password_verify(
$password,
$usuario['password']
)
){

$_SESSION['id_usuario']
=
$usuario['id_usuario'];

$_SESSION['nombre']
=
$usuario['nombre'];

$_SESSION['expediente']
=
$usuario['expediente'];

$_SESSION['rol']
=
$usuario['id_rol'];

if(
$usuario['id_rol']==1
){

header(
    "Location: ../admin/menu_admin.php"
    );

}else{

header(
"Location: ../alumno/inicio.php"
);

}

}else{

echo "Contraseña incorrecta";

}