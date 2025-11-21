<?php
$page_title = 'Reclamar Medicamento - UMEDIC';
require_once __DIR__ . '/../../templates/hero.php';
ob_start();
echo render_hero('Reclamar Medicamento','Procese sus medicamentos de forma segura');
?>
<div class="container my-4">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card-fut p-4">
        <form action="guardar_medicamento.php" method="POST" enctype="application/x-www-form-urlencoded">
          <?php if(function_exists('csrf_input')) echo csrf_input(); ?>
          <div class="mb-3"><label class="form-label">Nombre del paciente</label><input class="input-fut form-control" name="nombre_paciente" required></div>
          <div class="mb-3"><label class="form-label">Documento</label><input class="input-fut form-control" name="documento" required></div>
          <div class="mb-3"><label class="form-label">Medicamento</label><input class="input-fut form-control" name="medicamento" required></div>
          <div class="mb-3"><label class="form-label">Cantidad</label><input type="number" class="input-fut form-control" name="cantidad" min="1" value="1" required></div>
          <button class="btn btn-primary w-100" type="submit">Reclamar</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php
$page_content = ob_get_clean();
include __DIR__ . '/../../templates/base.php';
?>