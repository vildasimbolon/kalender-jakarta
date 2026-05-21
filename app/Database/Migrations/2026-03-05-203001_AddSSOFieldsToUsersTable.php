<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSSOFieldsToUsersTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'sso_id' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
                'after'      => 'id',
                'unique'     => true,
            ],
            'nip' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true,
                'after'      => 'nama',
            ],
            'nip_baru' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true,
                'after'      => 'nip',
            ],
            'kode_organisasi' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true,
                'after'      => 'nip_baru',
            ],
            'kode_provinsi' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
                'null'       => true,
                'after'      => 'kode_organisasi',
            ],
            'kode_kabupaten' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
                'null'       => true,
                'after'      => 'kode_provinsi',
            ],
            'alamat_kantor' => [
                'type'       => 'TEXT',
                'null'       => true,
                'after'      => 'kode_kabupaten',
            ],
            'provinsi' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
                'after'      => 'alamat_kantor',
            ],
            'kabupaten' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
                'after'      => 'provinsi',
            ],
            'golongan' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true,
                'after'      => 'kabupaten',
            ],
            'jabatan' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
                'after'      => 'golongan',
            ],
            'eselon' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true,
                'after'      => 'jabatan',
            ],
            'avatar' => [
                'type'       => 'VARCHAR',
                'constraint' => '500',
                'null'       => true,
                'after'      => 'eselon',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', [
            'sso_id',
            'nip',
            'nip_baru',
            'kode_organisasi',
            'kode_provinsi',
            'kode_kabupaten',
            'alamat_kantor',
            'provinsi',
            'kabupaten',
            'golongan',
            'jabatan',
            'eselon',
            'avatar',
        ]);
    }
}