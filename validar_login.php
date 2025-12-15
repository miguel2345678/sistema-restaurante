<?php
session_start();
include "config/conexion.php";

$conexion = conectar();

$user = $_POST['usuario'];
$pass = md5($_POST['password']);

$sql = "SELECT * FROM usuarios 
        WHERE usuario='$user' AND password='$pass' AND estado=1";

$res = mysqli_query($conexion, $sql);

if(mysqli_num_rows($res) == 1){
    $datos = mysqli_fetch_assoc($res);

    $_SESSION['id'] = $datos['id'];
    $_SESSION['rol'] = $datos['rol'];

    switch($datos['rol']){
        case 'admin':
            header("Location: admin/dashboard.php");
            break;
        case 'caja':
            header("Location: caja/dashboard.php");
            break;
        case 'cocina':
            header("Location: cocina/dashboard.php");
            break;
        case 'mesero':
            header("Location: mesero/dashboard.php");
            break;
    }
}else{
    echo "<script>alert('Datos incorrectos'); location.href='index.php';</script>";
}
