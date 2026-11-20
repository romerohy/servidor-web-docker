<?php

header("Content-Type: application/json; charset=UTF-8");

require_once "conexion.php";

$sql = "SELECT id, nombre, correo, telefono
        FROM usuarios
        ORDER BY id DESC";

$resultado = $conn->query($sql);

$usuarios = [];

while ($fila = $resultado->fetch_assoc()) {
    $usuarios[] = $fila;
}

echo json_encode($usuarios);

$conn->close();

?>
