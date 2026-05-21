<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRefJenisKegiatanTable extends Migration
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
            'kode' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'unique'     => true,
            ],
            'nama' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'warna' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
                'default'    => '#0d6efd',
            ],
            'tampilkan_ruangan' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
                'comment'    => '1 = tampilkan pilihan ruangan',
            ],
            'tampilkan_host' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
                'comment'    => '1 = tampilkan pilihan host zoom',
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
        $this->forge->createTable('ref_jenis_kegiatan');

        // Seed data awal
        $this->db->table('ref_jenis_kegiatan')->insertBatch([
            ['kode' => 'online',     'nama' => 'Rapat Online',  'warna' => '#198754', 'tampilkan_ruangan' => 0, 'tampilkan_host' => 1, 'aktif' => 1, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['kode' => 'offline',    'nama' => 'Rapat Offline', 'warna' => '#0d6efd', 'tampilkan_ruangan' => 1, 'tampilkan_host' => 0, 'aktif' => 1, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['kode' => 'hybrid',     'nama' => 'Rapat Hybrid',  'warna' => '#ffc107', 'tampilkan_ruangan' => 1, 'tampilkan_host' => 1, 'aktif' => 1, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['kode' => 'perjalanan', 'nama' => 'Perjalanan',    'warna' => '#dc3545', 'tampilkan_ruangan' => 0, 'tampilkan_host' => 0, 'aktif' => 1, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('ref_jenis_kegiatan');
    }
}
