<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Cross-Origin Resource Sharing (CORS) Configuration scoped to /api* routes.
 */
class Cors extends BaseConfig
{
    /**
     * @var array{
     *      allowedOrigins: list<string>,
     *      allowedOriginsPatterns: list<string>,
     *      supportsCredentials: bool,
     *      allowedHeaders: list<string>,
     *      exposedHeaders: list<string>,
     *      allowedMethods: list<string>,
     *      maxAge: int,
     *  }
     */
    public array $default = [
        'allowedOrigins' => [
            'https://pa-gorontalo.go.id',
            'https://www.pa-gorontalo.go.id',
            'https://sipeta.pa-gorontalo.go.id',
        ],
        'allowedOriginsPatterns' => [],
        'supportsCredentials'    => false,
        'allowedHeaders'         => [
            'Accept',
            'Authorization',
            'Content-Type',
            'X-API-Key',
            'X-Requested-With',
        ],
        'exposedHeaders' => [
            'Deprecation',
            'ETag',
            'Link',
            'Retry-After',
            'Sunset',
            'X-RateLimit-Limit',
            'X-RateLimit-Remaining',
            'X-Request-Id',
        ],
        'allowedMethods' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],
        'maxAge'         => 7200,
    ];

    public function __construct()
    {
        parent::__construct();

        $configured = env('api.corsAllowedOrigins', '');
        if (is_string($configured) && trim($configured) !== '') {
            $origins = array_values(array_filter(array_map('trim', explode(',', $configured))));
            if ($origins !== []) {
                $this->default['allowedOrigins'] = $origins;
            }
        }
    }
}
