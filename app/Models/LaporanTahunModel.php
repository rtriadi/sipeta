<?php

namespace App\Models;

use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\Model;

/**
 * Unified parent-year model for all 16 SIPETA transparency reports.
 * Each report type is isolated cleanly by its canonical `jenis_laporan` slug.
 */
class LaporanTahunModel extends Model
{
    protected $table          = 'laporan_tahun';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $allowedFields  = ['jenis_laporan', 'tahun'];

    public function existsForSlugAndYear(string $slug, int $tahun, ?int $excludeId = null): bool
    {
        $builder = $this->where('jenis_laporan', $slug)->where('tahun', $tahun);
        if ($excludeId !== null) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->countAllResults() > 0;
    }

    public function hasDocumentsForYear(string $slug, int $tahun): bool
    {
        $row = $this->db->table('laporan_tahun AS t')
            ->select('COUNT(d.id) AS total')
            ->join('laporan_dokumen AS d', 'd.id_laporan_tahun = t.id', 'inner')
            ->where('t.jenis_laporan', $slug)
            ->where('t.tahun', $tahun)
            ->get()
            ->getRowArray();

        return (int) ($row['total'] ?? 0) > 0;
    }

    public function touchUpdatedAt(int $id): void
    {
        $this->db->table($this->table)
            ->where('id', $id)
            ->update(['updated_at' => date('Y-m-d H:i:s')]);
    }

    /**
     * Find a year period ensuring it belongs to the requested report slug (prevents cross-report IDOR).
     *
     * @return array<string, mixed>|null
     */
    public function findForSlug(string $slug, int $id): ?array
    {
        $row = $this->where('jenis_laporan', $slug)->where('id', $id)->first();

        return is_array($row) ? $row : null;
    }

    /**
     * Delete a parent year and all its child documents atomically inside a transaction.
     */
    public function deleteWithDocuments(string $slug, int $id): bool
    {
        if ($this->findForSlug($slug, $id) === null) {
            return false;
        }

        $this->db->transStart();
        $this->db->table('laporan_dokumen')->where('id_laporan_tahun', $id)->delete();
        $this->db->table('laporan_tahun')->where('id', $id)->where('jenis_laporan', $slug)->delete();
        $this->db->transComplete();

        return $this->db->transStatus();
    }

    /**
     * Paginated, searchable parent-year list with eager document count per year.
     *
     * @return array{draw: int, recordsTotal: int, recordsFiltered: int, data: list<array<string, mixed>>}
     */
    public function fetchTablePageForSlug(IncomingRequest $request, string $slug): array
    {
        $draw   = max(0, (int) ($request->getVar('draw') ?? 0));
        $start  = max(0, (int) ($request->getVar('start') ?? 0));
        $length = (int) ($request->getVar('length') ?? 20);
        if ($length <= 0 || $length > 100) {
            $length = 20;
        }

        $search = $request->getVar('search');
        $query  = is_array($search) ? trim((string) ($search['value'] ?? '')) : trim((string) ($request->getVar('q') ?? ''));

        $total = (int) $this->db->table('laporan_tahun')
            ->where('jenis_laporan', $slug)
            ->countAllResults();

        $builder = $this->db->table('laporan_tahun AS t')
            ->select('t.id, t.jenis_laporan, t.tahun, t.created_at, t.updated_at, COUNT(d.id) AS doc_count')
            ->join('laporan_dokumen AS d', 'd.id_laporan_tahun = t.id', 'left')
            ->where('t.jenis_laporan', $slug)
            ->groupBy('t.id');

        if ($query !== '') {
            $builder->like('t.tahun', $query);
        }

        $countBuilder = $this->db->table('laporan_tahun')->where('jenis_laporan', $slug);
        if ($query !== '') {
            $countBuilder->like('tahun', $query);
        }
        $filtered = (int) $countBuilder->countAllResults();

        $rows = $builder
            ->orderBy('t.tahun', 'DESC')
            ->orderBy('t.id', 'DESC')
            ->limit($length, $start)
            ->get()
            ->getResultArray();

        foreach ($rows as &$r) {
            $r['id']        = (int) $r['id'];
            $r['tahun']     = (int) $r['tahun'];
            $r['doc_count'] = (int) ($r['doc_count'] ?? 0);
        }
        unset($r);

        return [
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $rows,
        ];
    }
}
