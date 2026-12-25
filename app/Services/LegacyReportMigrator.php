<?php

namespace App\Services;

use CodeIgniter\Database\BaseConnection;

/**
 * Non-destructively migrates all legacy SIPETA document links from the old
 * per-module tables into the unified `laporan_tahun` and `laporan_dokumen` tables.
 * Safe to run multiple times (idempotent deduplication by slug+year+url).
 */
class LegacyReportMigrator
{
    /**
     * @return array{years_created: int, docs_migrated: int}
     */
    public static function migrateAll(BaseConnection $db): array
    {
        if (! $db->tableExists('laporan_tahun') || ! $db->tableExists('laporan_dokumen')) {
            return ['years_created' => 0, 'docs_migrated' => 0];
        }

        $yearsCreated = 0;
        $docsMigrated = 0;
        $yearCache    = [];

        // Preload existing (jenis_laporan, tahun) -> id
        foreach ($db->table('laporan_tahun')->select('id, jenis_laporan, tahun')->get()->getResultArray() as $row) {
            $yearCache[$row['jenis_laporan'] . ':' . (int) $row['tahun']] = (int) $row['id'];
        }

        // Preload existing (id_laporan_tahun, laporan) to guarantee idempotency
        $docSeen = [];
        foreach ($db->table('laporan_dokumen')->select('id_laporan_tahun, nama, laporan')->get()->getResultArray() as $row) {
            $docSeen[(int) $row['id_laporan_tahun'] . '|' . $row['nama'] . '|' . $row['laporan']] = true;
        }

        $ensureYear = static function (string $slug, int $tahun, ?string $createdAt, ?string $updatedAt) use ($db, &$yearCache, &$yearsCreated): int {
            $key = $slug . ':' . $tahun;
            if (isset($yearCache[$key])) {
                return $yearCache[$key];
            }
            $now = date('Y-m-d H:i:s');
            $db->table('laporan_tahun')->insert([
                'jenis_laporan' => $slug,
                'tahun'         => $tahun,
                'created_at'    => $createdAt ?: $now,
                'updated_at'    => $updatedAt ?: ($createdAt ?: $now),
            ]);
            $id              = (int) $db->insertID();
            $yearCache[$key] = $id;
            $yearsCreated++;

            return $id;
        };

        $addDoc = static function (int $yearId, string $nama, string $laporan, ?string $createdAt, ?string $updatedAt) use ($db, &$docSeen, &$docsMigrated): void {
            $namaClean = trim($nama);
            $urlClean  = trim($laporan);
            if ($namaClean === '' || $urlClean === '') {
                return;
            }
            $sig = $yearId . '|' . $namaClean . '|' . $urlClean;
            if (isset($docSeen[$sig])) {
                return;
            }
            $now = date('Y-m-d H:i:s');
            $db->table('laporan_dokumen')->insert([
                'id_laporan_tahun' => $yearId,
                'nama'             => mb_substr($namaClean, 0, 255),
                'laporan'          => mb_substr($urlClean, 0, 500),
                'created_at'       => $createdAt ?: $now,
                'updated_at'       => $updatedAt ?: ($createdAt ?: $now),
            ]);
            $docSeen[$sig] = true;
            $docsMigrated++;
        };

        // 1. Legacy parent+detail link tables
        $parentDetailMappings = [
            [
                'slug'   => 'dipa',
                'parent' => 'dipa',
                'detail' => 'dipa_detail',
                'fk'     => 'id_dipa',
                'label'  => static fn (array $d): string => 'DIPA ' . trim((string) ($d['dipa'] ?? '')),
            ],
            [
                'slug'   => 'rkakl',
                'parent' => 'rkakl',
                'detail' => 'rkakl_detail',
                'fk'     => 'id_rkakl',
                'label'  => static fn (array $d): string => 'RKA-KL DIPA ' . trim((string) ($d['dipa'] ?? '')),
            ],
            [
                'slug'   => 'calk',
                'parent' => 'calk',
                'detail' => 'calk_detail',
                'fk'     => 'id_calk',
                'label'  => static fn (array $d): string => 'CALK DIPA ' . trim((string) ($d['dipa'] ?? '')),
            ],
            [
                'slug'   => 'neraca',
                'parent' => 'neraca',
                'detail' => 'neraca_detail',
                'fk'     => 'id_neraca',
                'label'  => static fn (array $d): string => 'Neraca DIPA ' . trim((string) ($d['dipa'] ?? '')) . ' (' . trim((string) ($d['bulan'] ?? '')) . ')',
            ],
            [
                'slug'   => 'biaya-perkara',
                'parent' => 'biaya_perkara',
                'detail' => 'biaya_perkara_detail',
                'fk'     => 'id_biaya_perkara',
                'label'  => static fn (array $d): string => 'Biaya Perkara Bulan ' . trim((string) ($d['bulan'] ?? '')),
            ],
            [
                'slug'   => 'informasi-publik',
                'parent' => 'informasi_publik',
                'detail' => 'informasi_publik_detail',
                'fk'     => 'id_informasi_publik',
                'label'  => static fn (array $d): string => 'Informasi Publik Bulan ' . trim((string) ($d['bulan'] ?? '')),
            ],
            [
                'slug'   => 'lhkpn',
                'parent' => 'lhkpn',
                'detail' => 'lhkpn_detail',
                'fk'     => 'id_lhkpn',
                'label'  => static function (array $d): string {
                    $nama    = trim((string) ($d['nama'] ?? ''));
                    $jabatan = trim((string) ($d['jabatan'] ?? ''));

                    return $jabatan !== '' ? "{$nama} ({$jabatan})" : $nama;
                },
            ],
        ];

        foreach ($parentDetailMappings as $map) {
            if (! $db->tableExists($map['parent']) || ! $db->tableExists($map['detail'])) {
                continue;
            }
            $parents = $db->table($map['parent'])->orderBy('id', 'ASC')->get()->getResultArray();
            if ($parents === []) {
                continue;
            }

            $parentMap = [];
            foreach ($parents as $p) {
                $yr = (int) ($p['tahun'] ?? 0);
                if ($yr < 2000 || $yr > 2100) {
                    continue;
                }
                $newYearId              = $ensureYear($map['slug'], $yr, $p['created_at'] ?? null, $p['updated_at'] ?? null);
                $parentMap[(int) $p['id']] = $newYearId;
            }

            $details = $db->table($map['detail'])->orderBy('id', 'ASC')->get()->getResultArray();
            foreach ($details as $d) {
                $oldPid = (int) ($d[$map['fk']] ?? 0);
                if (! isset($parentMap[$oldPid])) {
                    continue;
                }
                $addDoc(
                    $parentMap[$oldPid],
                    $map['label']($d),
                    (string) ($d['laporan'] ?? ''),
                    $d['created_at'] ?? null,
                    $d['updated_at'] ?? null
                );
            }
        }

        // 2. Legacy flat link tables
        $flatMappings = [
            ['slug' => 'tahunan', 'table' => 'tahunan', 'label' => static fn (array $r): string => trim((string) ($r['nama'] ?? 'Laporan Tahunan'))],
            ['slug' => 'lkjip', 'table' => 'lkjip', 'label' => static fn (array $r): string => trim((string) ($r['nama'] ?? 'LKjIP'))],
            ['slug' => 'aset-inventaris', 'table' => 'aset_inventaris', 'label' => static fn (array $r): string => trim((string) ($r['nama'] ?? 'Daftar Aset & Inventaris'))],
            ['slug' => 'lhkasn', 'table' => 'lhkasn', 'label' => static fn (array $r): string => trim((string) ($r['nama'] ?? 'LHKASN'))],
            ['slug' => 'keuangan', 'table' => 'keuangan', 'label' => static fn (array $r): string => 'Laporan Keuangan ' . trim((string) ($r['semester'] ?? ''))],
        ];

        foreach ($flatMappings as $map) {
            if (! $db->tableExists($map['table'])) {
                continue;
            }
            $rows = $db->table($map['table'])->orderBy('id', 'ASC')->get()->getResultArray();
            foreach ($rows as $r) {
                $yr = (int) ($r['tahun'] ?? 0);
                if ($yr < 2000 || $yr > 2100) {
                    continue;
                }
                $yearId = $ensureYear($map['slug'], $yr, $r['created_at'] ?? null, $r['updated_at'] ?? null);
                $addDoc(
                    $yearId,
                    $map['label']($r),
                    (string) ($r['laporan'] ?? ''),
                    $r['created_at'] ?? null,
                    $r['updated_at'] ?? null
                );
            }
        }

        return [
            'years_created' => $yearsCreated,
            'docs_migrated' => $docsMigrated,
        ];
    }
}

