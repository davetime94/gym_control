<?php


// Cargar variables locales desde .env sin versionar credenciales
if (is_readable($env = dirname(__DIR__, 2) . '/.env')) {
    foreach (file($env) as $line) {
        $line = trim($line);
        [$k, $v] = array_map('trim', explode('=', $line, 2));
        $v = trim($v, "\"'");
        if (getenv($k) === false) { putenv("$k=$v"); $_ENV[$k] = $v; }
    }
}
// =========================================================================
// 1. CONFIGURACIÓN DE BASE DE DATOS
// =========================================================================
define('DB_HOST', getenv('DB_HOST') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: '');
define('DB_USER', getenv('DB_USER') ?: '');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');

// =========================================================================
// 2. CONFIGURACIÓN SMTP (PHPMailer)
// =========================================================================
define('SMTP_HOST', getenv('SMTP_HOST') );
define('SMTP_USER', getenv('SMTP_USER') );
define('SMTP_PASS', getenv('SMTP_PASS') );
define('SMTP_PORT', (int) (getenv('SMTP_PORT')));
define('SMTP_FROM_EMAIL', getenv('SMTP_FROM_EMAIL') );
define('SMTP_FROM_NAME', getenv('SMTP_FROM_NAME') );



?>
