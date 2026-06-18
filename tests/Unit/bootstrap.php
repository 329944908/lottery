<?php
/**
 * Bootstrap file for unit tests.
 * Sets up minimal constants without loading the project's vendor autoloader
 * to avoid conflicts with the global PHPUnit installation.
 */

// Define constants expected by ThinkPHP application code
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__, 2) . DIRECTORY_SEPARATOR);
}
if (!defined('DS')) {
    define('DS', DIRECTORY_SEPARATOR);
}
if (!defined('APP_PATH')) {
    define('APP_PATH', ROOT_PATH . 'application' . DS);
}
