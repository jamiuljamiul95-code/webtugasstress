<?php
// Load .env
if (file_exists(dirname(__DIR__) . '/.env')) {
    $lines = file(dirname(__DIR__) . '/.env');
    foreach ($lines as $line) {
        $line = trim($line);
        if (empty($line) || strpos($line, '#') === 0)
            continue;
        list($key, $value) = explode('=', $line, 2);
        putenv(trim($key) . '=' . trim($value));
    }
}

return [
    'app_name' => getenv('APP_NAME') ?: 'Jinsei Clothing',
    'app_env' => getenv('APP_ENV') ?: 'development',
    'app_url' => getenv('APP_URL') ?: 'http://localhost/jinsei-clothing',
    'app_debug' => getenv('APP_DEBUG') === 'true',
    'timezone' => getenv('TIMEZONE') ?: 'Asia/Jakarta',
    'jwt_secret' => getenv('JWT_SECRET') ?: 'your-jwt-secret-key',
    'encryption_key' => getenv('ENCRYPTION_KEY') ?: 'your-encryption-key'
];