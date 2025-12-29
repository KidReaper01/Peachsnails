<?php
$host = "sql104.infinityfree.com";
$user = "if0_40732969";
$pass = "6zjLbNWNNoW";
$db = "if0_40732969_peaches_db";

$conexion = new mysqli($host, $user, $pass, $db);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8");
?>