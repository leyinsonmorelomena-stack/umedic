<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
include_once __DIR__ . '/umedic/includes/config_error_log.php';
include_once __DIR__ . '/umedic/includes/header.php';

$archivo = __DIR__ . 'Logs/errores.log';
$contenido = file_exists($archivo) ? file_get_contents($archivo) : 'No hay registro de errores.';
?>
<div class="container my-5">
  <h3 class="text-center mb-4">Registro de Errores</h3>
  <pre style="background:#f8f9fa;padding:15px;border-radius:5px;max-height:500px;overflow:auto;"><?php echo htmlspecialchars($contenido); ?></pre>
  <form method="POST" onsubmit="return confirm('¿Limpiar registro de errores?');">
    <button type="submit" name="limpiar" class="btn btn-danger">Limpiar registro</button>
  </form>
</div>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['limpiar'])) {
    file_put_contents($archivo, '');
    include_once __DIR__ . '/umedic/core/logger.php';
    registrar_log('Registro de errores limpiado por ' . $_SESSION['usuario'], 'INFO');
    header('Location: ver_errores.php');
    exit;
}
?>

<?php include_once __DIR__ . '/umedic/includes/footer.php'; ?>
