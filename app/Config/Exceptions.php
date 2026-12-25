<?php

namespace Config;

use App\Libraries\ApiProblemExceptionHandler;
use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Debug\ExceptionHandler;
use CodeIgniter\Debug\ExceptionHandlerInterface;
use Psr\Log\LogLevel;
use Throwable;

class Exceptions extends BaseConfig
{
    public bool $log = true;

    /** @var list<int> */
    public array $ignoreCodes = [404];

    public string $errorViewPath = APPPATH . 'Views/errors';

    /** @var list<string> */
    public array $sensitiveDataInTrace = [
        'database/default/password',
        'encryption/key',
        'server/HTTP_AUTHORIZATION',
        'server/HTTP_COOKIE',
        'server/HTTP_X_API_KEY',
    ];

    public bool $logDeprecations = true;
    public string $deprecationLogLevel = LogLevel::WARNING;

    public function handler(int $statusCode, Throwable $exception): ExceptionHandlerInterface
    {
        if (! is_cli()) {
            $request = Services::request();
            $path    = ltrim($request->getUri()->getPath(), '/');
            $accept  = $request->getHeaderLine('Accept');

            if (
                $path === 'api'
                || str_starts_with($path, 'api/')
                || str_contains($accept, 'application/problem+json')
                || (str_contains($accept, 'application/json') && ! str_contains($accept, 'text/html'))
            ) {
                return new ApiProblemExceptionHandler($this);
            }
        }

        return new ExceptionHandler($this);
    }
}
