<?php

/**
 * JongoHub – vendor/autoload.php
 *
 * Replaces Composer's generated autoloader for manual CI4 installation.
 * - COMPOSER_PATH is defined in spark / public/index.php before this file is included
 * - Defines VENDORPATH
 * - Registers PSR-4 autoloading for App\, Config\, CodeIgniter\
 * - Returns a ClassLoader stub so CI4's loadComposerAutoloader() works
 */

require_once __DIR__ . '/composer/ClassLoader.php';
require_once __DIR__ . '/composer/InstalledVersions.php';

$systemPath = __DIR__ . '/codeigniter4/framework/system';

spl_autoload_register(function (string $class) use ($systemPath): void {
    // CodeIgniter\ → vendor/codeigniter4/framework/system/
    if (str_starts_with($class, 'CodeIgniter\\')) {
        $rel  = str_replace('\\', DIRECTORY_SEPARATOR, substr($class, 12));
        $file = $systemPath . DIRECTORY_SEPARATOR . $rel . '.php';
        if (is_file($file)) { require_once $file; return; }
    }

    // Composer\ → vendor/composer/
    if (str_starts_with($class, 'Composer\\')) {
        $rel  = str_replace('\\', DIRECTORY_SEPARATOR, substr($class, 8));
        $file = __DIR__ . '/composer/' . $rel . '.php';
        if (is_file($file)) { require_once $file; return; }
    }

    // App\ → app/  (APPPATH defined after Boot::definePathConstants)
    if (str_starts_with($class, 'App\\') && defined('APPPATH')) {
        $rel  = str_replace('\\', DIRECTORY_SEPARATOR, substr($class, 4));
        $file = APPPATH . $rel . '.php';
        if (is_file($file)) { require_once $file; return; }
    }

    // Config\ → app/Config/
    if (str_starts_with($class, 'Config\\') && defined('APPPATH')) {
        $rel  = str_replace('\\', DIRECTORY_SEPARATOR, substr($class, 7));
        $file = APPPATH . 'Config' . DIRECTORY_SEPARATOR . $rel . '.php';
        if (is_file($file)) { require_once $file; return; }
    }
}, true, true); // prepend = true so it runs before any other autoloader

// Return a ClassLoader instance — CI4's loadComposerAutoloader() does:
//   $composer = include COMPOSER_PATH;
// and then calls methods on it.
return new \Composer\Autoload\ClassLoader();
