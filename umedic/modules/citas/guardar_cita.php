<?php
require_once __DIR__ . '/../../core/security.php';
verify_csrf();

require_once __DIR__ . '/../../core/security.php';

include_once __DIR__ . '/umedic/includes/config_error_log.php';
include_once __DIR__ . '/umedic/core/conexion.php';
include_once __DIR__ . '/umedic/core/logger.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $email = $conn->real_escape_string($_POST['email']);
    $fecha = $conn->real_escape_string($_POST['fecha']);
    $mensaje = $conn->real_escape_string($_POST['mensaje']);

    $sql = "INSERT INTO citas (nombre, email, fecha, mensaje) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssss', $nombre, $email, $fecha, $mensaje);

    if ($stmt->execute()) {
        registrar_log("Nueva cita: $nombre, $email, $fecha", "SUCCESS");
        echo "<script>alert('Cita registrada con éxito.'); window.location='/umedic/index.php';</script>";
    } else {
        registrar_log("Error registrar cita: " . $conn->error, "ERROR");
        echo "<script>alert('Error al registrar la cita.'); window.location.href='/umedic/modules/citas/agendar.php';</script>";
    }

    $stmt->close();
    $conn->close();
} else {
    header('Location: /umedic/modules/citas/agendar.php');
    exit;
}
