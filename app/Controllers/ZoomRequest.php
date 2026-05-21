<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\EventModel;
use App\Models\JenisKegiatanModel;
use App\Models\TimModel;
use App\Models\ZoomModel;
use App\Libraries\ZoomService;

class ZoomRequest extends BaseController
{
    protected EventModel $eventModel;
    protected JenisKegiatanModel $jenisKegiatanModel;
    protected TimModel $timModel;
    protected ZoomModel $zoomModel;

    public function __construct()
    {
        $this->eventModel         = new EventModel();
        $this->jenisKegiatanModel = new JenisKegiatanModel();
        $this->timModel           = new TimModel();
        $this->zoomModel          = new ZoomModel();
    }

    public function index()
    {
        return view('zoom/form', [
            'zoom_hosts' => $this->zoomModel->getActive(),
            'tim_list'   => $this->timModel->getActive(),
        ]);
    }

    public function submit()
    {
        $rules = [
            'host'        => 'required',
            'nama_rapat'  => 'required',
            'tim'         => 'required',
            'fungsi'      => 'permit_empty',
            'start_date'  => 'required',
            'start_time'  => 'required',
            'end_date'    => 'required',
            'end_time'    => 'required',
            'auto_record' => 'required|in_list[Ya,Tidak]',
        ];

        if (!$this->validate($rules)) {
            return view('zoom/form', [
                'validation' => $this->validator,
                'zoom_hosts' => $this->zoomModel->getActive(),
                'tim_list'   => $this->timModel->getActive(),
            ]);
        }

        $ownerId    = (int) session()->get('user_id');
        $hostEmail  = $this->request->getPost('host');
        $nama       = $this->request->getPost('nama_rapat');
        $tim        = $this->request->getPost('tim');
        $fungsi     = $this->request->getPost('fungsi');
        $startDate  = $this->request->getPost('start_date');
        $startTime  = $this->request->getPost('start_time');
        $endDate    = $this->request->getPost('end_date');
        $endTime    = $this->request->getPost('end_time');
        $autoRecord = $this->request->getPost('auto_record');

        // Get host info from database
        $hostInfo = $this->zoomModel->where('email', $hostEmail)->first();
        if (!$hostInfo) {
            return redirect()->back()->withInput()->with('error', 'Host tidak ditemukan.');
        }

        // WIB timezone
        $start = new \DateTime("{$startDate} {$startTime}", new \DateTimeZone('Asia/Jakarta'));
        $end   = new \DateTime("{$endDate} {$endTime}", new \DateTimeZone('Asia/Jakarta'));

        // Validasi: start harus lebih kecil dari end
        if ($start >= $end) {
            return redirect()->back()->withInput()->with('error', 'Waktu mulai harus lebih awal dari waktu selesai.');
        }

        // Hitung durasi dalam menit
        $duration = ceil(($end->getTimestamp() - $start->getTimestamp()) / 60);

        // Get warna dari jenis kegiatan
        $jenisData = $this->jenisKegiatanModel->where('nama', 'Rapat Online')->first();
        $color = $jenisData ? $jenisData['warna'] : '#0d6efd';

        $zoomMeetingId = null;
        $zoomPassword  = null;
        $joinUrl       = null;
        $autoRecordSetting = $autoRecord === 'Ya' ? 'cloud' : 'none';

        // Create Zoom Meeting
        try {
            $zoomService = new ZoomService();

            $zoomPayload = [
                'topic'      => $nama,
                'type'       => 2,
                'start_time' => $start->format(\DateTimeInterface::ATOM),
                'duration'   => $duration,
                'password'   => env('ZOOM_DEFAULT_PASSWORD') ?: 'bps.3100',
                'settings'   => [
                    'join_before_host'  => true,
                    'participant_video' => true,
                    'host_video'        => true,
                    'auto_recording'    => $autoRecordSetting,
                ],
            ];

            $meetingInfo = $zoomService->createMeeting($zoomPayload, $hostEmail);

            $zoomMeetingId = $meetingInfo['id'] ?? null;
            $zoomPassword  = $meetingInfo['password'] ?? null;
            $joinUrl       = $meetingInfo['join_url'] ?? null;
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal membuat Zoom Meeting: ' . $e->getMessage());
        }

        // Simpan ke events table (untuk ditampilkan di kalender)
        $data = [
            'nama_rapat'          => $nama,
            'tim'                 => $tim,
            'ruangan'             => '',
            'host_id'             => $hostInfo['id'],
            'kepala'              => 0,
            'rekam'               => ($autoRecord === 'Ya') ? 1 : 0,
            'created_by'          => $ownerId,
            'jenis_kegiatan'      => 'Rapat Online',
            'start'               => $start->format('Y-m-d H:i:s'),
            'end'                 => $end->format('Y-m-d H:i:s'),
            'color'               => $color,
            'zoom_meeting_id'     => $zoomMeetingId,
            'zoom_password'       => $zoomPassword,
            'join_url'            => $joinUrl,
            'auto_record_setting' => $autoRecordSetting,
        ];

        $id = $this->eventModel->insert($data);

        if (!$id) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data ke kalender.');
        }

