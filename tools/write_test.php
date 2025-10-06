<?php
$path = __DIR__ . '/../bootstrap/cache/test_write.txt';
try {
    $ok = @file_put_contents($path, 'ok');
    echo 'file_put_contents returned: ' . var_export($ok, true) . "\n";
    echo 'is_writable: ' . (is_writable(dirname($path)) ? 'true' : 'false') . "\n";
    echo 'exists: ' . (file_exists($path) ? 'true' : 'false') . "\n";
    if (file_exists($path)) echo 'content: ' . file_get_contents($path) . "\n";
} catch (Throwable $e) {
    echo 'ERROR: ' . $e->getMessage() . "\n";
}
