<?php
// intenta desactivar la variable global read_only en MySQL usando las credenciales de .env (requiere privilegios)
$dotenvPath = __DIR__ . '/../.env';
if (!file_exists($dotenvPath)) { echo ".env not found\n"; exit(1); }
$env = file($dotenvPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$config = [];
foreach ($env as $line) {
    if (str_starts_with(trim($line), '#')) continue;
    if (!str_contains($line, '=')) continue;
    [$k,$v] = explode('=', $line, 2);
    $v = trim($v, "\"'");
    $config[$k] = $v;
}
$host = $config['DB_HOST'] ?? '127.0.0.1';
$port = $config['DB_PORT'] ?? '3306';
$db = $config['DB_DATABASE'] ?? null;
$user = $config['DB_USERNAME'] ?? null;
$pass = $config['DB_PASSWORD'] ?? null;
$dsn = "mysql:host={$host};port={$port};charset=utf8mb4" . ($db ? ";dbname={$db}" : "");
try {
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    echo "Connected, attempting to SET GLOBAL read_only = OFF...\n";
    try {
        $pdo->exec('SET GLOBAL read_only = OFF');
        echo "SET GLOBAL executed.\n";
    } catch (PDOException $e) {
        echo "Failed to SET GLOBAL: " . $e->getMessage() . "\n";
    }
    $stmt = $pdo->query("SHOW VARIABLES LIKE 'read_only'");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "read_only => " . ($row['Value'] ?? 'unknown') . "\n";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage() . "\n";
}
