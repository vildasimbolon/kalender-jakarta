<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEventsTable extends Migration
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
            'nama_rapat' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'tim' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => false,
            ],
            'ruangan' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => false,
                'default'    => '',
            ],
            'jenis_kegiatan' => [
                'type'       => 'ENUM',
                'constraint' => ['Rapat Online', 'Rapat Offline', 'Rapat Hybrid', 'Perjalanan'],
                'default'    => 'Rapat Offline',
            ],
            'start' => [
                'type' => 'DATETIME',
            ],
            'end' => [
                'type' => 'DATETIME',
            ],
            'color' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
                'default'    => '#0d6efd',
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
        $this->forge->createTable('events');
    }

    public function down()
    {
        $this->forge->dropTable('events');
    }
}
