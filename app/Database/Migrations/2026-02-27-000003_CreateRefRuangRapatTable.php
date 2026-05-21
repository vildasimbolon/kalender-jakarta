<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRefRuangRapatTable extends Migration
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
            'kapasitas' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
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
        $this->forge->createTable('ref_ruang_rapat');

        // Seed data awal
        $now = date('Y-m-d H:i:s');
        $this->db->table('ref_ruang_rapat')->insertBatch([
            ['nama' => 'Ruang Vicon',          'kapasitas' => 20,  'aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Ruang Rapat Lantai 2', 'kapasitas' => 30,  'aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Ruang Rapat Lantai 3', 'kapasitas' => 30,  'aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Ruang Agro',           'kapasitas' => 15,  'aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Aula Lantai 4',        'kapasitas' => 100, 'aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Ruang Rapat PST',      'kapasitas' => 20,  'aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('ref_ruang_rapat');
    }
}
