<?php

/**
 * CodeIgniter 4 - Bilingual Website
 * Front Controller
 */

// Valid PHP Version?
$minPhpVersion = '8.1';
if (version_compare(PHP_VERSION, $minPhpVersion, '<')) {
    $message = sprintf(
        'Your PHP version must be %s or higher to run CodeIgniter. Current version: %s',
        $minPhpVersion,
        PHP_VERSION
    );
    exit($message);
}

// Path to the front controller (this file)
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);

// Ensure the current directory is pointing to the front controller's directory
if (getcwd() . DIRECTORY_SEPARATOR !== FCPATH) {
    chdir(FCPATH);
}

// Load our paths config file
require FCPATH . '../app/Config/Paths.php';
$paths = new Config\Paths();

// Location of the framework bootstrap file
$bootstrap = rtrim($paths->systemDirectory, '\\/ ') . DIRECTORY_SEPARATOR . 'bootstrap.php';

// Load the framework bootstrap file
if (is_file($bootstrap)) {
    require $bootstrap;
} else {
    // Fall back to manual bootstrap if vendor not installed
    header('HTTP/1.1 503 Service Unavailable', true, 503);
    echo 'Please run "composer install" to install dependencies.';
    exit(1);
}

// Load environment settings from .env files
require_once SYSTEMPATH . 'Config/DotEnv.php';
(new CodeIgniter\Config\DotEnv(ROOTPATH))->load();

// Grab our CodeIgniter instance
$app = Config\Services::codeigniter();
$app->initialize();
$app->setContext('web');

// Launch the application
$app->run();
