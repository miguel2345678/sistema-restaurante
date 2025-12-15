<?php
include "../config/conexion.php";
$cn = conectar();

$nombre = $_POST['nombre'];
$user = $_POST['usuario'];
$pass = md5($_POST['password']);
$rol = $_POST['rol'];

mysqli_query($cn,
"INSERT INTO usuarios (nombre, usuario, password, rol)
 VALUES ('$nombre','$user','$pass','$rol')");

header("Location: usuarios.php");
