<?php

namespace App\Controllers;

use App\Services\DatabaseBackupService;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

/**
 * Admin-only 1-click MySQL database dump download controller.
 * Uses pure PHP (no exec/mysqldump) so it works reliably on shared hosting cPanel without terminal.
 */
class Backup extends BaseController
{
    public function index(): string
    {
        $summary = (new DatabaseBackupService())->getDatabaseSummary();

        return view('administrator/database/backup/index', [
            'title'       => 'Backup Database - SIPETA',
            'parent'      => 'Administrasi',
            'child'       => 'Backup Database',
            'summary'     => $summary,
            'gzipEnabled' => function_exists('gzencode'),
        ]);
    }

    public function download(): ResponseInterface|RedirectResponse
    {
        if (ENVIRONMENT !== 'testing') {
            $throttler = service('throttler');
            $key       = 'admin_db_backup_' . (int) (session()->get('user_id') ?? 0);
            if ($throttler->check($key, 5, 300) === false) {
                return redirect()->to(base_url('backup'))
                    ->with('error', 'Terlalu banyak permintaan backup dalam 5 menit terakhir. Silakan tunggu sebentar.');
            }
        }

        try {
            $format   = strtolower(trim((string) ($this->request->getPost('format') ?? 'sql')));
            $dump     = (new DatabaseBackupService())->generateMysqlDump();
            $stamp    = date('Ymd_His');
            $filename = "sipeta_backup_{$stamp}.sql";
            $mime     = 'application/sql; charset=utf-8';
            $payload  = $dump;

            if ($format === 'gz' && function_exists('gzencode')) {
                $compressed = gzencode($dump, 9);
                if ($compressed !== false) {
                    $payload  = $compressed;
                    $filename .= '.gz';
                    $mime     = 'application/gzip';
                }
            }

            return $this->response
                ->setStatusCode(200)
                ->setHeader('Content-Type', $mime)
                ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
                ->setHeader('Content-Length', (string) strlen($payload))
                ->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, private')
                ->setHeader('Pragma', 'no-cache')
                ->setHeader('X-Content-Type-Options', 'nosniff')
                ->setBody($payload);
        } catch (Throwable $e) {
            log_message('error', 'Database backup failed: ' . $e->getMessage());

            return redirect()->to(base_url('backup'))
                ->with('error', 'Gagal membuat file backup database. Periksa log aplikasi untuk detail teknis.');
        }
    }
}

