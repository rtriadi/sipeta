<?php

namespace App\Controllers;

use Config\ReportCatalog;

/**
 * Serves interactive API Documentation & OpenAPI 3.1 explorer (replaces broken static listApiIS).
 */
class ListApi extends BaseController
{
    public function index(): string
    {
        $catalog = config(ReportCatalog::class);

        return view('listApiIS', [
            'title'   => 'Dokumentasi REST API v1 - SIPETA',
            'parent'  => 'API',
            'child'   => 'Dokumentasi REST API v1',
            'reports' => $catalog->reports,
            'grouped' => $catalog->grouped(),
        ]);
    }
}
