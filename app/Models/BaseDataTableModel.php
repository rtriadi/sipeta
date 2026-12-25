<?php

namespace App\Models;

use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\Model;

/**
 * Hardened, PHP 8.3 & CI 4.7 compatible base model providing safe DataTables pagination
 * and period-existence checks without shadowing BaseBuilder::get() or Model::$db/$builder.
 */
abstract class BaseDataTableModel extends Model
{
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;

    /** @var list<string> */
    protected array $dtSearchable = [];

    /** @var array<int, string|null> */
    protected array $dtOrderable = [];

    /** @var array<string, string> */
    protected array $dtDefaultOrder = ['id' => 'DESC'];

    /**
     * Fetch a paginated, filtered, sorted slice for admin tables.
     * Fixes the legacy count_filtered() full-scan bug, raw $_POST crashes, and unvalidated orderBy.
     *
     * @return array{draw: int, recordsTotal: int, recordsFiltered: int, rows: list<array<string, mixed>>}
     */
    public function fetchTablePage(IncomingRequest $request): array
    {
        $draw   = max(0, (int) ($request->getVar('draw') ?? 1));
        $start  = max(0, (int) ($request->getVar('start') ?? 0));
        $length = (int) ($request->getVar('length') ?? 25);
        if ($length <= 0 || $length > 100) {
            $length = 25;
        }

        $searchParam = $request->getVar('search');
        $searchValue = is_array($searchParam)
            ? trim((string) ($searchParam['value'] ?? ''))
            : trim((string) ($request->getVar('q') ?? ''));

        $recordsTotal = (int) $this->db->table($this->table)->countAllResults();

        $builder = $this->db->table($this->table);
        if ($searchValue !== '' && $this->dtSearchable !== []) {
            $builder->groupStart();
            foreach ($this->dtSearchable as $i => $column) {
                if ($i === 0) {
                    $builder->like($column, $searchValue);
                } else {
                    $builder->orLike($column, $searchValue);
                }
            }
            $builder->groupEnd();
        }

        $recordsFiltered = (int) $builder->countAllResults(false);

        $orderParam = $request->getVar('order');
        $applied    = false;
        if (is_array($orderParam) && isset($orderParam[0]['column'])) {
            $colIdx = (int) $orderParam[0]['column'];
            $col    = $this->dtOrderable[$colIdx] ?? null;
            $dir    = strtoupper((string) ($orderParam[0]['dir'] ?? 'DESC'));
            $dir    = in_array($dir, ['ASC', 'DESC'], true) ? $dir : 'DESC';

            if ($col !== null) {
                $builder->orderBy($col, $dir);
                $applied = true;
            }
        }

        if (! $applied) {
            foreach ($this->dtDefaultOrder as $col => $dir) {
                $builder->orderBy($col, $dir);
            }
        }

        $rows = $builder->limit($length, $start)->get()->getResultArray();

        return [
            'draw'            => $draw,
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'rows'            => $rows,
        ];
    }

    public function existsByYear(int $tahun, ?int $excludeId = null): bool
    {
        $builder = $this->db->table($this->table)->where('tahun', $tahun);
        if ($excludeId !== null && $excludeId > 0) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->countAllResults() > 0;
    }

    public function existsByPeriod(string $periodColumn, string $periodValue, int|string $tahun, ?int $excludeId = null): bool
    {
        $builder = $this->db->table($this->table)
            ->where($periodColumn, $periodValue)
            ->where('tahun', $tahun);

        if ($excludeId !== null && $excludeId > 0) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->countAllResults() > 0;
    }

    /**
     * Return distinct available years in descending order for guest filter UX.
     *
     * @return list<int>
     */
    public function getAvailableYears(): array
    {
        $rows = $this->db->table($this->table)
            ->select('tahun')
            ->distinct()
            ->orderBy('tahun', 'DESC')
            ->get()
            ->getResultArray();

        $years = [];
        foreach ($rows as $row) {
            $y = (int) ($row['tahun'] ?? 0);
            if ($y > 0) {
                $years[] = $y;
            }
        }

        return $years;
    }
}
