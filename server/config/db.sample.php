<?php
$env = static function (string $key, string $default): string {
    $value = getenv($key);
    return $value === false ? $default : $value;
};

return [
    'host' => $env('DB_HOST', 'localhost'),
    'name' => $env('DB_NAME', 'group3_clinic'),
    'user' => $env('DB_USER', 'root'),
    'pass' => $env('DB_PASS', ''),
];
