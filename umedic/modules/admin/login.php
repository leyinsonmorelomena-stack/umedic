<?php
$page_title = 'Login Admin - UMEDIC';
require_once __DIR__ . '/../../templates/hero.php';
ob_start();
echo render_hero('Acceso Administrador','Área segura para el personal');
?>
<div class="container my-4" style="max-width:480px">
  <div class="card-fut p-4 mx-auto">
    <form action="validar_login.php" method="POST">
      <?php if(function_exists('csrf_input')) echo csrf_input(); ?>
      <div class="mb-3"><label>Email</label><input class="input-fut form-control" type="email" name="email" required></div>
      <div class="mb-3"><label>Contraseña</label><input class="input-fut form-control" type="password" name="password" required></div>
      <button class="btn btn-primary w-100">Iniciar Sesión</button>
    </form>
  </div>
</div>
<?php
$page_content = ob_get_clean();
include __DIR__ . '/../../templates/base.php';
?>