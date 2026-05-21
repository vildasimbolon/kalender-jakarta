<?php

namespace App\Controllers;

use App\Models\EventModel;
use App\Models\JenisKegiatanModel;
use App\Models\TimModel;
use App\Models\RuangRapatModel;
use App\Models\ZoomModel;
use App\Libraries\ZoomService;
use CodeIgniter\HTTP\ResponseInterface;

class Kalender extends BaseController
{
    protected EventModel $eventModel;
    protected JenisKegiatanModel $jenisKegiatanModel;
    protected TimModel $timModel;
    protected RuangRapatModel $ruangRapatModel;
    protected ZoomModel $zoomModel;

    public function __construct()
    {
        $this->eventModel         = new EventModel();
        $this->jenisKegiatanModel = new JenisKegiatanModel();
        $this->timModel           = new TimModel();
        $this->ruangRapatModel    = new RuangRapatModel();
        $this->zoomModel          = new ZoomModel();
    }

    // =========================================================
    // HALAMAN UTAMA KALENDER
    // =========================================================
    public function index(): string
    {
        $data = [
            'title'            => 'Kalender Kegiatan',
            'statistik'        => $this->eventModel->getStatistikBulanIni(),
            'jenis_kegiatan'   => $this->jenisKegiatanModel->getActive(),
            'tim_list'         => $this->timModel->getActive(),
            'ruang_rapat_list' => $this->ruangRapatModel->getActive(),
            'zoom_hosts'       => $this->zoomModel->getActive(),
        ];

        return view('kalender/index', $data);
    }

    // =========================================================
    // HALAMAN DAFTAR RAPAT
    // =========================================================
    public function daftarRapat(): string
    {
        $filters = [
            'jenis_kegiatan' => $this->request->getGet('jenis_kegiatan'),
            'tim'            => $this->request->getGet('tim'),
            'ruangan'        => $this->request->getGet('ruangan'),
            'host_id'        => $this->request->getGet('host_id'),
        ];

        $data = [
            'title'              => 'Daftar Rapat',
            'events'             => $this->eventModel->getDaftarRapat($filters),
            'filters'           => $filters,
            'jenis_kegiatan_list' => $this->jenisKegiatanModel->getActive(),
            'tim_list'           => $this->timModel->getActive(),
            'ruangan_list'       => $this->ruangRapatModel->getActive(),
            'zoom_list'          => $this->zoomModel->getActive(),
        ];

        return view('kalender/daftar_rapat', $data);
    }

    // =========================================================
    // HALAMAN DAFTAR PERJALANAN
    // =========================================================
    public function daftarPerjalanan(): string
    {
        $data = [
            'title'  => 'Daftar Perjalanan',
            'events' => $this->eventModel->getDaftarPerjalanan(),
        ];

        return view('kalender/daftar_perjalanan', $data);
    }

    // =========================================================
    // API: Ambil semua event (JSON untuk FullCalendar)
    // =========================================================
    public function getEvents(): ResponseInterface
    {
        $filters = [
            'jenis_kegiatan' => null,
            'tim'            => null,
            'ruangan'        => null,
        ];

        // 1. Jenis Kegiatan
        if ($this->request->getGet('all_kegiatan') !== '1') {
            $val = $this->request->getGet('jenis_kegiatan');
            $filters['jenis_kegiatan'] = is_array($val) ? $val : ($val ? explode(',', $val) : []);
        }

        // 2. Tim
        if ($this->request->getGet('all_tim') !== '1') {
            $val = $this->request->getGet('tim');
            $filters['tim'] = is_array($val) ? $val : ($val ? explode(',', $val) : []);
        }

        // 3. Ruangan
        if ($this->request->getGet('all_ruangan') !== '1') {
            $val = $this->request->getGet('ruangan');
            $filters['ruangan'] = is_array($val) ? $val : ($val ? explode(',', $val) : []);
        }

        return $this->response->setJSON($this->eventModel->getEventsForCalendar($filters));
    }

