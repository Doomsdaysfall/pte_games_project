<?php

/* SPL (Standard PHP Library) Autoloading: This function will automatically load classes when they are needed,
   without the need for manual require_once statements. It converts the namespace and class name into a file path
   and includes the corresponding file if it exists.
   Not necessary to use: require_once 'controllers/HomeController.php'; or require_once 'controllers/UserController.php'; etc.
   The spl_autoload_register function handles the automatic loading of classes based on their namespace and class name. */
spl_autoload_register(function (string $class): void {
    // Base directory
    $baseDir = __DIR__ . DIRECTORY_SEPARATOR;
    // Convert namespace separators to directory separators
    $file = $baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $class) . '.php';

    // Load class if file exists
    if (is_file($file)) {
        require_once $file;
    }
});
