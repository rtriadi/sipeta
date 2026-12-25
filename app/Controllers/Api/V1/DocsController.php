<?php

namespace App\Controllers\Api\V1;

use CodeIgniter\HTTP\ResponseInterface;

/**
 * Serves the OpenAPI 3.1 specification (YAML) and interactive API documentation page.
 */
class DocsController extends BaseApiController
{
    public function specYaml(): ResponseInterface
    {
        $path = ROOTPATH . 'public' . DIRECTORY_SEPARATOR . 'openapi.yaml';
        if (! is_file($path)) {
            return $this->respondProblem(404, 'Not Found', 'Spesifikasi OpenAPI tidak ditemukan.', 'not-found');
        }

        return $this->response
            ->setStatusCode(200)
            ->setHeader('Content-Type', 'application/yaml; charset=UTF-8')
            ->setHeader('Cache-Control', 'public, max-age=300')
            ->setBody((string) file_get_contents($path));
    }
}
