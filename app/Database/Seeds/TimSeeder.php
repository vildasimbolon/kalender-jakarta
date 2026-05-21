<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TimSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['nama' => 'Kepala', 'aktif' => 1],
            ['nama' => 'Bagian Umum', 'aktif' => 1],
            ['nama' => 'SIS', 'aktif' => 1],
            ['nama' => 'Metodologi', 'aktif' => 1],
            ['nama' => 'Statistik Sosial', 'aktif' => 1],
            ['nama' => 'Statistik Produksi', 'aktif' => 1],
            ['nama' => 'Statistik Distribusi', 'aktif' => 1],
            ['nama' => 'Neraca Wilayah dan Analisis Statistik', 'aktif' => 1],
            ['nama' => 'IPDS', 'aktif' => 1],
            ['nama' => 'Keuangan dan BMN', 'aktif' => 1],
            ['nama' => 'Reformasi Birokrasi dan Manajemen Perubahan', 'aktif' => 1],
            ['nama' => 'Sensus, Data Register dan Kerjasama Lembaga', 'aktif' => 1],
            ['nama' => 'Statistik Kesejahteraan Rakyat dan DTSEN', 'aktif' => 1],
        ];

        // Kosongkan tabel dulu agar tidak duplikat (opsional)
        $this->db->table('ref_tim')->truncate();
        
        $this->db->table('ref_tim')->insertBatch($data);
    }
}
