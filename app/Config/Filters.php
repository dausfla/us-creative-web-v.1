<?php

namespace Config;

use App\Filters\AuthFilter;
use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\SecureHeaders;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class Filters extends BaseConfig
{
    /**
     * Configures aliases for Filter classes to
     * make reading things nicer and simpler.
     */
    public array $aliases = [
        'csrf'     => CSRF::class,
        'toolbar'  => DebugToolbar::class,
        'honeypot' => Honeypot::class,
        'invalidchars' => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'auth' => AuthFilter::class,
    ];

    /**
     * List of filter aliases that are always executed globally before your controller.
     */
    public array $globals = [
        'before' => [
            'honeypot',
            'csrf',
            // 'invalidchars',
        ],
        'after' => [
            'toolbar',
            // 'honeypot',
            // 'secureheaders',
        ],
    ];

    /**
     * List of filter aliases that works on a particular HTTP method (GET/POST/etc.).
     *
     * Example:
     * 'get' => ['foo', 'bar']
     *
     * If you use this, you should disable the default priority filters,
     * as those are done by HTTP method after the global ones.
     * Example:
     * ```
     * $GLOBALS = [
     *     'before' => [
     *         'foo' => ['bar'],
     *     ],
     * ];
     * ```
     */
    public array $methods = [];

    /**
     * List of filter aliases that should run after any before filters.
     */
    public array $filters = [];
}
