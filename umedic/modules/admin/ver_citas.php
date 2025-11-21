<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
include_once __DIR__ . '/umedic/includes/config_error_log.php';
include_once __DIR__ . '/umedic/core/conexion.php';
include_once __DIR__ . '/umedic/includes/header.php';

$result = $conn->query("SELECT * FROM citas ORDER BY fecha_registro DESC");
?>
<div class="container my-5">
  <h3 class="text-center mb-4">Citas registradas</h3>
  <div class="table-responsive">
    <table class="table table-striped">
      <thead>
        <tr><th>ID</th><th>Nombre</th><th>Email</th><th>Fecha</th><th>Mensaje</th><th>Estado</th></tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?php echo htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8'); ?></td>
          <td><?php echo htmlspecialchars($row['nombre']); ?></td>
          <td><?php echo htmlspecialchars($row['email']); ?></td>
          <td><?php echo htmlspecialchars($row['fecha'], ENT_QUOTES, 'UTF-8'); ?></td>
          <td><?php echo htmlspecialchars($row['mensaje']); ?></td>
          <td><?php echo htmlspecialchars($row['estado'], ENT_QUOTES, 'UTF-8'); ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include_once __DIR__ . '/umedic/includes/footer.php'; ?>
