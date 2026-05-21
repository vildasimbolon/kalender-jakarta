<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRefZoomTable extends Migration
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
                'null'       => true,
            ],
            'email' => [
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
        $this->forge->createTable('ref_zoom');

        // Seed data awal
        $now = date('Y-m-d H:i:s');
        $this->db->table('ref_zoom')->insertBatch([
            ['nama' => 'Kasie IPD',    'email' => 'kasieipd3100@bps.go.id',     'aktif' => 1, 'created_at' => $now, 'updated_at' => $now]
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('ref_zoom');
    }
}
