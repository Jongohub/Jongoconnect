<?php

namespace Composer\Autoload;

/**
 * Minimal ClassLoader stub so CI4's Boot.php and Autoloader.php
 * are satisfied when Composer is not installed.
 */
class ClassLoader
{
    private array $prefixesPsr4 = [];
    private array $classMap     = [];

    public function getPrefixesPsr4(): array  { return $this->prefixesPsr4; }
    public function getClassMap(): array       { return $this->classMap; }
    public function addPsr4(string $prefix, $paths, bool $prepend = false): void {}
    public function register(bool $prepend = false): void {}
    public function unregister(): void {}
    public function loadClass(string $class): ?bool { return null; }
}
