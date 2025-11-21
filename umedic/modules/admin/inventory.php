<?php
require_once __DIR__ . '/../../core/security.php';
require_once __DIR__ . '/../../includes/config_error_log.php';
require_once __DIR__ . '/../../core/conexion.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') { header('Location: login.php'); exit; }
// simple inventory CRUD
$DB = $conn;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'create') {
        $name = $_POST['name']; $cat = $_POST['category']; $qty = intval($_POST['quantity']);
        $stmt = $DB->prepare('INSERT INTO inventario (nombre,categoria,cantidad) VALUES (?,?,?)'); $stmt->bind_param('ssi',$name,$cat,$qty); $stmt->execute();
    } elseif ($_POST['action'] === 'delete') {
        $id = intval($_POST['id']); $stmt = $DB->prepare('DELETE FROM inventario WHERE id=?'); $stmt->bind_param('i',$id); $stmt->execute();
    } elseif ($_POST['action'] === 'update') {
        $id = intval($_POST['id']); $name = $_POST['name']; $cat = $_POST['category']; $qty = intval($_POST['quantity']);
        $stmt = $DB->prepare('UPDATE inventario SET nombre=?,categoria=?,cantidad=? WHERE id=?'); $stmt->bind_param('ssii',$name,$cat,$qty,$id); $stmt->execute();
    }
    header('Location: inventory.php'); exit;
}
$result = $DB->query('SELECT * FROM inventario ORDER BY id DESC');
?>
<?php include __DIR__ . '/../../templates/base.php'; ?>
<?php ob_start(); ?>
<h3>Inventario</h3>
<form method="POST" class="mb-3">
<input type="hidden" name="action" value="create">
<div class="row g-2"><div class="col"><input name="name" placeholder="Nombre" required class="form-control"></div><div class="col"><input name="category" placeholder="Categoría" class="form-control"></div><div class="col"><input name="quantity" type="number" min="0" value="0" name="quantity" class="form-control"></div><div class="col"><button class="btn btn-accent">Agregar</button></div></div>
</form>
<table class="table table-dark"><thead><tr><th>ID</th><th>Nombre</th><th>Categoria</th><th>Cantidad</th><th>Acciones</th></tr></thead><tbody>
<?php while($row = $result->fetch_assoc()): ?>
<tr><td><?= $row['id'] ?></td><td><?= htmlspecialchars($row['nombre']) ?></td><td><?= htmlspecialchars($row['categoria']) ?></td><td><?= $row['cantidad'] ?></td>
<td>
<form method="POST" style="display:inline"><input type="hidden" name="id" value="<?= $row['id'] ?>"><input type="hidden" name="action" value="delete"><button class="btn btn-sm btn-danger">Eliminar</button></form>
<button class="btn btn-sm btn-secondary" onclick="document.getElementById('edit-<?= $row['id'] ?>').style.display='block'">Editar</button>
<div id="edit-<?= $row['id'] ?>" style="display:none" class="mt-2"><form method="POST"><input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?= $row['id'] ?>"><input name="name" value="<?= htmlspecialchars($row['nombre']) ?>" class="form-control mb-1"><input name="category" value="<?= htmlspecialchars($row['categoria']) ?>" class="form-control mb-1"><input name="quantity" type="number" value="<?= $row['cantidad'] ?>" class="form-control mb-1"><button class="btn btn-sm btn-primary">Guardar</button></form></div>
</td></tr>
<?php endwhile; ?>
</tbody></table>
<?php $page_content = ob_get_clean(); $page_title='Inventario'; include __DIR__ . '/../../templates/base.php'; ?>
