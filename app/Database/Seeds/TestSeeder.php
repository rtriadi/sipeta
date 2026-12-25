<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Seeds representative lookup tables and sample users/reports for local dev and automated testing.
 */
class TestSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('jabatan')->insertBatch([
            ['id' => 1, 'nama' => 'Subbagian Umum dan Keuangan', 'level' => 0, 'kode' => '', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'nama' => 'Sekretaris', 'level' => 2, 'kode' => '', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 12, 'nama' => 'Kepala Subbagian Perencanaan, TI dan Pelaporan', 'level' => 3, 'kode' => 'Sekretaris', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $this->db->table('pangkat_gol')->insertBatch([
            ['id' => 1, 'nama' => 'Penata Muda / III a', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'nama' => 'Pembina / IV a', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $this->db->table('pengguna')->insertBatch([
            [
                'id'             => 1,
                'nip'            => '199001012020011001',
                'nama'           => 'Administrator SIPETA',
                'id_jabatan'     => 1,
                'id_pangkat_gol' => 1,
                'username'       => 'admin',
                'password'       => password_hash('AdminPass123!', PASSWORD_BCRYPT),
                'foto'           => 'default.png',
                'status'         => '1',
                'keterangan'     => 'Akun admin uji',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'id'             => 2,
                'nip'            => '198501012015011002',
                'nama'           => 'Sekretaris Monitoring',
                'id_jabatan'     => 5,
                'id_pangkat_gol' => 2,
                'username'       => 'monitor',
                'password'       => sha1('LegacyPass123!'), // Tests lazy SHA-1 -> password_hash migration
                'foto'           => 'default.png',
                'status'         => '1',
                'keterangan'     => 'Akun monitoring uji',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'id'             => 3,
                'nip'            => '198801012018011003',
                'nama'           => 'Akun Nonaktif',
                'id_jabatan'     => 1,
                'id_pangkat_gol' => 1,
                'username'       => 'inactive',
                'password'       => password_hash('Inactive123!', PASSWORD_BCRYPT),
                'foto'           => 'default.png',
                'status'         => '0',
                'keterangan'     => 'Nonaktif',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
        ]);
    }
}
