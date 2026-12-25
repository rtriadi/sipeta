<?php

namespace Tests\Unit;

use App\Models\RealisasiAnggaranModel;
use CodeIgniter\Test\CIUnitTestCase;

final class SipetaHelperAndMathTest extends CIUnitTestCase
{
    public function testTglIndoHandlesNullEmptyAndValidDates(): void
    {
        $this->assertSame('-', tgl_indo(null));
        $this->assertSame('-', tgl_indo(''));
        $this->assertSame('-', tgl_indo('0000-00-00 00:00:00'));
        $this->assertSame('25 Desember 2026', tgl_indo('2026-12-25 14:00:00'));
    }

    public function testSafeExternalUrlRejectsUnsafeSchemes(): void
    {
        $this->assertSame('https://drive.google.com/file/d/abc/view', safe_external_url('https://drive.google.com/file/d/abc/view'));
        $this->assertSame('http://example.com/doc.pdf', safe_external_url('http://example.com/doc.pdf'));
        $this->assertNull(safe_external_url('javascript:alert(1)'));
        $this->assertNull(safe_external_url('JAVASCRIPT:alert(document.cookie)'));
        $this->assertNull(safe_external_url('data:text/html,<script>alert(1)</script>'));
        $this->assertNull(safe_external_url('not-a-url'));
    }

    public function testSanitizeSpreadsheetCellNeutralizesFormulas(): void
    {
        $this->assertSame('SUM(A1:A5)', sanitize_spreadsheet_cell('=SUM(A1:A5)'));
        $this->assertSame("cmd|' /C calc'!A0", sanitize_spreadsheet_cell("+cmd|' /C calc'!A0"));
        $this->assertSame('Belanja Pegawai', sanitize_spreadsheet_cell('  Belanja Pegawai  '));
        $this->assertSame('-12500.50', sanitize_spreadsheet_cell('-12500.50', true));
    }

    public function testRealisasiAnggaranWeightedSummary(): void
    {
        $rows = [
            [
                'pagu_dipa'                  => '1,000,000.00',
                'realisasi_sd_bulan_lalu_rp' => '500,000.00',
                'realisasi_bulan_ini_rp'     => '250,000.00',
                'realisasi_sd_bulan_ini_rp'  => '750,000.00',
                'sisa_dana_sd_bulan_ini_rp'  => '250,000.00',
            ],
            [
                'pagu_dipa'                  => '9,000,000.00',
                'realisasi_sd_bulan_lalu_rp' => '900,000.00',
                'realisasi_bulan_ini_rp'     => '350,000.00',
                'realisasi_sd_bulan_ini_rp'  => '1,250,000.00',
                'sisa_dana_sd_bulan_ini_rp'  => '7,750,000.00',
            ],
        ];

        $summary = RealisasiAnggaranModel::computeSummary($rows);

        $this->assertSame(10000000.0, $summary['pagu_dipa']);
        $this->assertSame(2000000.0, $summary['realisasi_sd_bulan_ini_rp']);
        // Weighted: 2,000,000 / 10,000,000 = 20.00% (NOT broken arithmetic average (75 + 13.89)/2 = 44.44%)
        $this->assertSame(20.0, $summary['realisasi_sd_bulan_ini_persen']);
        $this->assertSame(80.0, $summary['sisa_dana_sd_bulan_ini_persen']);
    }

    public function testRoleResolutionMatchesProductionJabatan(): void
    {
        $this->assertSame('admin', sipeta_resolve_role(1, 0));
        $this->assertSame('monitor', sipeta_resolve_role(5, 2));
        $this->assertSame('monitor', sipeta_resolve_role(12, 3));
    }
}
