<?php

namespace App\Services;

use CodeIgniter\Database\BaseConnection;

/**
 * Pure-PHP MySQL/MariaDB SQL dump generator (works on shared hosting cPanel
 * without exec()/mysqldump/terminal access, and supports local SQLite preview too).
 */
class DatabaseBackupService
{
    private BaseConnection $db;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? \Config\Database::connect();
    }

    /**
     * Collect live database summary and per-table row counts for the admin backup screen.
     *
     * @return array{
     *     driver: string,
     *     database: string,
     *     table_count: int,
     *     total_rows: int,
     *     tables: list<array{name: string, rows: int}>
     * }
     */
    public function getDatabaseSummary(): array
    {
        $driver = (string) $this->db->DBDriver;
        $dbName = (string) $this->db->getDatabase();
        if (str_contains($dbName, DIRECTORY_SEPARATOR) || str_contains($dbName, '/')) {
            $dbName = basename($dbName);
        }

        $tables    = [];
        $totalRows = 0;

        foreach ($this->listBaseTables() as $table) {
            $count = (int) $this->db->table($table)->countAllResults();
            $tables[] = [
                'name' => $table,
                'rows' => $count,
            ];
            $totalRows += $count;
        }

        return [
            'driver'      => $driver,
            'database'    => $dbName !== '' ? $dbName : 'sipeta',
            'table_count' => count($tables),
            'total_rows'  => $totalRows,
            'tables'      => $tables,
        ];
    }

    /**
     * Generate a complete, phpMyAdmin/MySQL-importable SQL dump (structure + data).
     */
    public function generateMysqlDump(): string
    {
        $driver   = (string) $this->db->DBDriver;
        $isSqlite = stripos($driver, 'sqlite') !== false;
        $dbName   = basename((string) $this->db->getDatabase());
        $now      = date('Y-m-d H:i:s');

        $out = [];
        $out[] = '-- ==========================================================================';
        $out[] = '-- SIPETA Pengadilan Agama Gorontalo - MySQL Database Backup';
        $out[] = '-- Database   : ' . ($dbName !== '' ? $dbName : 'sipeta');
        $out[] = '-- Driver     : ' . $driver;
        $out[] = '-- Generated  : ' . $now . ' (Asia/Makassar)';
        $out[] = '-- ==========================================================================';
        $out[] = '';
        $out[] = 'SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";';
        $out[] = 'START TRANSACTION;';
        $out[] = 'SET time_zone = "+00:00";';
        $out[] = 'SET NAMES utf8mb4;';
        $out[] = 'SET FOREIGN_KEY_CHECKS = 0;';
        $out[] = '';

        $tables = $this->listBaseTables();
        foreach ($tables as $table) {
            $safeTable = $this->quoteIdentifier($table);

            $out[] = '-- --------------------------------------------------------------------------';
            $out[] = "-- Struktur tabel {$safeTable}";
            $out[] = '-- --------------------------------------------------------------------------';
            $out[] = "DROP TABLE IF EXISTS {$safeTable};";
            $out[] = $this->buildCreateTableSql($table, $isSqlite);
            $out[] = '';

            $insertBlocks = $this->buildInsertStatements($table);
            if ($insertBlocks !== []) {
                $out[] = "-- Data untuk tabel {$safeTable}";
                foreach ($insertBlocks as $stmt) {
                    $out[] = $stmt;
                }
                $out[] = '';
            }
        }

        $out[] = 'SET FOREIGN_KEY_CHECKS = 1;';
        $out[] = 'COMMIT;';
        $out[] = '';

        return implode("\n", $out);
    }

    /**
     * @return list<string>
     */
    private function listBaseTables(): array
    {
        $driver = (string) $this->db->DBDriver;
        if (stripos($driver, 'sqlite') !== false) {
            $rows = $this->db->query(
                "SELECT name FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%' ORDER BY name ASC"
            )->getResultArray();

            return array_values(array_map(static fn (array $r): string => (string) $r['name'], $rows));
        }

        // MySQL / MariaDB
        $rows = $this->db->query("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'")->getResultArray();
        $names = [];
        foreach ($rows as $row) {
            $vals = array_values($row);
            if (isset($vals[0]) && is_string($vals[0]) && $vals[0] !== '') {
                $names[] = $vals[0];
            }
        }
        sort($names);

        return $names;
    }

    private function buildCreateTableSql(string $table, bool $isSqlite): string
    {
        $safeTable = $this->quoteIdentifier($table);

        if (! $isSqlite) {
            $row = $this->db->query("SHOW CREATE TABLE {$safeTable}")->getRowArray();
            if (is_array($row)) {
                $ddl = (string) ($row['Create Table'] ?? array_values($row)[1] ?? '');
                if ($ddl !== '') {
                    return rtrim($ddl, "; \t\n\r") . ';';
                }
            }
        }

        // SQLite fallback converted into clean MySQL-importable DDL
        $meta = $this->db->query(
            'SELECT sql FROM sqlite_master WHERE type = ? AND name = ? LIMIT 1',
            ['table', $table]
        )->getRowArray();

        $sqliteDdl = (string) ($meta['sql'] ?? '');
        if ($sqliteDdl === '') {
            return "CREATE TABLE {$safeTable} (`id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
        }

        // Convert SQLite double-quoted identifiers and AUTOINCREMENT to MySQL syntax
        $ddl = str_replace('"', '`', $sqliteDdl);
        $ddl = (string) preg_replace('/\bINTEGER\s+PRIMARY\s+KEY\s+AUTOINCREMENT\b/i', 'INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY', $ddl);
        $ddl = (string) preg_replace('/\bINTEGER\b/i', 'INT', $ddl);
        $ddl = (string) preg_replace('/\bAUTOINCREMENT\b/i', 'AUTO_INCREMENT', $ddl);
        $ddl = rtrim($ddl, "; \t\n\r");

        if (stripos($ddl, 'ENGINE=') === false) {
            $ddl .= ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';
        }

        return $ddl . ';';
    }

    /**
     * Stream rows in 250-row batches into multi-row INSERT statements.
     *
     * @return list<string>
     */
    private function buildInsertStatements(string $table): array
    {
        $safeTable  = $this->quoteIdentifier($table);
        $chunkSize  = 250;
        $offset     = 0;
        $statements = [];

        while (true) {
            $rows = $this->db->table($table)
                ->limit($chunkSize, $offset)
                ->get()
                ->getResultArray();

            if ($rows === []) {
                break;
            }

            $columns    = array_keys($rows[0]);
            $colSql     = implode(', ', array_map(fn (string $c): string => $this->quoteIdentifier($c), $columns));
            $valueTuples = [];

            foreach ($rows as $row) {
                $escaped = [];
                foreach ($columns as $col) {
                    $escaped[] = $this->formatSqlValue($row[$col] ?? null);
                }
                $valueTuples[] = '(' . implode(', ', $escaped) . ')';
            }

            $statements[] = "INSERT INTO {$safeTable} ({$colSql}) VALUES\n" . implode(",\n", $valueTuples) . ';';

            if (count($rows) < $chunkSize) {
                break;
            }
            $offset += $chunkSize;
        }

        return $statements;
    }

    private function quoteIdentifier(string $identifier): string
    {
        return '`' . str_replace('`', '``', $identifier) . '`';
    }

    private function formatSqlValue(mixed $value): string
    {
        if ($value === null) {
            return 'NULL';
        }
        if (is_bool($value)) {
            return $value ? '1' : '0';
        }
        if (is_int($value) || is_float($value)) {
            return (string) $value;
        }

        $str = (string) $value;
        $escaped = str_replace(
            ['\\', "\0", "\n", "\r", "'", '"', "\x1a"],
            ['\\\\', '\\0', '\\n', '\\r', "\\'", '\\"', '\\Z'],
            $str
        );

        return "'" . $escaped . "'";
    }
}

