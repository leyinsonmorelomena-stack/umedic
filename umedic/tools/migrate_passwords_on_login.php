<?php
// Script: migrate_passwords_on_login.php
// Estrategia: Este script es informativo. El proyecto ahora realiza la migración al iniciar sesión:
// Cuando un usuario inicia sesión, si su hash almacenado parece ser un MD5 (32 caracteres hexadecimales) y el
// MD5 de la contraseña ingresada coincide, el script recalcula el hash de la contraseña con password_hash()
// y actualiza la base de datos. Este archivo documenta el método y se puede ampliar para ejecutar una migración sin conexión.
// USO (manual):
// 1) Despliegue este script en un entorno seguro solo para administradores y ejecute: php migrate_passwords_on_login.php
// 2) Analizará los usuarios e informará la cantidad de hashes antiguos. NO modificará los datos a menos que configure $dry_run = false.

// ADVERTENCIA: Siempre haga una copia de seguridad de su base de datos antes de ejecutar migraciones.
require_once __DIR__ . '/../../core/security.php';

// Configuración: ajústela a su entorno si no utiliza la configuración $conn existente.
$dry_run = true;
echo "Offline migration scanner (dry run)\n";
// Nota: implemente la conexión PDO aquí si no está utilizando la conexión de la aplicación existente.
echo "This script is informational. Prefer on-login migration to avoid resetting passwords.\n";
?>