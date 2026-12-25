<?php

namespace App\Controllers\Api\V1;

use App\Models\RatingModel;
use CodeIgniter\HTTP\ResponseInterface;

class RatingsController extends BaseApiController
{
    private RatingModel $model;

    public function __construct()
    {
        $this->model = new RatingModel();
    }

    public function summary(): ResponseInterface
    {
        return $this->respondItem($this->model->getSummary(), 200, [], true);
    }

    public function index(): ResponseInterface
    {
        $page    = max(1, (int) ($this->request->getGet('page') ?? 1));
        $perPage = max(1, min(100, (int) ($this->request->getGet('per_page') ?? 25)));
        $total   = (int) $this->model->countAllResults(false);
        $rows    = $this->model->orderBy('id', 'DESC')->findAll($perPage, ($page - 1) * $perPage);

        return $this->respondCollection($rows, [
            'page'        => $page,
            'per_page'    => $perPage,
            'total'       => $total,
            'total_pages' => $total > 0 ? (int) ceil($total / $perPage) : 0,
        ], false);
    }

    public function create(): ResponseInterface
    {
        $payload = $this->parsePayload();
        if ($payload === null) {
            return $this->respondProblem(400, 'Bad Request', 'Body JSON tidak valid.', 'invalid-json');
        }

        $nama       = trim((string) ($payload['nama'] ?? ''));
        $rating     = trim((string) ($payload['rating'] ?? ''));
        $keterangan = trim((string) ($payload['keterangan'] ?? ''));

        $errors = [];
        if ($nama === '' || mb_strlen($nama) < 2 || mb_strlen($nama) > 120) {
            $errors['nama'] = 'Nama lengkap wajib diisi (2 sampai 120 karakter).';
        }
        if (! in_array($rating, ['1', '2', '3', '4', '5'], true)) {
            $errors['rating'] = 'Nilai rating harus antara 1 sampai 5.';
        }
        if (mb_strlen($keterangan) > 1000) {
            $errors['keterangan'] = 'Keterangan maksimal 1000 karakter.';
        }
        if ($errors !== []) {
            return $this->respondProblem(422, 'Validation Failed', 'Data penilaian tidak valid.', 'validation-failed', $errors);
        }

        // Always derive client IP server-side
        $clientIp = $this->request->getIPAddress();
        if ($this->model->where('ip', $clientIp)->countAllResults() > 0) {
            return $this->respondProblem(409, 'Conflict', 'Alamat IP ini sudah pernah mengirimkan penilaian.', 'duplicate-rating');
        }

        $id = (int) $this->model->insert([
            'ip'         => $clientIp,
            'nama'       => $nama,
            'rating'     => $rating,
            'keterangan' => $keterangan,
        ], true);
        $this->model->invalidateCache();

        $created = $this->model->find($id) ?? ['id' => $id];

        return $this->respondCreated($created, base_url("api/v1/ratings/{$id}"));
    }

    public function delete(int $id): ResponseInterface
    {
        if ($this->model->find($id) === null) {
            return $this->respondProblem(404, 'Not Found', "Rating dengan ID {$id} tidak ditemukan.", 'not-found');
        }

        $this->model->delete($id);
        $this->model->invalidateCache();

        return $this->respondNoContent();
    }
}
