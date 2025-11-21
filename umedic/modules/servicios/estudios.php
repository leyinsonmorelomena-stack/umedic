<?php
$page_title = 'Estudios - UMEDIC';
require_once __DIR__ . '/../../templates/hero.php';
ob_start();
echo render_hero('Estudios Diagnósticos','Tecnología y precisión para su salud');
?>
<div class="container my-4">
  <div class="grid-3">
    <div class="card-fut"><img src="/umedic/assets/img/placeholders/study1.jpg" alt=""><h5>Ecografía General</h5><p class="small-muted">Evaluación de órganos internos mediante imágenes de alta resolución.</p></div>
    <div class="card-fut"><img src="/umedic/assets/img/placeholders/study2.jpg" alt=""><h5>Eco Doppler</h5><p class="small-muted">Evaluación de flujo sanguíneo y circulación.</p></div>
    <div class="card-fut"><img src="/umedic/assets/img/placeholders/study3.jpg" alt=""><h5>Laboratorio</h5><p class="small-muted">Exámenes clínicos con resultados oportunos.</p></div>
  </div>
</div>
<?php
$page_content = ob_get_clean();
include __DIR__ . '/../../templates/base.php';
?>