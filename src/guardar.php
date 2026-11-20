<?php

header("Content-Type: application/json; charset=UTF-8");

require_once "conexion.php";

$datos = json_decode(file_get_contents("php://input"), true);

if (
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

$nombre = trim($datos["nombre"]);
$correo = trim($datos["email"]);
$telefono = trim($datos["telefono"]);

$stmt = $conn->prepare(
    "INSERT INTO usuarios (nombre, correo, telefono)
     VALUES (?, ?, ?)"
);

$stmt->bind_param("sss", $nombre, $correo, $telefono);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "mensaje" => "Usuario guardado correctamente"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "mensaje" => "Error al guardar"
    ]);
}

$stmt->close();
$conn->close();

?>
