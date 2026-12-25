<?php

namespace App\Libraries;

use CodeIgniter\Debug\BaseExceptionHandler;
use CodeIgniter\Debug\ExceptionHandlerInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

/**
 * Renders RFC 9457 / RFC 7807 Problem Details (application/problem+json) for API errors.
 */
class ApiProblemExceptionHandler extends BaseExceptionHandler implements ExceptionHandlerInterface
{
    public function handle(
        Throwable $exception,
        RequestInterface $request,
        ResponseInterface $response,
        int $statusCode,
        int $exitCode,
    ): void {
        if ($statusCode < 400 || $statusCode > 599) {
            $statusCode = 500;
        }

        $traceId  = bin2hex(random_bytes(8));
        $instance = '/' . ltrim($request->getUri()->getPath(), '/');

        $titles = [
            400 => 'Bad Request',
            401 => 'Unauthorized',
            403 => 'Forbidden',
            404 => 'Not Found',
            405 => 'Method Not Allowed',
            409 => 'Conflict',
            422 => 'Unprocessable Entity',
            429 => 'Too Many Requests',
            500 => 'Internal Server Error',
            503 => 'Service Unavailable',
        ];

        $slugs = [
            400 => 'bad-request',
            401 => 'unauthorized',
            403 => 'forbidden',
            404 => 'not-found',
            405 => 'method-not-allowed',
            409 => 'conflict',
            422 => 'validation-failed',
            429 => 'rate-limit-exceeded',
            500 => 'internal-error',
            503 => 'service-unavailable',
        ];

        $isDebug = defined('SHOW_DEBUG_BACKTRACE') && SHOW_DEBUG_BACKTRACE && ENVIRONMENT !== 'production';

        $detail = match (true) {
            $statusCode === 404 => 'Resource atau endpoint yang diminta tidak ditemukan.',
            $statusCode === 405 => 'Metode HTTP tidak diizinkan untuk endpoint ini.',
            $statusCode >= 500 && ! $isDebug => 'Terjadi kesalahan internal pada server. Silakan hubungi administrator dengan menyertakan trace_id.',
            default => $exception->getMessage() !== '' ? $exception->getMessage() : ($titles[$statusCode] ?? 'Error'),
        };

        $payload = [
            'type'     => rtrim(base_url('api/docs#error-' . ($slugs[$statusCode] ?? 'error')), '/'),
            'title'    => $titles[$statusCode] ?? 'Error',
            'status'   => $statusCode,
            'detail'   => $detail,
            'instance' => $instance,
            'trace_id' => $traceId,
        ];

        if ($isDebug && $statusCode >= 500) {
            $payload['debug'] = [
                'exception' => $exception::class,
                'file'      => basename($exception->getFile()),
                'line'      => $exception->getLine(),
            ];
        }

        if ($statusCode >= 500) {
            log_message('error', '[API {trace}] {class}: {msg} in {file}:{line}', [
                'trace' => $traceId,
                'class' => $exception::class,
                'msg'   => $exception->getMessage(),
                'file'  => $exception->getFile(),
                'line'  => $exception->getLine(),
            ]);
        }

        $response
            ->setStatusCode($statusCode)
            ->setHeader('Content-Type', 'application/problem+json; charset=UTF-8')
            ->setHeader('X-Request-Id', $traceId)
            ->setBody((string) json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE))
            ->send();

        if (ENVIRONMENT !== 'testing') {
            exit($exitCode);
        }
    }
}
