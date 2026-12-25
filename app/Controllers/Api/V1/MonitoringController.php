<?php

namespace App\Controllers\Api\V1;

use App\Services\MonitoringService;
use CodeIgniter\HTTP\ResponseInterface;

class MonitoringController extends BaseApiController
{
    public function completeness(): ResponseInterface
    {
        $raw   = trim((string) ($this->request->getGet('tahun') ?? date('Y')));
        $tahun = ctype_digit($raw) ? (int) $raw : 0;

        if ($tahun < 2000 || $tahun > 2100) {
            return $this->respondProblem(
                422,
                'Validation Failed',
                'Parameter tahun harus berupa 4 digit angka antara 2000 dan 2100.',
                'validation-failed',
                ['tahun' => 'Tahun harus antara 2000 dan 2100.']
            );
        }

        return $this->respondItem((new MonitoringService())->getCompleteness($tahun), 200);
    }
}