        return view('zoom/success', [
            'data' => [
                'id'        => $id,
                'nama'      => $nama,
                'tim'       => $tim,
                'host'      => $hostEmail,
                'fungsi'    => $fungsi,
                'start'     => $start->format('d-m-Y H:i') . ' WIB',
                'end'       => $end->format('d-m-Y H:i') . ' WIB',
                'durasi'    => $duration,
                'meeting_id'=> $zoomMeetingId,
                'password'  => $zoomPassword,
                'join_url'  => $joinUrl,
            ]
        ]);
    }

    // API untuk FullCalendar (hanya event Rapat Online yang dibuat lewat Zoom Request)
    public function apiEvents()
    {
        $viewerId = (int) session()->get('user_id');
        $viewerRole = session()->get('user_role');

        $builder = $this->eventModel->db->table('events e');
        $builder->select('e.id, e.nama_rapat, e.tim, e.jenis_kegiatan, e.start, e.end, e.color, e.host_id, e.created_by, e.zoom_meeting_id, e.zoom_password, e.join_url, z.email as host_email, z.nama as host_nama, u.nama as creator_nama, u.email as creator_email');
        $builder->join('ref_zoom z', 'z.id = e.host_id', 'left');
        $builder->join('users u', 'u.id = e.created_by', 'left');
        $builder->where('e.jenis_kegiatan', 'Rapat Online');
        $builder->orderBy('e.start', 'DESC');

        $rows = $builder->get()->getResultArray();

        $events = array_map(function ($r) use ($viewerId, $viewerRole) {
            $isOwner = ((int)$r['created_by'] === $viewerId);
            $isAdmin = ($viewerRole === 'admin');
            $canViewSensitive = $isOwner || $isAdmin;

            return [
                'id'    => $r['id'],
                'title' => $r['nama_rapat'],
                'start' => date(DATE_ATOM, strtotime($r['start'])),
                'end'   => date(DATE_ATOM, strtotime($r['end'])),
                'extendedProps' => [
                    'isOwner'     => $isOwner,
                    'isAdmin'     => $isAdmin,
                    'ownerId'     => (int)$r['created_by'],
                    'host_email'  => $r['host_email'],
                    'host_nama'   => $r['host_nama'],
                    'tim'         => $r['tim'],
                    'fungsi'      => '', // optional field if needed

                    // Info umum boleh dilihat semua
                    'startFormatted' => date('d-m-Y H:i', strtotime($r['start'])) . ' WIB',
                    'endFormatted'   => date('d-m-Y H:i', strtotime($r['end'])) . ' WIB',

                    // SENSITIF: hanya owner dan admin yang dapat
                    'meetingId' => $canViewSensitive ? ($r['zoom_meeting_id'] ?? '') : null,
                    'password'  => $canViewSensitive ? ($r['zoom_password'] ?? '') : null,
                    'joinUrl'   => $canViewSensitive ? ($r['join_url'] ?? '') : null,
                    'creator_nama' => $r['creator_nama'],
                    'creator_email' => $r['creator_email'],
                ],
            ];
        }, $rows);

        return $this->response->setJSON($events);
    }

    public function listAll()
    {
        $viewerId = (int) session()->get('user_id');
        $viewerRole = session()->get('user_role');

        $builder = $this->eventModel->db->table('events e');
        $builder->select('e.*, z.email as host_email, z.nama as host_nama, u.nama as creator_nama, u.email as creator_email');
        $builder->join('ref_zoom z', 'z.id = e.host_id', 'left');
        $builder->join('users u', 'u.id = e.created_by', 'left');
        $builder->where('e.jenis_kegiatan', 'Rapat Online');
        $builder->orderBy('e.start', 'DESC');

        $rows = $builder->get()->getResultArray();

        return view('zoom/list_all', [
            'rows'      => $rows,
            'viewerId'  => $viewerId,
            'viewerRole'=> $viewerRole,
        ]);
    }

    public function edit($id)
    {
        $viewerId = (int) session()->get('user_id');
        $viewerRole = session()->get('user_role');

        $row = $this->eventModel->where('id', (int)$id)
                               ->where('jenis_kegiatan', 'Rapat Online')
                               ->first();

        if (!$row) {
            return redirect()->to('/zoom-requests')->with('error', 'Data tidak ditemukan.');
        }

        $isOwner = ((int)$row['created_by'] === $viewerId);
        if (!$isOwner && $viewerRole !== 'admin') {
            return redirect()->to('/zoom-requests')->with('error', 'Tidak boleh edit request orang lain.');
        }

        return view('zoom/edit', [
            'row'        => $row,
            'zoom_hosts' => $this->zoomModel->getActive(),
            'tim_list'   => $this->timModel->getActive(),
        ]);
    }

    public function update($id)
    {
        $viewerId = (int) session()->get('user_id');
        $viewerRole = session()->get('user_role');

        $row = $this->eventModel->where('id', (int)$id)
                               ->where('jenis_kegiatan', 'Rapat Online')
                               ->first();

        if (!$row) {
            return redirect()->to('/zoom-requests')->with('error', 'Data tidak ditemukan.');
        }

        $isOwner = ((int)$row['created_by'] === $viewerId);
        if (!$isOwner && $viewerRole !== 'admin') {
            return redirect()->to('/zoom-requests')->with('error', 'Tidak boleh edit request orang lain.');
        }

        $rules = [
            'nama_rapat' => 'required',
            'tim'        => 'required',
            'fungsi'     => 'permit_empty',
            'start_date' => 'required',
            'start_time' => 'required',
            'end_date'   => 'required',
            'end_time'   => 'required',
            'auto_record'=> 'required|in_list[Ya,Tidak]',
        ];

        if (!$this->validate($rules)) {
            return view('zoom/edit', [
                'row'        => $row,
                'validation' => $this->validator,
                'zoom_hosts' => $this->zoomModel->getActive(),
                'tim_list'   => $this->timModel->getActive(),
            ]);
        }

        $nama      = $this->request->getPost('nama_rapat');
        $tim       = $this->request->getPost('tim');
        $fungsi    = $this->request->getPost('fungsi');
        $startDate = $this->request->getPost('start_date');
        $startTime = $this->request->getPost('start_time');
        $endDate   = $this->request->getPost('end_date');
        $endTime   = $this->request->getPost('end_time');
        $auto      = $this->request->getPost('auto_record');

        $start = new \DateTime("{$startDate} {$startTime}", new \DateTimeZone('Asia/Jakarta'));
        $end   = new \DateTime("{$endDate} {$endTime}", new \DateTimeZone('Asia/Jakarta'));

        // Validasi: start harus lebih kecil dari end
        if ($start >= $end) {
            return redirect()->back()->withInput()->with('error', 'Waktu mulai harus lebih awal dari waktu selesai.');
        }

        $autoRecordSetting = $auto === 'Ya' ? 'cloud' : 'none';

        // Update database
        $this->eventModel->update((int)$id, [
            'nama_rapat'          => $nama,
            'tim'                 => $tim,
            'start'               => $start->format('Y-m-d H:i:s'),
            'end'                 => $end->format('Y-m-d H:i:s'),
            'rekam'               => ($auto === 'Ya') ? 1 : 0,
            'auto_record_setting' => $autoRecordSetting,
        ]);

        return redirect()->to('/zoom-requests')->with('success', 'Request berhasil diupdate.');
    }

    public function detailPublic($id)
    {
        $viewerId = (int) session()->get('user_id');
        $viewerRole = session()->get('user_role');

        $row = $this->eventModel->db->table('events e')
                                  ->select('e.*, z.email as host_email, z.nama as host_nama, u.nama as creator_nama, u.email as creator_email')
                                  ->join('ref_zoom z', 'z.id = e.host_id', 'left')
                                  ->join('users u', 'u.id = e.created_by', 'left')
                                  ->where('e.id', (int)$id)
                                  ->where('e.jenis_kegiatan', 'Rapat Online')
                                  ->get()
                                  ->getRowArray();

        if (!$row) {
            return redirect()->to('/zoom-requests')->with('error', 'Data tidak ditemukan.');
        }

        $isOwner = ((int)$row['created_by'] === $viewerId);
        $isAdmin = ($viewerRole === 'admin');
        $canViewSensitive = $isOwner || $isAdmin;

        // Siapkan pesan WhatsApp khusus owner/admin (biar gampang copy/share)
        $waText = '';
        if ($canViewSensitive) {
            $wib = new \DateTime($row['start'], new \DateTimeZone('Asia/Jakarta'));
            $endWib = new \DateTime($row['end'], new \DateTimeZone('Asia/Jakarta'));
            $waText =
                "Jadwal Zoom:\n" .
                "Nama Rapat: {$row['nama_rapat']}\n" .
                "Tim: {$row['tim']}\n" .
                "Host: {$row['host_email']}\n" .
                "Waktu Mulai: " . $wib->format('d-m-Y H:i') . " WIB\n" .
                "Waktu Selesai: " . $endWib->format('d-m-Y H:i') . " WIB\n" .
                "Meeting ID: " . ($row['zoom_meeting_id'] ?? '-') . "\n" .
                "Password: " . ($row['zoom_password'] ?? '-') . "\n" .
                "Join Link: " . ($row['join_url'] ?? '-') . "\n";
        }

        return view('zoom/detail_public', [
            'row'            => $row,
            'isOwner'        => $isOwner,
            'isAdmin'        => $isAdmin,
            'canViewSensitive'=> $canViewSensitive,
            'waText'         => $waText,
        ]);
    }
}
