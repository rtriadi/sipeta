<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Rate limiter for /api/* routes with higher quota for registered X-API-Key partners.
 */
class ApiRateLimitFilter implements FilterInterface
{
    private const DEFAULT_LIMIT = 60;
    private const WINDOW_SECONDS = 60;

    public function before(RequestInterface $request, $arguments = null)
    {
        // Skip throttling during automated testing unless explicitly tested
        if (ENVIRONMENT === 'testing' && $request->getHeaderLine('X-Test-RateLimit') !== '1') {
            return null;
        }

        $limit = self::DEFAULT_LIMIT;
        $keyId = 'ip_' . md5($request->getIPAddress());

        $apiKey = trim($request->getHeaderLine('X-API-Key'));
        if ($apiKey !== '') {
            $db  = \Config\Database::connect();
            $row = null;

            try {
                $row = $db->table('api_keys')
                    ->where('key_hash', hash('sha256', $apiKey))
                    ->where('is_active', 1)
                    ->get()
                    ->getRowArray();
            } catch (\Throwable) {
                $row = null;
            }

            if ($row !== null) {
                $limit = max(60, (int) ($row['rate_limit_per_min'] ?? 300));
                $keyId = 'apikey_' . (int) $row['id'];

                try {
                    $db->table('api_keys')
                        ->where('id', (int) $row['id'])
                        ->update(['last_used_at' => date('Y-m-d H:i:s')]);
                } catch (\Throwable) {
                    // Non-critical telemetry update
                }
            }
        }

        $throttler = service('throttler');
        if ($throttler->check($keyId, $limit, self::WINDOW_SECONDS) === false) {
            $retryAfter = max(1, $throttler->getTokenTime());

            return sipeta_problem_response(
                service('response'),
                429,
                'Too Many Requests',
                'Batas permintaan API terlampaui. Silakan coba lagi setelah ' . $retryAfter . ' detik.',
                'rate-limit-exceeded',
                '/' . ltrim($request->getUri()->getPath(), '/')
            )
                ->setHeader('Retry-After', (string) $retryAfter)
                ->setHeader('X-RateLimit-Limit', (string) $limit)
                ->setHeader('X-RateLimit-Remaining', '0');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
