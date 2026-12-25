<?php

namespace App\Models;

use CodeIgniter\Model;

class RatingModel extends Model
{
    protected $table         = 'rating';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['ip', 'nama', 'rating', 'keterangan'];

    /**
     * Single GROUP BY query replacing 5 separate COUNT(id) queries (cached 5 min).
     *
     * @return array{counts: array<int, int>, total: int, average: float}
     */
    public function getSummary(bool $useCache = true): array
    {
        $cacheKey = 'sipeta_rating_summary';
        if ($useCache && ENVIRONMENT !== 'testing') {
            $cached = cache($cacheKey);
            if (is_array($cached)) {
                return $cached;
            }
        }

        $counts = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
        $rows   = $this->db->table($this->table)
            ->select('rating, COUNT(id) AS total')
            ->groupBy('rating')
            ->get()
            ->getResultArray();

        $total = 0;
        $sum   = 0;
        foreach ($rows as $row) {
            $r = (int) ($row['rating'] ?? 0);
            $c = (int) ($row['total'] ?? 0);
            if ($r >= 1 && $r <= 5) {
                $counts[$r] = $c;
                $total += $c;
                $sum   += ($r * $c);
            }
        }

        $summary = [
            'counts'  => $counts,
            'total'   => $total,
            'average' => $total > 0 ? round($sum / $total, 2) : 0.0,
        ];

        if ($useCache && ENVIRONMENT !== 'testing') {
            cache()->save($cacheKey, $summary, 300);
        }

        return $summary;
    }

    public function invalidateCache(): void
    {
        cache()->delete('sipeta_rating_summary');
    }
}
