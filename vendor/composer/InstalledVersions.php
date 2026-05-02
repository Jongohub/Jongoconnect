<?php

namespace Composer;

/**
 * Minimal InstalledVersions stub for manual CI4 installation.
 * Satisfies CI4's Autoloader::loadComposerNamespaces() check.
 */
class InstalledVersions
{
    public static function getAllRawData(): array
    {
        return [
            [
                'versions' => [],
            ],
        ];
    }

    public static function isInstalled(string $packageName, bool $includeDevRequirements = true): bool
    {
        return false;
    }

    public static function getVersion(string $packageName): ?string
    {
        return null;
    }

    public static function getRootPackage(): array
    {
        return [
            'name'    => 'jongohub/jongohub',
            'version' => '1.0.0',
        ];
    }
}
