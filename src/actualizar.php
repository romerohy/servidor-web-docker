<?php

header("Content-Type: application/json; charset=UTF-8");

require_once "conexion.php";

$datos = json_decode(file_get_contents("php://input"), true);

if (
    !isset($datos["id"]) ||
    !isset($datos["nombre"]) ||
    !isset($datos["email"]) ||
    !isset($datos["telefono"])
) {
    echo json_encode([
        "success" => false,
        "mensaje" => "Faltan datos"
    ]);
    exit;
}

$id = intval($datos["id"]);
$nombre = trim($datos["nombre"]);
$correo = trim($datos["email"]);
$telefono = trim($datos["telefono"]);

$stmt = $conn->prepare(
    "UPDATE usuarios
     SET nombre = ?, correo = ?, telefono = ?
     WHERE id = ?"
);

$stmt->bind_param(
    "sssi",
    $nombre,
    $correo,
    $telefono,
    $id
);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "mensaje" => "Usuario actualizado correctamente"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "mensaje" => "Error al actualizar"
    ]);
}

$stmt->close();
$conn->close();

?>
