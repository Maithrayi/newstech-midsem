<?php
declare(strict_types=1);

$envFile = dirname(__DIR__) . '/.env';
$env = is_file($envFile) ? parse_ini_file($envFile, false, INI_SCANNER_RAW) : [];

return [
    'db_host' => $env['DB_HOST'] ?? '127.0.0.1',
    'db_port' => $env['DB_PORT'] ?? '3306',
    'db_name' => $env['DB_NAME'] ?? 'newstech_midsem',
    'db_user' => $env['DB_USER'] ?? 'root',
    'db_password' => $env['DB_PASSWORD'] ?? '',
    'app_url' => rtrim($env['APP_URL'] ?? '', '/'),
    'upload_max_bytes' => (int) ($env['UPLOAD_MAX_BYTES'] ?? 5242880),
];
