<?php
/**
 * Autoloader manuel — mappe les namespaces aux chemins fichiers.
 * PSR-4 simplifié pour le projet Doukkane.
 */

spl_autoload_register(function (string $class): void {
    $prefixes = [
        'Doukkane\\Core\\'       => __DIR__ . '/../src/Core/',
        'Doukkane\\Middleware\\'  => __DIR__ . '/../src/Middleware/',
        'Doukkane\\Controllers\\' => __DIR__ . '/../src/Controllers/',
        'Doukkane\\Helpers\\'    => __DIR__ . '/../src/Helpers/',
    ];

    foreach ($prefixes as $prefix => $baseDir) {
        if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
            continue;
        }

        $relativeClass = substr($class, strlen($prefix));
        $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

        if (file_exists($file)) {
            require $file;
            return;
        }
    }
});
