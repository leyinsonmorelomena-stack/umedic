<?php
// Comprobaciones básicas de los endpoints - ejecutar desde la CLI: php basic_endpoint_checks.php
$base = __DIR__ . '/../modules/admin';
$login = file_get_contents($base . '/login.php');
if (strpos($login, '_csrf_token') !== false) {
    echo "PASS: CSRF token present in login form\n";
} else {
    echo "FAIL: CSRF token missing in login form\n";
}
?>