    // =========================================================
    // API: Cek Ketersediaan (ruangan & host) — dipanggil dari frontend
    // =========================================================
    public function checkAvailability(): ResponseInterface
    {
        $start   = $this->request->getGet('start');
        $end     = $this->request->getGet('end');
        $ruangan = $this->request->getGet('ruangan');
        $hostId  = (int) $this->request->getGet('host_id');
        $exclude = (int) $this->request->getGet('exclude_id');

        $errors = [];

        // Cek konflik ruangan
        if ($ruangan) {
            $bentrokRuangan = $this->eventModel->isRuanganTaken($ruangan, $start, $end, $exclude ?: null);
            if ($bentrokRuangan) {
                $errors['ruangan'] = "Ruangan \"{$ruangan}\" sudah digunakan untuk \"{$bentrokRuangan['nama_rapat']}\" pada waktu yang berdekatan.";
            }
        }

        // Cek konflik host
        if ($hostId) {
            $bentrokHost = $this->eventModel->isHostTaken($hostId, $start, $end, $exclude ?: null);
            if ($bentrokHost) {
                $host = $this->zoomModel->find($hostId);
                $email = $host ? $host['email'] : "Host ID #{$hostId}";
                $errors['host'] = "Akun host \"{$email}\" sudah digunakan untuk \"{$bentrokHost['nama_rapat']}\" pada waktu yang berdekatan.";
            }
        }

        if ($errors) {
            return $this->response->setStatusCode(409)->setJSON([
                'available' => false,
                'errors'    => $errors,
            ]);
        }

        return $this->response->setJSON(['available' => true]);
    }

