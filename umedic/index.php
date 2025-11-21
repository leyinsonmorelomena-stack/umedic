<?php
$page_title = "Inicio — UMEDIC SALUD IPS";
ob_start();
?>

<div class="text-center mb-5">
    <h1 class="title-fut">Bienvenido a UMEDIC SALUD IPS</h1>
    <p class="subtitle-fut">Cuidamos tu salud con calidad, tecnología y confianza.</p>
</div>

<div class="row g-4 text-center">

    <div class="col-md-4">
        <div class="card card-fut p-4">
            <h3 class="text-accent">Agendar Cita</h3>
            <p>Solicita tu cita con nuestros especialistas.</p>
            <a href="/umedic/modules/citas/agendar.php" class="btn btn-primary w-100">Ir a Citas</a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-fut p-4">
            <h3 class="text-accent">Nuestros Servicios</h3>
            <p>Consulta todos los servicios disponibles en nuestra IPS.</p>
            <a href="/umedic/modules/servicios/index.php" class="btn btn-accent w-100">Ver Servicios</a>
        </div>
    </div>


</div>

<?php
$page_content = ob_get_clean();
include __DIR__ . "/templates/base.php";
?>
