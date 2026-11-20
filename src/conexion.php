<?php

$host = getenv("DB_HOST") ?: "mysql";
$usuario = getenv("DB_USER") ?: "root";
$password = getenv("MYSQL_ROOT_PASSWORD");
$base_datos = getenv("MYSQL_DATABASE");

$conn = new mysqli(
    $host,
    $usuario,
    $password,
    $base_datos
);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

?>
