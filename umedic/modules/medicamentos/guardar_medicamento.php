<?php
// DB connection normalization inserted automatically
if (!isset($conn) && isset($conn)) $conn = $conn;
if (!isset($conn) && isset($conexion)) $conn = $conexion;
// use $conn as DB connection object
?>
<?php
// Normalized DB var to $conn

// Simple mysqli-compatible guardar_medicamento (placeholder: adapt to your conexion.php var)
require_once __DIR__ . '/../../includes/config_error_log.php';
require_once __DIR__ . '/../../core/conexion.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: reclamar_medicamento.php'); exit; }
if (function_exists('verify_csrf')) verify_csrf();
$nombre = trim($_POST['nombre_paciente'] ?? '');
$doc = trim($_POST['documento'] ?? '');
$med = trim($_POST['medicamento'] ?? '');
$cant = intval($_POST['cantidad'] ?? 0);
if (!$nombre || !$doc || !$med || $cant<=0){ die('Datos inválidos'); }
$mysqli = null;
if (isset($conn) && ($conn instanceof mysqli)) $mysqli = $conn;
elif (isset($conn) && ($conexion instanceof mysqli)) $mysqli = $conexion;
if (!$mysqli) { error_log('DB connection not found'); die('DB error'); }
$conn->begin_transaction();
try {
  $stmt = $conn->prepare('SELECT id,cantidad FROM inventario WHERE nombre = ? FOR UPDATE');
  $stmt->bind_param('s',$med); $stmt->execute();
  $res=$stmt->get_result();
  if ($res->num_rows===0) { throw new Exception('No existe'); }
  $row=$res->fetch_assoc();
  if ($row['cantidad'] < $cant) { throw new Exception('Stock insuficiente'); }
  $id=$row['id'];
  $stmt2 = $conn->prepare('UPDATE inventario SET cantidad = cantidad - ? WHERE id = ?'); $stmt2->bind_param('ii',$cant,$id); $stmt2->execute();
  $stmt3 = $conn->prepare('INSERT INTO medicamentos (paciente,documento,medicamento,cantidad) VALUES (?,?,?,?)'); $stmt3->bind_param('sssi',$nombre,$doc,$med,$cant); $stmt3->execute();
  $conn->commit();
  header('Location: exito.php'); exit;
} catch(Exception $e){
  if ($mysqli && $conn->in_transaction) $conn->rollback();
  error_log('guardar_medicamento error: '.$e->getMessage());
  die('Error: '.$e->getMessage());
}
?>