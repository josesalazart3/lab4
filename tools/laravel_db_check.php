<?php
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

// Intenta obtener PDO a través del facade DB para reproducir cómo Laravel conecta
try {
    $pdo = DB::connection()->getPdo();
    echo "Laravel DB OK: " . $pdo->getAttribute(PDO::ATTR_SERVER_VERSION) . "\n";
} catch (Exception $e) {
    echo "Laravel DB ERROR: " . $e->getMessage() . "\n";
}
