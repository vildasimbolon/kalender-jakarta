<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nama', 'email', 'password', 'role', 'aktif',
        'sso_id', 'nip', 'nip_baru', 'kode_organisasi',
        'kode_provinsi', 'kode_kabupaten', 'alamat_kantor',
        'provinsi', 'kabupaten', 'golongan', 'jabatan',
        'eselon', 'avatar'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Cari user berdasarkan email (untuk login)
     */
    public function findByEmail(string $email): ?array
    {
        return $this->where('email', $email)->where('aktif', 1)->first();
    }
}
