<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
include_once __DIR__ . '/umedic/includes/config_error_log.php';
include_once __DIR__ . '/umedic/includes/header.php';
?>
<div class="container my-5">
  <h2 class="text-center text-primary">Panel de Administración</h2>
  <p class="text-center">Bienvenido, <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong></p>
  <div class="d-flex justify-content-center gap-3 mt-4">
    <a href="ver_citas.php" class="btn btn-outline-primary">Ver Citas</a>
    <a href="ver_errores.php" class="btn btn-outline-secondary">Ver Errores</a>
    <a href="umedic/modules/medicamentos/reclamar_medicamento.php" class="btn btn-outline-success">Ir a Reclamos</a>
    <a href="logout.php" class="btn btn-danger">Cerrar Sesión</a>
  </div>
</div>
<?php include_once __DIR__ . '/umedic/includes/footer.php'; ?>
