<?php
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = ''; // si usás contraseña, ponela acá
$DB_NAME = 'act20db';

$conexion = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conexion->connect_errno) {
    die("Error de conexión: " . $conexion->connect_error);
}
$conexion->set_charset("utf8mb4");
