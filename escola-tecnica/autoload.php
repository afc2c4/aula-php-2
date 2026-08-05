<?php
declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    $prefix = 'Escola\\';
    $baseDir = __DIR__ . '/src/';

    $len = strlen($prefix);
    if (substr($class, 0, $len) !== $prefix) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (is_file($file)) {
        require $file;
    }
});