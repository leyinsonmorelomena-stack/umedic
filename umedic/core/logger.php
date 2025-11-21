<?php
// Logger seguro: evita escribir contraseñas y usa bloqueo de archivo.
function logger($message, $archivo = null) {
    $archivo = $archivo ?: __DIR__ . '/../../Logs/app.log';
    // Si $message es array, conviértelo a JSON seguro
    if (is_array($message) || is_object($message)) {
        // remover campos sensibles comunes
        $m = (array)$message;
        foreach(['password','pwd','pass','contrasena','contraseña','token'] as $s) {
            if (array_key_exists($s, $m)) $m[$s] = '***';
        }
        $message = json_encode($m, JSON_UNESCAPED_UNICODE);
    }
    $line = '['.date('Y-m-d H:i:s').'] '.print_r($message, true)."\n";
    // Asegurar que el directorio exista
    $dir = dirname($archivo);
    if (!is_dir($dir)) mkdir($dir, 0750, true);
    // Escribir con bloqueo exclusivo
    $fp = fopen($archivo, 'a');
    if ($fp) {
        if (flock($fp, LOCK_EX)) {
            fwrite($fp, $line);
            fflush($fp);
            flock($fp, LOCK_UN);
        }
        fclose($fp);
    }
}
?>