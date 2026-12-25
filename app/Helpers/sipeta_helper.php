<?php

declare(strict_types=1);

use CodeIgniter\HTTP\ResponseInterface;

if (! function_exists('tgl_indo')) {
    /**
     * Format MySQL/ISO date string into Indonesian date (e.g., "25 Desember 2026").
     */
    function tgl_indo(?string $tanggal): string
    {
        if ($tanggal === null || trim($tanggal) === '' || str_starts_with($tanggal, '0000-00-00')) {
            return '-';
        }

        $timestamp = strtotime($tanggal);
        if ($timestamp === false) {
            return '-';
        }

        $bulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $d = date('j', $timestamp);
        $m = (int) date('n', $timestamp);
        $y = date('Y', $timestamp);

        return $d . ' ' . ($bulan[$m] ?? '') . ' ' . $y;
    }
}

if (! function_exists('sipeta_months')) {
    /**
     * Canonical Indonesian month names indexed 1..12.
     *
     * @return array<int, string>
     */
    function sipeta_months(): array
    {
        return [
            1  => 'Januari',
            2  => 'Februari',
            3  => 'Maret',
            4  => 'April',
            5  => 'Mei',
            6  => 'Juni',
            7  => 'Juli',
            8  => 'Agustus',
            9  => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];
    }
}

if (! function_exists('sipeta_month_name')) {
    function sipeta_month_name(int $month): string
    {
        $months = sipeta_months();

        return $months[$month] ?? 'Januari';
    }
}

if (! function_exists('safe_external_url')) {
    /**
     * Allow only http:// or https:// URLs; return null for javascript:, data:, or invalid URLs.
     */
    function safe_external_url(?string $url): ?string
    {
        if ($url === null) {
            return null;
        }

        $trimmed = trim($url);
        if ($trimmed === '') {
            return null;
        }

        if (filter_var($trimmed, FILTER_VALIDATE_URL) === false) {
            return null;
        }

        $scheme = strtolower((string) parse_url($trimmed, PHP_URL_SCHEME));
        if (! in_array($scheme, ['http', 'https'], true)) {
            return null;
        }

        return $trimmed;
    }
}

if (! function_exists('is_valid_external_url')) {
    function is_valid_external_url(?string $url): bool
    {
        return safe_external_url($url) !== null;
    }
}

if (! function_exists('parse_id_number')) {
    /**
     * Safely parse numeric strings formatted with commas or Indonesian thousand separators into float.
     */
    function parse_id_number(mixed $value): float
    {
        if ($value === null || $value === '') {
            return 0.0;
        }
        if (is_int($value) || is_float($value)) {
            return (float) $value;
        }

        $str = trim((string) $value);
        $str = str_replace(['Rp', 'rp', ' ', '%'], '', $str);

        if ($str === '' || $str === '-') {
            return 0.0;
        }

        // Format like 7,395,273,000.00 (comma thousands, dot decimal)
        if (str_contains($str, ',') && str_contains($str, '.')) {
            if (strrpos($str, '.') > strrpos($str, ',')) {
                $str = str_replace(',', '', $str);
            } else {
                // Format like 7.395.273.000,00 (dot thousands, comma decimal)
                $str = str_replace('.', '', $str);
                $str = str_replace(',', '.', $str);
            }
        } elseif (str_contains($str, ',')) {
            // If comma has 3 digits after it and multiple commas or >2 decimal digits, treat as thousand separator
            $parts = explode(',', $str);
            if (count($parts) > 2 || strlen(end($parts)) === 3) {
                $str = str_replace(',', '', $str);
            } else {
                $str = str_replace(',', '.', $str);
            }
        }

        return is_numeric($str) ? (float) $str : 0.0;
    }
}

if (! function_exists('format_rupiah')) {
    function format_rupiah(mixed $value, int $decimals = 2): string
    {
        $num = parse_id_number($value);

        return number_format($num, $decimals, ',', '.');
    }
}

if (! function_exists('sanitize_spreadsheet_cell')) {
    /**
     * Strip control chars and prevent spreadsheet formula injection (=, +, -, @, tab, CR).
     */
    function sanitize_spreadsheet_cell(mixed $value, bool $allowLeadingMinus = false): string
    {
        $str = trim((string) ($value ?? ''));
        if ($str === '') {
            return '';
        }

        // Remove ASCII control characters except space
        $str = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $str) ?? $str;

        $dangerous = $allowLeadingMinus ? ['=', '+', '@', "\t", "\r"] : ['=', '+', '-', '@', "\t", "\r"];
        if ($str !== '' && in_array($str[0], $dangerous, true)) {
            if (! ($allowLeadingMinus && is_numeric(str_replace(',', '', $str)))) {
                $str = ltrim($str, "=+@\t\r-");
            }
        }

        return trim($str);
    }
}

if (! function_exists('sipeta_resolve_role')) {
    /**
     * Map existing production jabatan IDs to canonical RBAC roles.
     * Production users: id_jabatan 5 (Sekretaris) & 12 (Kasubbag PTIP) are monitoring;
     * id_jabatan 1 (Subbagian Umum dan Keuangan / level 0) are administrators.
     */
    function sipeta_resolve_role(int $jabatanId, int $jabatanLevel = 0): string
    {
        if (in_array($jabatanId, [5, 12], true)) {
            return 'monitor';
        }

        return $jabatanLevel === 0 ? 'admin' : 'admin';
    }
}

if (! function_exists('sipeta_problem_response')) {
    /**
     * Build a consistent RFC 9457 Problem Details JSON response.
     *
     * @param array<string, mixed> $errors
     */
    function sipeta_problem_response(
        ResponseInterface $response,
        int $status,
        string $title,
        string $detail,
        string $slug,
        string $instance,
        array $errors = [],
    ): ResponseInterface {
        $traceId = bin2hex(random_bytes(8));
        $payload = [
            'type'     => rtrim(base_url('api/docs#error-' . $slug), '/'),
            'title'    => $title,
            'status'   => $status,
            'detail'   => $detail,
            'instance' => $instance,
            'trace_id' => $traceId,
        ];

        if ($errors !== []) {
            $payload['errors'] = $errors;
        }

        return $response
            ->setStatusCode($status)
            ->setHeader('Content-Type', 'application/problem+json; charset=UTF-8')
            ->setHeader('X-Request-Id', $traceId)
            ->setBody((string) json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    }
}
