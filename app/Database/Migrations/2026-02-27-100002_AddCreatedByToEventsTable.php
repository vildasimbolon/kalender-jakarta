<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCreatedByToEventsTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('events', [
            'created_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'rekam',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('events', 'created_by');
    }
}
