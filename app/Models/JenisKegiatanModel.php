<?php

namespace App\Models;

use CodeIgniter\Model;

class JenisKegiatanModel extends Model
{
    protected $table            = 'ref_jenis_kegiatan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['kode', 'nama', 'warna', 'aktif'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getActive(): array
    {
        return $this->where('aktif', 1)->findAll();
    }

    public function getColorByKode(string $kode): ?string
    {
        $result = $this->where('kode', $kode)->first();
        return $result ? $result['warna'] : null;
    }
}
