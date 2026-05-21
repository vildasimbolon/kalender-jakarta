<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRefTimTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
            ],
            'aktif' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('ref_tim');

        // Seed data awal
        $now = date('Y-m-d H:i:s');
        $this->db->table('ref_tim')->insertBatch([
            ['nama' => 'Kepala',                                             'aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Bagian Umum',                                        'aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Keuangan dan BMN',                                   'aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Reformasi Birokrasi dan Manajemen Perubahan',        'aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Sensus, Data Register dan Kerjasama Lembaga',        'aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Statistik Sosial',                                   'aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Statistik Kesejahteraan Rakyat dan DTSEN',           'aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Statistik Harga dan Distribusi',                     'aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Statistik Jasa',                                     'aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Statistik Industri',                                 'aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Sumber Daya Hayati',                                 'aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Sumber Daya Mineral dan Konstruksi',                 'aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Neraca Wilayah',                                     'aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Analisis Statistik dan Neraca Satelit',              'aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Sistem Informasi Statistik dan Dukungan IT',         'aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Evaluasi Penyelenggaraan Statistik dan Sumber Data Baru', 'aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Metodologi Statistik dan Sains Data',                'aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Diseminasi dan Pemberdayaan Statistik',              'aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('ref_tim');
    }
}
