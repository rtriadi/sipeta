<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

/**
 * Shared base for authenticated admin controllers providing proper JSON responses,
 * CSRF token refresh headers/payload, and strict URL validation.
 */
abstract class BaseAdminCrudController extends BaseController
{
    /**
     * @param array<string, mixed>|list<mixed> $data
     */
    protected function jsonOk(string $message = 'OK', array $data = [], int $status = 200): ResponseInterface
    {
        return $this->response
            ->setStatusCode($status)
            ->setHeader('X-CSRF-TOKEN', csrf_hash())
            ->setJSON([
                'sukses'     => true,
                'pesan'      => $message,
                'data'       => $data,
                'csrf_name'  => csrf_token(),
                'csrf_hash'  => csrf_hash(),
            ]);
    }

    /**
     * @param array<string, string> $errors
     */
    protected function jsonFail(string $message, array $errors = [], int $status = 422): ResponseInterface
    {
        return $this->response
            ->setStatusCode($status)
            ->setHeader('X-CSRF-TOKEN', csrf_hash())
            ->setJSON([
                'sukses'     => false,
                'pesan'      => $message,
                'errors'     => $errors,
                'csrf_name'  => csrf_token(),
                'csrf_hash'  => csrf_hash(),
            ]);
    }

    protected function validateExternalUrl(string $rawUrl, string $fieldLabel = 'Link laporan'): ?string
    {
        $clean = safe_external_url($rawUrl);
        if ($clean === null) {
            return null;
        }

        return $clean;
    }

    /**
     * Return clean JSON payload for admin tables (never embeds raw HTML strings in JSON).
     *
     * @param array{draw: int, recordsTotal: int, recordsFiltered: int, rows: list<array<string, mixed>>} $page
     */
    protected function jsonTablePage(array $page): ResponseInterface
    {
        return $this->response
            ->setStatusCode(200)
            ->setHeader('X-CSRF-TOKEN', csrf_hash())
            ->setJSON([
                'draw'            => $page['draw'],
                'recordsTotal'    => $page['recordsTotal'],
                'recordsFiltered' => $page['recordsFiltered'],
                'data'            => $page['rows'],
                'csrf_name'       => csrf_token(),
                'csrf_hash'       => csrf_hash(),
            ]);
    }
}
