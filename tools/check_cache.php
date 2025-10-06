<?php
$dir = __DIR__ . '/../bootstrap/cache';
echo "dir: $dir\n";
echo 'is_dir: ' . (is_dir($dir) ? 'true' : 'false') . "\n";
echo 'is_writable: ' . (is_writable($dir) ? 'true' : 'false') . "\n";
$real = realpath($dir);
echo 'realpath: ' . ($real ?: 'null') . "\n";
$stat = @stat($dir);
if ($stat === false) {
    echo "stat failed\n";
} else {
    echo 'size: ' . $stat['size'] . "\n";
}
