<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        
        // Check if admin user exists
        $adminUser = $this->db->table('users')->where('email', 'admin@bps.go.id')->get()->getRow();
        
        if ($adminUser) {
            // Update existing admin user
            $this->db->table('users')
                ->where('email', 'admin@bps.go.id')
                ->update([
                    'password'   => password_hash('KalenderJakarta2026', PASSWORD_BCRYPT),
                    'updated_at' => $now,
                ]);
        } else {
            // Create new admin user
            $this->db->table('users')->insert([
                'nama'       => 'Administrator',
                'email'      => 'admin@bps.go.id',
                'password'   => password_hash('KalenderJakarta2026', PASSWORD_BCRYPT),
                'role'       => 'admin',
                'aktif'      => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}