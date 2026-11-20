<?php

header("Content-Type: application/json; charset=UTF-8");

require_once "conexion.php";

$datos = json_decode(file_get_contents("php://input"), true);

if (!isset($datos["id"])) {
    echo json_encode([
        "success" => false,
        "mensaje" => "Falta el ID del usuario"
    ]);
    exit;
}

$id = intval($datos["id"]);

$stmt = $conn->prepare(
    "DELETE FROM usuarios WHERE id = ?"
);

$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    echo json_encode([
        "success" => true,
        "mensaje" => "Usuario eliminado correctamente"
    ]);

} else {

    echo json_encode([
        "success" => false,
        "mensaje" => "Error al eliminar el usuario"
    ]);
}

$stmt->close();
$conn->close();

?>