    // =========================================================
    // API: Simpan event baru (dengan validasi konflik)
    // =========================================================
    public function store(): ResponseInterface
    {
        $rules = [
            'nama_rapat'     => 'required|min_length[3]|max_length[255]',
            'jenis_kegiatan' => 'required',
            'tim'            => 'required',
            'start'          => 'required',
            'end'            => 'required',
        ];

        $jenisKegiatan = $this->request->getPost('jenis_kegiatan');

        if ($jenisKegiatan === 'Rapat Online') {
            $rules['host_id'] = 'required|is_natural_no_zero';
        } elseif ($jenisKegiatan === 'Rapat Offline') {
            $rules['ruangan'] = 'required';
        } elseif ($jenisKegiatan === 'Rapat Hybrid') {
            $rules['ruangan'] = 'required';
            $rules['host_id'] = 'required|is_natural_no_zero';
        }

        if (!$this->validate($rules)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status'  => 'error',
                'message' => $this->validator->getErrors(),
            ]);
        }

        $start          = $this->request->getPost('start');
        $end            = $this->request->getPost('end');
        $ruangan        = $this->request->getPost('ruangan');
        $hostId         = (int) $this->request->getPost('host_id');

        // --- Validasi: start harus lebih kecil dari end ---
        if (strtotime($start) >= strtotime($end)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status'  => 'error',
                'message' => ['waktu' => 'Waktu mulai harus lebih awal dari waktu selesai.'],
            ]);
        }

        // --- Validasi konflik ruangan ---
        if ($ruangan) {
            $bentrokRuangan = $this->eventModel->isRuanganTaken($ruangan, $start, $end);
            if ($bentrokRuangan) {
                return $this->response->setStatusCode(409)->setJSON([
                    'status'  => 'error',
                    'message' => ['ruangan' => "Ruangan \"{$ruangan}\" sudah digunakan untuk \"{$bentrokRuangan['nama_rapat']}\" pada waktu yang bertumpukan."],
                ]);
            }
        }

        // --- Validasi konflik host ---
        if ($hostId) {
            $bentrokHost = $this->eventModel->isHostTaken($hostId, $start, $end);
            if ($bentrokHost) {
                $host = $this->zoomModel->find($hostId);
                $email = $host ? $host['email'] : "Host ID #{$hostId}";
                return $this->response->setStatusCode(409)->setJSON([
                    'status'  => 'error',
                    'message' => ['host' => "Akun \"{$email}\" sudah digunakan untuk \"{$bentrokHost['nama_rapat']}\" pada waktu yang bertumpukan."],
                ]);
            }
        }

        // Ambil warna dari database berdasarkan nama jenis kegiatan
        $jenisData = $this->jenisKegiatanModel->where('nama', $jenisKegiatan)->first();
        $color = $jenisData ? $jenisData['warna'] : '#0d6efd';

        $zoomMeetingId = null;
        $zoomPassword  = null;
        $joinUrl       = null;
        $rekam         = $this->request->getPost('rekam') ? 1 : 0;

        // --- Integrasi Zoom ---
        if ($hostId > 0) {
            $hostInfo = $this->zoomModel->find($hostId);
            if ($hostInfo && $hostInfo['email']) {
                try {
                    $zoomService = new ZoomService();
                    
                    // Hitung durasi dalam menit
                    $duration = ceil((strtotime($end) - strtotime($start)) / 60);
                    
                    // Format start time ke ISO (WIB)
                    $dtStart = new \DateTime($start, new \DateTimeZone('Asia/Jakarta'));
                    
                    $zoomPayload = [
                        'topic'      => $this->request->getPost('nama_rapat'),
                        'type'       => 2, // Scheduled Meeting
                        'start_time' => $dtStart->format(\DateTimeInterface::ATOM),
                        'duration'   => $duration,
                        'password'   => env('ZOOM_DEFAULT_PASSWORD') ?: 'bps.3100',
                        'settings'   => [
                            'join_before_host'  => true,
                            'participant_video' => true,
                            'host_video'        => true,
                            'auto_recording'    => $rekam ? 'cloud' : 'none',
                        ],
                    ];

                    $meetingInfo = $zoomService->createMeeting($zoomPayload, $hostInfo['email']);
                    
                    $zoomMeetingId = $meetingInfo['id'] ?? null;
                    $zoomPassword  = $meetingInfo['password'] ?? null;
                    $joinUrl       = $meetingInfo['join_url'] ?? null;
                } catch (\Exception $e) {
                    return $this->response->setStatusCode(500)->setJSON([
                        'status'  => 'error',
                        'message' => 'Gagal membuat Zoom Meeting: ' . $e->getMessage(),
                    ]);
                }
            }
        }

        $data = [
            'nama_rapat'          => $this->request->getPost('nama_rapat'),
            'tim'                 => $this->request->getPost('tim'),
            'ruangan'             => $ruangan,
            'host_id'             => $hostId ?: null,
            'zoom_meeting_id'     => $zoomMeetingId,
            'zoom_password'       => $zoomPassword,
            'join_url'            => $joinUrl,
            'auto_record_setting' => $rekam ? 'cloud' : 'none',
            'kepala'              => $this->request->getPost('kepala') ? 1 : 0,
            'rekam'               => $rekam,
            'created_by'          => session()->get('user_id'),
            'jenis_kegiatan'      => $jenisKegiatan,
            'start'               => $start,
            'end'                 => $end,
            'color'               => $color,
        ];

        $id = $this->eventModel->insert($data);

        if (!$id) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Gagal menyimpan data.',
            ]);
        }

        $event = $this->eventModel->find($id);

        return $this->response->setStatusCode(201)->setJSON([
            'status'    => 'success',
            'message'   => 'Kegiatan berhasil disimpan.',
            'csrf_hash' => csrf_hash(),
            'data'      => [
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
                    'nama_rapat'      => $event['nama_rapat'],
                    'kepala'          => (bool) $event['kepala'],
                    'rekam'           => (bool) $event['rekam'],
                    'zoom_meeting_id' => $event['zoom_meeting_id'] ?? null,
                    'zoom_password'   => $event['zoom_password'] ?? null,
                    'join_url'        => $event['join_url'] ?? null,
                ],
            ],
        ]);
    }

    // =========================================================
    // API: Hapus event
    // =========================================================
    public function delete(int $id): ResponseInterface
    {
        $event = $this->eventModel->find($id);

        if (!$event) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Event tidak ditemukan.',
            ]);
        }

        // Cek kepemilikan: hanya pembuat atau admin yang boleh hapus
        $userId   = (int) session()->get('user_id');
        $userRole = session()->get('user_role');
        if ($userRole !== 'admin' && (int) $event['created_by'] !== $userId) {
            return $this->response->setStatusCode(403)->setJSON([
                'status'  => 'error',
                'message' => 'Anda tidak memiliki izin untuk menghapus kegiatan ini.',
            ]);
        }

        if ($event['zoom_meeting_id']) {
            try {
                $zoomService = new ZoomService();
                $zoomService->deleteMeeting($event['zoom_meeting_id']);
            } catch (\Exception $e) {
                // Log error or ignore if meeting already deleted on Zoom
            }
        }

        $this->eventModel->delete($id);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Kegiatan berhasil dihapus.',
        ]);
    }

    // =========================================================
    // API: Statistik bulan ini
    // =========================================================
    public function getStatistik(): ResponseInterface
    {
        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $this->eventModel->getStatistikBulanIni(),
        ]);
    }
    // =========================================================
    // HALAMAN KETERSEDIAAN (RUANGAN & ZOOM)
    // =========================================================
    public function ketersediaan(): string
    {
        $date = $this->request->getGet('date') ?: date('Y-m-d');

        $bookings = $this->eventModel->getResourceSchedule($date);

        // Pengelompokan berdasarkan resource
        $roomBookings = [];
        $zoomBookings = [];

        foreach ($bookings as $b) {
            if ($b['ruangan']) {
                $roomBookings[$b['ruangan']][] = $b;
            }
            if ($b['host_id']) {
                $zoomBookings[$b['host_id']][] = $b;
            }
        }

        $data = [
            'title'            => 'Daftar Ketersediaan',
            'date'             => $date,
            'ruang_rapat_list' => $this->ruangRapatModel->getActive(),
            'zoom_hosts'       => $this->zoomModel->getActive(),
            'roomBookings'     => $roomBookings,
            'zoomBookings'     => $zoomBookings,
        ];

        return view('kalender/ketersediaan', $data);
    }
}
