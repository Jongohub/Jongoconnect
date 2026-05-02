<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Filters extends BaseConfig
{
    // Built-in CI4 filter aliases
    public array $aliases = [
        'csrf'        => \CodeIgniter\Filters\CSRF::class,
        'toolbar'     => \CodeIgniter\Filters\DebugToolbar::class,
        'honeypot'    => \CodeIgniter\Filters\Honeypot::class,
        'invalidchars'=> \CodeIgniter\Filters\InvalidChars::class,
        'secureheaders' => \CodeIgniter\Filters\SecureHeaders::class,
        // Custom filters
        'AdminFilter' => \App\Filters\AdminFilter::class,
        'UserFilter'  => \App\Filters\UserFilter::class,
    ];

    public array $globals = [
        'before' => [],
        'after' => [
            'toolbar',
        ],
    ];

    public array $methods = [
        'post' => ['csrf'],
    ];
    public array $filters = [];
}
