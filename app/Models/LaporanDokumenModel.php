<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Unified child document model (document name + Google Drive/HTTPS link)
 * owned by a parent `laporan_tahun` record.
 */
class LaporanDokumenModel extends Model
{
    protected $table          = 'laporan_dokumen';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $allowedFields  = ['id_laporan_tahun', 'nama', 'laporan'];

    /**
     * @return list<array<string, mixed>>
     */
    public function findByYearId(int $yearId): array
    {
        return $this->where('id_laporan_tahun', $yearId)
            ->orderBy('id', 'ASC')
            ->findAll();
    }

    /**
     * Find a document ensuring its parent belongs to the requested report slug.
     *
     * @return array<string, mixed>|null
     */
    public function findForSlug(string $slug, int $docId): ?array
    {
        $row = $this->db->table('laporan_dokumen AS d')
            ->select('d.*, t.jenis_laporan, t.tahun')
            ->join('laporan_tahun AS t', 't.id = d.id_laporan_tahun', 'inner')
            ->where('d.id', $docId)
            ->where('t.jenis_laporan', $slug)
            ->get()
            ->getRowArray();

        return is_array($row) ? $row : null;
    }
}

