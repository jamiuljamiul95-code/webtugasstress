<?php
namespace Core;

class Autoloader
{
    public static function autoload($className)
    {
        $prefix = 'Core\\';
        $baseDir = __DIR__ . '/';

        if (strpos($className, $prefix) === 0) {
            $class = substr($className, strlen($prefix));
            $file = $baseDir . str_replace('\\', '/', $class) . '.php';
            if (file_exists($file)) {
                require_once $file;
                return true;
            }
        }

        // Load controllers
        $prefix = 'Controllers\\';
        $baseDir = dirname(__DIR__) . '/controllers/';
        if (strpos($className, $prefix) === 0) {
            $class = substr($className, strlen($prefix));
            $file = $baseDir . str_replace('\\', '/', $class) . '.php';
            if (file_exists($file)) {
                require_once $file;
                return true;
            }
        }

        // Load models
        $prefix = 'Models\\';
        $baseDir = dirname(__DIR__) . '/models/';
        if (strpos($className, $prefix) === 0) {
            $class = substr($className, strlen($prefix));
            $file = $baseDir . str_replace('\\', '/', $class) . '.php';
            if (file_exists($file)) {
                require_once $file;
                return true;
            }
        }

        // Load middlewares
        $prefix = 'Middlewares\\';
        $baseDir = dirname(__DIR__) . '/middlewares/';
        if (strpos($className, $prefix) === 0) {
            $class = substr($className, strlen($prefix));
            $file = $baseDir . str_replace('\\', '/', $class) . '.php';
            if (file_exists($file)) {
                require_once $file;
                return true;
            }
        }

        return false;
    }
}