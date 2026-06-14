<?php

declare(strict_types=1);

$host = getenv('DB_HOST') ?: 'localhost';
$usuarioDb = getenv('DB_USER') ?: 'root';
$passwordDb = getenv('DB_PASSWORD') ?: '';
$baseDatos = getenv('DB_NAME') ?: 'sistema_login';
$puerto = (int) (getenv('DB_PORT') ?: 3306);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $usuarioDb, $passwordDb, $baseDatos, $puerto);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit('No fue posible conectar con la base de datos. Revise la configuración.');
}
