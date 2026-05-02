<?php

// Path to the front controller (this file)
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);

// Ensure the current directory is correct for CLI requests
chdir(FCPATH);

// Minimum PHP version check
$minPhpVersion = '8.1';
if (version_compare(PHP_VERSION, $minPhpVersion, '<')) {
    exit('Your PHP version must be ' . $minPhpVersion . ' or higher. Current: ' . PHP_VERSION);
}

// Load Paths config
require FCPATH . '../app/Config/Paths.php';
$paths = new Config\Paths();

// Define COMPOSER_PATH before Boot.php is loaded
define('COMPOSER_PATH', FCPATH . '../vendor/autoload.php');
require COMPOSER_PATH;

// Load and boot the framework
require $paths->systemDirectory . '/Boot.php';

exit(CodeIgniter\Boot::bootWeb($paths));
