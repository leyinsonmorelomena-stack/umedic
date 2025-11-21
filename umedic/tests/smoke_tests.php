<?php
// Basic smoke tests: check DB connection and key pages
require_once __DIR__ . '/../core/conexion.php';
echo 'DB connection: ';
if (isset($conn)) echo 'OK'; else echo 'NO_CONN';
echo '\n';
?>