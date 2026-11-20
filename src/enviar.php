<?php

header("Content-Type: application/json; charset=UTF-8");

require_once "conexion.php";
require_once "correo_config.php";
require_once __DIR__ . "/vendor/autoload.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Recibir el ID enviado desde JavaScript
$datos = json_decode(file_get_contents("php://input"), true);

if (!isset($datos["id"])) {
    echo json_encode([
        "success" => false,
        "mensaje" => "Falta el ID del usuario"
    ]);
    exit;
}

$id = intval($datos["id"]);

// Buscar el usuario en MySQL
$stmt = $conn->prepare(
    "SELECT nombre, correo, telefono
     FROM usuarios
     WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($nombre, $correo, $telefono);

// Verificar que el usuario exista
if (!$stmt->fetch()) {
    echo json_encode([
        "success" => false,
        "mensaje" => "Usuario no encontrado"
    ]);

    $stmt->close();
    $conn->close();
    exit;
}

$stmt->close();
$conn->close();

// Crear PHPMailer
$mail = new PHPMailer(true);

try {

    // Configuración SMTP
    $mail->isSMTP();

    $mail->Host = SMTP_HOST;
    $mail->SMTPAuth = true;

    $mail->Username = SMTP_USUARIO;
    $mail->Password = SMTP_PASSWORD;

    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = SMTP_PORT;

    $mail->CharSet = "UTF-8";

    // Remitente
    $mail->setFrom(
        SMTP_USUARIO,
        SMTP_NOMBRE
    );

    // Destinatario
    $mail->addAddress(
        $correo,
        $nombre
    );

    // Contenido del correo
    $mail->isHTML(true);

    $mail->Subject = "Datos de tu registro";

    $mail->Body = "
        <h2>Datos registrados</h2>

        <p><strong>Nombre:</strong> " . htmlspecialchars($nombre) . "</p>

        <p><strong>Correo:</strong> " . htmlspecialchars($correo) . "</p>

        <p><strong>Teléfono:</strong> " . htmlspecialchars($telefono) . "</p>

        <p>Estos datos fueron enviados desde el sistema de registro.</p>
    ";

    $mail->AltBody =
        "Datos registrados\n\n" .
        "Nombre: " . $nombre . "\n" .
        "Correo: " . $correo . "\n" .
        "Teléfono: " . $telefono;

    // Enviar
    $mail->send();

    echo json_encode([
        "success" => true,
        "mensaje" => "Correo enviado correctamente"
    ]);

} catch (Exception $e) {

    error_log("Error PHPMailer: " . $mail->ErrorInfo);

    echo json_encode([
        "success" => false,
        "mensaje" => "No se pudo enviar el correo"
    ]);
}

?>
