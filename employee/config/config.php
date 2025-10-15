<?php
// Minimal config stub (adjust DB credentials if needed)
if (!defined('BASE_URL')) {
    // If shared/init already defined it, keep; otherwise fallback
    $base = '/HRIS/employee/';
    define('BASE_URL', $base);
}

define('APP_NAME', 'HRIS Employee Portal');
define('APP_ENV', 'development');

// Simple autoload for vendor-style classes if needed (optional)
spl_autoload_register(function($class) {
    $paths = [
        __DIR__ . '/../includes/' . $class . '.php',
        __DIR__ . '/../models/' . $class . '.php',
    ];
    foreach ($paths as $p) {
        if (file_exists($p)) {
            include_once $p;
            return;
        }
    }
});
?>
