<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MakeHostIdNullable extends Migration
{
    public function up()
    {
        // Modify host_id column to allow NULL and remove default value
        $this->forge->modifyColumn('events', [
            'host_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'ruangan',
            ],
        ]);
    }

    public function down()
    {
        // Revert to NOT NULL with default 0
        $this->forge->modifyColumn('events', [
            'host_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
                'default'    => 0,
                'after'      => 'ruangan',
            ],
        ]);
    }
}