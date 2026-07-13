<?php

$namespaceRoots = [
    'App\\Site\\' => __DIR__ . '/../site/app/',
    'App\\Rest\\' => __DIR__ . '/../services/rest/',
    'App\\Soap\\' => __DIR__ . '/../services/soap/',
    'App\\' => __DIR__ . '/',
];

spl_autoload_register(function (string $class) use ($namespaceRoots) {
    foreach ($namespaceRoots as $prefix => $baseDir) {
        if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
            continue;
        }

        $relative = substr($class, strlen($prefix));
        $path = $baseDir . str_replace('\\', '/', $relative) . '.php';

        if (is_file($path)) {
            require $path;
            return;
        }
    }
});
