<?php

namespace App\Controllers\Api\V1;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Base REST API v1 controller enforcing strict application/json responses,
 * RFC 9457 Problem Details errors, standard pagination links, and ETag/304 caching.
 */
abstract class BaseApiController extends BaseController
{
    /**
     * @param array<string, mixed> $data
     * @param array<string, string> $headers
     */
    protected function respondItem(array $data, int $status = 200, array $headers = [], bool $cacheable = false): ResponseInterface
    {
        $body = (string) json_encode(['data' => $data], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        return $this->buildJsonResponse($body, $status, $headers, $cacheable);
    }

    /**
     * @param list<array<string, mixed>> $items
     * @param array{page: int, per_page: int, total: int, total_pages: int} $meta
     */
    protected function respondCollection(array $items, array $meta, bool $cacheable = true): ResponseInterface
    {
        $basePath = base_url(ltrim($this->request->getUri()->getPath(), '/'));
        $query    = $this->request->getGet();
        unset($query['page']);

        $buildUrl = static function (int $page) use ($basePath, $query): string {
            $q         = $query;
            $q['page'] = $page;

            return $basePath . '?' . http_build_query($q);
        };

        $page       = $meta['page'];
        $totalPages = max(1, $meta['total_pages']);

        $payload = [
            'data'  => $items,
            'meta'  => $meta,
            'links' => [
                'self'  => $buildUrl($page),
                'first' => $buildUrl(1),
                'prev'  => $page > 1 ? $buildUrl($page - 1) : null,
                'next'  => $page < $meta['total_pages'] ? $buildUrl($page + 1) : null,
                'last'  => $buildUrl($totalPages),
            ],
        ];

        $body = (string) json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        return $this->buildJsonResponse($body, 200, [], $cacheable);
    }

    /**
     * @param array<string, mixed> $data
     */
    protected function respondCreated(array $data, string $locationUrl): ResponseInterface
    {
        return $this->respondItem($data, 201, ['Location' => $locationUrl], false);
    }

    protected function respondNoContent(): ResponseInterface
    {
        return $this->response->setStatusCode(204)->setBody('');
    }

    /**
     * @param array<string, mixed> $errors
     */
    protected function respondProblem(int $status, string $title, string $detail, string $slug, array $errors = []): ResponseInterface
    {
        return sipeta_problem_response(
            $this->response,
            $status,
            $title,
            $detail,
            $slug,
            '/' . ltrim($this->request->getUri()->getPath(), '/'),
            $errors
        );
    }

    /**
     * Parse JSON request payload (or fallback to form POST fields).
     * Returns null when the client sent malformed JSON.
     *
     * @return array<string, mixed>|null
     */
    protected function parsePayload(): ?array
    {
        $contentType = strtolower($this->request->getHeaderLine('Content-Type'));
        $rawBody     = trim((string) $this->request->getBody());

        if (str_contains($contentType, 'application/json') || ($rawBody !== '' && ($rawBody[0] === '{' || $rawBody[0] === '['))) {
            if ($rawBody === '') {
                return [];
            }
            $decoded = json_decode($rawBody, true);
            if (json_last_error() !== JSON_ERROR_NONE || ! is_array($decoded)) {
                return null;
            }

            return $decoded;
        }

        $post = $this->request->getPost();
        if (is_array($post) && $post !== []) {
            return $post;
        }

        $rawInput = $this->request->getRawInput();

        return is_array($rawInput) ? $rawInput : [];
    }

    /**
     * @param array<string, string> $headers
     */
    private function buildJsonResponse(string $body, int $status, array $headers, bool $cacheable): ResponseInterface
    {
        $res = $this->response
            ->setStatusCode($status)
            ->setHeader('Content-Type', 'application/json; charset=UTF-8')
            ->setHeader('X-Content-Type-Options', 'nosniff');

        foreach ($headers as $name => $value) {
            $res->setHeader($name, $value);
        }

        if ($cacheable && $status === 200) {
            $etag = '"' . sha1($body) . '"';
            $res->setHeader('ETag', $etag)
                ->setHeader('Cache-Control', 'public, max-age=300');

            $ifNoneMatch = trim($this->request->getHeaderLine('If-None-Match'));
            if ($ifNoneMatch !== '' && ($ifNoneMatch === $etag || $ifNoneMatch === 'W/' . $etag)) {
                return $res->setStatusCode(304)->setBody('');
            }
        } else {
            $res->setHeader('Cache-Control', 'no-store');
        }

        return $res->setBody($body);
    }
}
