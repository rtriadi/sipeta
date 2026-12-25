<?php

namespace App\Models;

use App\Services\ReportApiService;

/**
 * Retained for backward compatibility; delegates to ReportApiService with explicit column projection.
 */
class ApiModel
{
    /**
     * @return array<int, array<string, mixed>>|null
     */
    public function getLegacyFlat(string $kode, ?string $tahun = null, int $maxRows = 500): ?array
    {
        return (new ReportApiService())->legacyFlatExport($kode, $tahun, $maxRows);
    }
}
