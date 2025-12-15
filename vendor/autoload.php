<?php
spl_autoload_register(function ($class) {

    $prefix = 'App\\';

    $baseDir = __DIR__ . '/../src/';

    if (strpos($class, $prefix) !== 0) {
        return; 
    }

    $className = str_replace($prefix, '', $class);

    $file = $baseDir . str_replace('\\', '/', $className) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});
