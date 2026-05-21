<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table            = 'events';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nama_rapat',
        'tim',
        'ruangan',
        'host_id',
        'kepala',
        'rekam',
        'created_by',
        'jenis_kegiatan',
        'start',
        'end',
        'color',
        'zoom_meeting_id',
        'zoom_password',
        'join_url',
        'auto_record_setting',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'nama_rapat'     => 'required|min_length[3]|max_length[255]',
        'jenis_kegiatan' => 'required|in_list[Rapat Online,Rapat Offline,Rapat Hybrid,Perjalanan]',
        'start'          => 'required',
        'end'            => 'required',
    ];

    protected $validationMessages = [
        'nama_rapat' => [
            'required'   => 'Nama rapat wajib diisi.',
            'min_length' => 'Nama rapat minimal 3 karakter.',
        ],
        'jenis_kegiatan' => [
            'required' => 'Jenis kegiatan wajib dipilih.',
            'in_list'  => 'Jenis kegiatan tidak valid.',
        ],
        'start' => [
            'required' => 'Waktu mulai wajib diisi.',
        ],
        'end' => [
            'required' => 'Waktu selesai wajib diisi.',
        ],
    ];

    protected $skipValidation = false;

    /**
     * Ambil semua event untuk FullCalendar (format JSON)
     */
    public function getEventsForCalendar(array $filters = []): array
    {
        $builder = $this->db->table($this->table . ' e');
        $builder->select('e.id, e.nama_rapat, e.tim, e.ruangan, e.jenis_kegiatan, e.start, e.end, e.color, e.kepala, e.rekam, e.host_id, e.created_by, e.zoom_meeting_id, e.zoom_password, e.join_url, z.email as host_email, z.nama as host_nama, u.nama as creator_nama, u.email as creator_email');
        $builder->join('ref_zoom z', 'z.id = e.host_id', 'left');
        $builder->join('users u', 'u.id = e.created_by', 'left');

        if ($filters['jenis_kegiatan'] !== null) {
            if (empty($filters['jenis_kegiatan']) || in_array('__NONE__', $filters['jenis_kegiatan'])) {
                $builder->where('1=0');
            } else {
                $builder->whereIn('e.jenis_kegiatan', $filters['jenis_kegiatan']);
            }
        }

        if ($filters['tim'] !== null) {
            if (empty($filters['tim']) || in_array('__NONE__', $filters['tim'])) {
                $builder->where('1=0');
            } else {
                // Special handling: if "Kepala" is selected, show all events with kepala = 1
                // in addition to events matching the selected teams
                if (in_array('Kepala', $filters['tim'])) {
                    $builder->groupStart()
                        ->whereIn('e.tim', $filters['tim'])
                        ->orGroupStart()
                            ->where('e.kepala', 1)
                        ->groupEnd()
                    ->groupEnd();
                } else {
                    $builder->whereIn('e.tim', $filters['tim']);
                }
            }
        }

        if ($filters['ruangan'] !== null) {
            if (empty($filters['ruangan']) || in_array('__NONE__', $filters['ruangan'])) {
                $builder->where('1=0');
            } else {
                $builder->whereIn('e.ruangan', $filters['ruangan']);
            }
        }

        $events = $builder->get()->getResultArray();

        $result = [];
        foreach ($events as $event) {
            $result[] = [
                'id'              => $event['id'],
                'title'           => $event['nama_rapat'] . ($event['ruangan'] ? ' (' . $event['ruangan'] . ')' : ''),
                'start'           => $event['start'],
                'end'             => $event['end'],
                'backgroundColor' => $event['color'],
                'borderColor'     => $event['color'],
                'extendedProps'   => [
                    'tim'            => $event['tim'],
                    'ruangan'        => $event['ruangan'],
                    'jenis_kegiatan' => $event['jenis_kegiatan'],
                    'nama_rapat'     => $event['nama_rapat'],
                    'kepala'         => (bool) $event['kepala'],
                    'rekam'          => (bool) $event['rekam'],
                    'host_email'      => $event['host_email'],
                    'host_nama'       => $event['host_nama'],
                    'zoom_meeting_id' => $event['zoom_meeting_id'],
                    'zoom_password'   => $event['zoom_password'],
                    'join_url'        => $event['join_url'],
                    'created_by'      => $event['created_by'],
                    'creator_nama'    => $event['creator_nama'],
                    'creator_email'   => $event['creator_email'],
                ],
            ];
        }

        return $result;
    }

    /**
     * Hitung statistik event bulan ini
     */
    public function getStatistikBulanIni(): array
    {
        $bulan = date('m');
        $tahun = date('Y');

        $builder = $this->db->table($this->table);
        $builder->select('jenis_kegiatan, COUNT(*) as total')
                ->where('MONTH(start)', $bulan)
                ->where('YEAR(start)', $tahun)
                ->groupBy('jenis_kegiatan');

        $rows = $builder->get()->getResultArray();

        $stats = [
            'Rapat Offline' => 0,
            'Rapat Online'  => 0,
            'Rapat Hybrid'  => 0,
            'Perjalanan'    => 0,
        ];

        foreach ($rows as $row) {
            if (isset($stats[$row['jenis_kegiatan']])) {
                $stats[$row['jenis_kegiatan']] = (int) $row['total'];
            }
        }

        return $stats;
    }

    /**
     * Cek apakah ruangan sudah digunakan pada rentang waktu tertentu.
     * Mengembalikan nama acara yang bentrok, atau null jika aman.
     */
    public function isRuanganTaken(string $ruangan, string $start, string $end, ?int $excludeId = null): ?array
    {
        if (!$ruangan) return null;

        $builder = $this->db->table($this->table);
        $builder->where('ruangan', $ruangan)
                ->where('ruangan IS NOT NULL')
                ->where("ruangan != ''")
                ->groupStart()
                    // Overlap: start baru < end existing AND end baru > start existing
                    ->where('start <', $end)
                    ->where('end >', $start)
                ->groupEnd();

        if ($excludeId) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->get()->getRowArray() ?: null;
    }

    /**
     * Cek apakah host zoom sudah digunakan pada rentang waktu tertentu.
     */
    public function isHostTaken(int $hostId, string $start, string $end, ?int $excludeId = null): ?array
    {
        $builder = $this->db->table($this->table);
        $builder->where('host_id', $hostId)
                ->where('host_id IS NOT NULL')
                ->groupStart()
                    ->where('start <', $end)
                    ->where('end >', $start)
                ->groupEnd();

        if ($excludeId) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->get()->getRowArray() ?: null;
    }

    /**
     * Daftar rapat (semua jenis kecuali Perjalanan), untuk halaman tabel
     */
    public function getDaftarRapat(array $filters = []): array
    {
        $builder = $this->db->table($this->table . ' e')
            ->select('e.id, e.nama_rapat, e.jenis_kegiatan, e.tim, e.ruangan, e.start, e.end, e.kepala, e.rekam, e.color, e.zoom_meeting_id, e.zoom_password, e.join_url, z.email as host_email, z.nama as host_nama, u.nama as creator_nama')
            ->join('ref_zoom z', 'z.id = e.host_id', 'left')
            ->join('users u', 'u.id = e.created_by', 'left')
            ->whereIn('e.jenis_kegiatan', ['Rapat Online', 'Rapat Offline', 'Rapat Hybrid']);

        if (!empty($filters['jenis_kegiatan'])) {
            $builder->where('e.jenis_kegiatan', $filters['jenis_kegiatan']);
        }
        if (!empty($filters['tim'])) {
            // Special handling: if "Kepala" or "kepala" is selected, show all events with kepala = 1
            // in addition to events matching the selected team
            if ($filters['tim'] === 'Kepala' || $filters['tim'] === 'kepala') {
                $builder->groupStart()
                    ->where('e.tim', $filters['tim'])
                    ->orGroupStart()
                        ->where('e.kepala', 1)
                    ->groupEnd()
                ->groupEnd();
            } else {
                $builder->where('e.tim', $filters['tim']);
            }
        }
        if (!empty($filters['ruangan'])) {
            $builder->where('e.ruangan', $filters['ruangan']);
        }
        if (!empty($filters['host_id'])) {
            $builder->where('e.host_id', $filters['host_id']);
        }

        return $builder->orderBy('e.start', 'DESC')
            ->get()->getResultArray();
    }

    /**
     * Daftar perjalanan, untuk halaman tabel
     */
    public function getDaftarPerjalanan(): array
    {
        return $this->db->table($this->table . ' e')
            ->select('e.id, e.nama_rapat, e.tim, e.start, e.end, e.kepala, e.color, u.nama as creator_nama')
            ->join('users u', 'u.id = e.created_by', 'left')
            ->where('e.jenis_kegiatan', 'Perjalanan')
            ->orderBy('e.start', 'DESC')
            ->get()->getResultArray();
    }
    /**
     * Ambil semua transaksi penggunaan resource (ruangan/zoom) pada tanggal tertentu
     */
    public function getResourceSchedule(string $date): array
    {
        $builder = $this->db->table($this->table . ' e');
        $builder->select('e.*, z.email as host_email, z.nama as host_nama, u.nama as creator_nama');
        $builder->join('ref_zoom z', 'z.id = e.host_id', 'left');
        $builder->join('users u', 'u.id = e.created_by', 'left');

        // Cari yang overlap dengan tanggal tersebut
        $builder->where('DATE(e.start) <=', $date)
                ->where('DATE(e.end) >=', $date)
                ->orderBy('e.start', 'ASC');

        return $builder->get()->getResultArray();
    }
}
