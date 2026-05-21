<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsersTable extends Migration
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
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
                'unique'     => true,
            ],
            'password' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'role' => [
                'type'       => 'ENUM',
                'constraint' => ['admin', 'user'],
                'default'    => 'user',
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
        $this->forge->createTable('users');

        // Seed dummy accounts
        $now = date('Y-m-d H:i:s');
        $this->db->table('users')->insertBatch([
            [
                'nama'       => 'Administrator',
                'email'      => 'admin@bps.go.id',
                'password'   => password_hash('admin123', PASSWORD_BCRYPT),
                'role'       => 'admin',
                'aktif'      => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama'       => 'Budi Santoso',
                'email'      => 'budi@bps.go.id',
                'password'   => password_hash('password123', PASSWORD_BCRYPT),
                'role'       => 'user',
                'aktif'      => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama'       => 'Dewi Rahayu',
                'email'      => 'dewi@bps.go.id',
                'password'   => password_hash('password123', PASSWORD_BCRYPT),
                'role'       => 'user',
                'aktif'      => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama'       => 'Agus Pratama',
                'email'      => 'agus@bps.go.id',
                'password'   => password_hash('password123', PASSWORD_BCRYPT),
                'role'       => 'user',
                'aktif'      => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('users');
    }
}
