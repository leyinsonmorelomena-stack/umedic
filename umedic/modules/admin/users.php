<?php
require_once __DIR__ . '/../../core/security.php';
require_once __DIR__ . '/../../includes/config_error_log.php';
require_once __DIR__ . '/../../core/conexion.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') { header('Location: login.php'); exit; }
// simple users CRUD
$DB = $conn;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'create') {
        $name = $_POST['name']; $email = $_POST['email']; $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $DB->prepare('INSERT INTO usuarios (nombre,email,password,rol) VALUES (?,?,?,?)'); $role='admin'; $stmt->bind_param('ssss',$name,$email,$pass,$role); $stmt->execute();
    } elseif ($_POST['action'] === 'delete') {
        $id = intval($_POST['id']); $stmt = $DB->prepare('DELETE FROM usuarios WHERE id=?'); $stmt->bind_param('i',$id); $stmt->execute();
    }
    header('Location: users.php'); exit;
}
$result = $DB->query('SELECT id,nombre,email,rol FROM usuarios ORDER BY id DESC');
?>
<?php include __DIR__ . '/../../templates/base.php'; ?>
<?php ob_start(); ?>
<h3>Usuarios</h3>
<form method="POST" class="mb-3">
<input type="hidden" name="action" value="create">
<div class="row g-2"><div class="col"><input name="name" placeholder="Nombre" required class="form-control"></div><div class="col"><input name="email" placeholder="Email" required class="form-control"></div><div class="col"><input name="password" placeholder="Contraseña" required class="form-control"></div><div class="col"><button class="btn btn-accent">Agregar</button></div></div>
</form>
<table class="table table-dark"><thead><tr><th>ID</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Acciones</th></tr></thead><tbody>
<?php while($row = $result->fetch_assoc()): ?>
<tr><td><?= $row['id'] ?></td><td><?= htmlspecialchars($row['nombre']) ?></td><td><?= htmlspecialchars($row['email']) ?></td><td><?= htmlspecialchars($row['rol']) ?></td>
<td><form method="POST" style="display:inline"><input type="hidden" name="id" value="<?= $row['id'] ?>"><input type="hidden" name="action" value="delete"><button class="btn btn-sm btn-danger">Eliminar</button></form></td></tr>
<?php endwhile; ?>
</tbody></table>
<?php $page_content = ob_get_clean(); $page_title='Usuarios'; include __DIR__ . '/../../templates/base.php'; ?>
