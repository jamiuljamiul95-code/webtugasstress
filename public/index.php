<?php
/**
 * JINSEI CLOTHING - Entry Point
 * Full Stack E-Commerce System
 */

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Define Root Path
define('ROOT_PATH', dirname(__DIR__));
define('PUBLIC_PATH', __DIR__);
define('VIEWS_PATH', ROOT_PATH . '/views');
define('UPLOADS_PATH', PUBLIC_PATH . '/uploads');

// Load Autoloader
require_once ROOT_PATH . '/core/Autoloader.php';

// Register Autoloader
spl_autoload_register(['Core\\Autoloader', 'autoload']);

// Load Helpers
require_once ROOT_PATH . '/helpers/functions.php';
require_once ROOT_PATH . '/helpers/helpers.php';

// Load Config
require_once ROOT_PATH . '/config/config.php';
require_once ROOT_PATH . '/config/constants.php';

// Database Connection
$database = Core\Database::getInstance();
$db = $database->getConnection();

// Initialize Application
$app = new Core\App();

// Run Application
$app->run();