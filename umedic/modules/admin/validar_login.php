<?php
// DB connection normalization inserted automatically
if (!isset($conn) && isset($conn)) $conn = $conn;
if (!isset($conn) && isset($conexion)) $conn = $conexion;
// use $conn as DB connection object
?>
<?php
// Normalized DB var to $conn

require_once __DIR__ . '/../../includes/config_error_log.php';
require_once __DIR__ . '/../../core/conexion.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: login.php'); exit; }
if (function_exists('verify_csrf')) verify_csrf();
$email = trim($_POST['email'] ?? '');
$pass = $_POST['password'] ?? '';
if (!$email || !$pass) { die('Datos invalidos'); }
$mysqli = null;
if (isset($conn) && ($conn instanceof mysqli)) $mysqli = $conn;
elif (isset($conn) && ($conexion instanceof mysqli)) $mysqli = $conexion;
if (!$mysqli) { error_log('DB connection not found'); die('DB error'); }
$stmt = $conn->prepare('SELECT id,nombre,password,rol,email FROM usuarios WHERE email = ?'); $stmt->bind_param('s',$email); $stmt->execute();
$res=$stmt->get_result();
if ($res->num_rows!==1){ header('Location: login.php'); exit; }
$user=$res->fetch_assoc();
$ok=false;
if (function_exists('password_verify') && password_verify($pass,$user['password'])) $ok=true;
elseif ($pass === $user['password']) $ok=true;
if ($ok){
  session_start(); $_SESSION['usuario']=$user['nombre']; $_SESSION['rol']=$user['rol']; session_regenerate_id(true);
  header('Location: panel_admin.php'); exit;
} else { header('Location: login.php'); exit; }
?>