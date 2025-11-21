<?php
$page_title = "Agendar Cita — UMEDIC SALUD IPS";
ob_start();
?>

<h1 class="title-fut mb-4">Agendar Cita</h1>
<p class="subtitle-fut mb-4">Diligencia el formulario para programar tu cita médica.</p>

<form action="guardar_cita.php" method="POST" class="card card-fut p-4">

    <div class="row g-3">

        <div class="col-md-6">
            <label class="form-label">Nombre completo</label>
            <input type="text" name="nombre" class="form-control input-fut" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Documento</label>
            <input type="text" name="documento" class="form-control input-fut" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Especialidad</label>
            <select name="especialidad" class="form-select input-fut" required>
                <option>Medicina General</option>
                <option>Pediatría</option>
                <option>Odontología</option>
                <option>Psicología</option>
                <option>Laboratorio Clínico</option>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Fecha</label>
            <input type="date" name="fecha" class="form-control input-fut" required>
        </div>

        <div class="col-md-12">
            <label class="form-label">Observaciones</label>
            <textarea name="observaciones" class="form-control input-fut" rows="3"></textarea>
        </div>

    </div>

    <button class="btn btn-primary mt-4 w-100">Enviar solicitud</button>

</form>

<?php
$page_content = ob_get_clean();
include __DIR__ . "/../../templates/base.php";
?>
