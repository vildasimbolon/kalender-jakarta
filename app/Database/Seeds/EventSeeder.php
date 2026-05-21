<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run()
    {
        $bulan = date('Y-m');
        $now   = date('Y-m-d H:i:s');

        $data = [
            [
                'nama_rapat'     => 'Rapat Koordinasi Bulanan',
                'tim'            => 'Kepala',
                'ruangan'        => 'Ruang Vicon',
                'host_id'        => 0,
                'kepala'         => 1,
                'jenis_kegiatan' => 'Rapat Offline',
                'start'          => $bulan . '-05 09:00:00',
                'end'            => $bulan . '-05 11:00:00',
                'color'          => '#0d6efd',
                'created_by'     => 1, // Admin
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'nama_rapat'     => 'Rapat Online Tim SIS',
                'tim'            => 'SIS',
                'ruangan'        => '',
                'host_id'        => 1, // BPSDKI 31
                'kepala'         => 1,
                'jenis_kegiatan' => 'Rapat Online',
                'start'          => $bulan . '-08 13:00:00',
                'end'            => $bulan . '-08 14:30:00',
                'color'          => '#198754',
                'created_by'     => 2, // Budi
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'nama_rapat'     => 'Rapat Hybrid Metodologi',
                'tim'            => 'Metodologi',
                'ruangan'        => 'Ruang Rapat Lantai 3',
                'host_id'        => 2, // Kasie IPD
                'kepala'         => 0,
                'jenis_kegiatan' => 'Rapat Hybrid',
                'start'          => $bulan . '-12 10:00:00',
                'end'            => $bulan . '-12 12:00:00',
                'color'          => '#ffc107',
                'created_by'     => 2, // Budi
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'nama_rapat'     => 'Perjalanan Dinas Jakarta',
                'tim'            => 'Bagian Umum',
                'ruangan'        => '',
                'host_id'        => 0,
                'kepala'         => 0,
                'jenis_kegiatan' => 'Perjalanan',
                'start'          => $bulan . '-15 07:00:00',
                'end'            => $bulan . '-17 20:00:00',
                'color'          => '#dc3545',
                'created_by'     => 1, // Admin
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'nama_rapat'     => 'Rapat Evaluasi Kinerja',
                'tim'            => 'Kepala',
                'ruangan'        => 'Aula Lantai 4',
                'host_id'        => 0,
                'kepala'         => 1,
                'jenis_kegiatan' => 'Rapat Offline',
                'start'          => $bulan . '-20 09:00:00',
                'end'            => $bulan . '-20 12:00:00',
                'color'          => '#0d6efd',
                'created_by'     => 1, // Admin
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'nama_rapat'     => 'Rapat Online Bagian Umum',
                'tim'            => 'Bagian Umum',
                'ruangan'        => '',
                'host_id'        => 3, // Kasie Jarkom
                'kepala'         => 0,
                'jenis_kegiatan' => 'Rapat Online',
                'start'          => $bulan . '-22 14:00:00',
                'end'            => $bulan . '-22 15:00:00',
                'color'          => '#198754',
                'created_by'     => 2, // Budi
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'nama_rapat'     => 'Rapat Hybrid SIS & Metodologi',
                'tim'            => 'SIS',
                'ruangan'        => 'Ruang Rapat PST',
                'host_id'        => 4, // Kasie DLS
                'kepala'         => 1,
                'jenis_kegiatan' => 'Rapat Hybrid',
                'start'          => $bulan . '-25 10:00:00',
                'end'            => $bulan . '-25 12:00:00',
                'color'          => '#ffc107',
                'created_by'     => 2, // Budi
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'nama_rapat'     => 'Perjalanan Dinas Bandung',
                'tim'            => 'Metodologi',
                'ruangan'        => '',
                'host_id'        => 0,
                'kepala'         => 0,
                'jenis_kegiatan' => 'Perjalanan',
                'start'          => $bulan . '-27 08:00:00',
                'end'            => $bulan . '-28 18:00:00',
                'color'          => '#dc3545',
                'created_by'     => 2, // Budi
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
        ];

        $this->db->table('events')->insertBatch($data);
        echo "EventSeeder: " . count($data) . " data berhasil dimasukkan.\n";
    }
}
