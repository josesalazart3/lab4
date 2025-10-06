<?php
// tools/db_check.php - verifica la conexión PDO usando las credenciales en .env

$dotenvPath = __DIR__ . '/../.env';
if (!file_exists($dotenvPath)) {
    echo "No .env file found\n";
    exit(1);
}

$env = file($dotenvPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$config = [];
foreach ($env as $line) {
    if (str_starts_with($line, '#')) continue;
    if (!str_contains($line, '=')) continue;
    [$k, $v] = explode('=', $line, 2);
    $v = trim($v, "\"'");
    $config[$k] = $v;
}

$driver = $config['DB_CONNECTION'] ?? 'mysql';
$host = $config['DB_HOST'] ?? '127.0.0.1';
$port = $config['DB_PORT'] ?? '3306';
$db   = $config['DB_DATABASE'] ?? '';
$user = $config['DB_USERNAME'] ?? '';
$pass = $config['DB_PASSWORD'] ?? '';

try {
    $dsn = "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 5,
    ]);
    $version = $pdo->getAttribute(PDO::ATTR_SERVER_VERSION);
    echo "OK: connected to MySQL server version {$version}\n";
    exit(0);
} catch (PDOException $e) {
    echo "ERROR: ", $e->getMessage(), "\n";
    exit(2);
}
