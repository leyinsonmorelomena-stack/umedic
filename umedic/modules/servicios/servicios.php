<?php
$page_title = 'Servicios - UMEDIC';
require_once __DIR__ . '/../../templates/hero.php';
ob_start();
echo render_hero('Servicios Médicos','Atención integral y especializada');
?>
<div class="container my-4">
  <div class="grid-3">
    <div class="card-fut"><img src="/umedic/assets/img/placeholders/service1.jpg" alt=""><h5>Medicina General</h5><p class="small-muted">Atención integral para todas las edades, prevención y tratamiento.</p></div>
    <div class="card-fut"><img src="/umedic/assets/img/placeholders/service2.jpg" alt=""><h5>Cardiología</h5><p class="small-muted">Especialistas en diagnóstico y seguimiento cardiovascular.</p></div>
    <div class="card-fut"><img src="/umedic/assets/img/placeholders/service3.jpg" alt=""><h5>Pediatría</h5><p class="small-muted">Cuidado y seguimiento infantil.</p></div>
  </div>
</div>
<?php
$page_content = ob_get_clean();
include __DIR__ . '/../../templates/base.php';
?>