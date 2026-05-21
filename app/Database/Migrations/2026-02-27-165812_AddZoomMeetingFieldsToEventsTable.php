<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddZoomMeetingFieldsToEventsTable extends Migration
{
    public function up()
    {
        $fields = [
            'zoom_meeting_id' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
                'after'      => 'rekam',
            ],
            'zoom_password' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
                'after'      => 'zoom_meeting_id',
            ],
            'join_url' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'zoom_password',
            ],
            'auto_record_setting' => [
                'type'       => 'ENUM',
                'constraint' => ['none', 'cloud', 'local'],
                'default'    => 'none',
                'after'      => 'join_url',
            ],
        ];

        $this->forge->addColumn('events', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('events', ['zoom_meeting_id', 'zoom_password', 'join_url', 'auto_record_setting']);
    }
}
