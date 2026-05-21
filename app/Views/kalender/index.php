<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
  .fc-event { cursor: pointer; }
  .legend-dot { width: 14px; height: 14px; border-radius: 50%; display: inline-block; margin-right: 6px; }
  .small-box .inner h3 { font-size: 2.2rem; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- ===== STATISTIK WIDGETS ===== -->
<div class="row mt-3">
  <div class="col-lg-3 col-6">
    <div class="small-box text-bg-primary">
      <div class="inner">
        <h3 id="stat-offline"><?= $statistik['Rapat Offline'] ?></h3>
        <p>Total Rapat Offline<br>Bulan Ini</p>
      </div>
      <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M18.375 2.25c-1.035 0-1.875.84-1.875 1.875v15.75c0 1.035.84 1.875 1.875 1.875h.75c1.035 0 1.875-.84 1.875-1.875V4.125c0-1.036-.84-1.875-1.875-1.875h-.75zM9.75 8.625c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-.75a1.875 1.875 0 01-1.875-1.875V8.625zM3 13.125c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v6.75c0 1.035-.84 1.875-1.875 1.875h-.75A1.875 1.875 0 013 19.875v-6.75z"></path>
      </svg>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box text-bg-success">
      <div class="inner">
        <h3 id="stat-online"><?= $statistik['Rapat Online'] ?></h3>
        <p>Total Rapat Online<br>Bulan Ini</p>
      </div>
      <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M18.375 2.25c-1.035 0-1.875.84-1.875 1.875v15.75c0 1.035.84 1.875 1.875 1.875h.75c1.035 0 1.875-.84 1.875-1.875V4.125c0-1.036-.84-1.875-1.875-1.875h-.75zM9.75 8.625c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-.75a1.875 1.875 0 01-1.875-1.875V8.625zM3 13.125c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v6.75c0 1.035-.84 1.875-1.875 1.875h-.75A1.875 1.875 0 013 19.875v-6.75z"></path>
      </svg>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box text-bg-warning">
      <div class="inner">
        <h3 id="stat-hybrid"><?= $statistik['Rapat Hybrid'] ?></h3>
        <p>Total Rapat Hybrid<br>Bulan Ini</p>
      </div>
      <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M18.375 2.25c-1.035 0-1.875.84-1.875 1.875v15.75c0 1.035.84 1.875 1.875 1.875h.75c1.035 0 1.875-.84 1.875-1.875V4.125c0-1.036-.84-1.875-1.875-1.875h-.75zM9.75 8.625c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-.75a1.875 1.875 0 01-1.875-1.875V8.625zM3 13.125c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v6.75c0 1.035-.84 1.875-1.875 1.875h-.75A1.875 1.875 0 013 19.875v-6.75z"></path>
      </svg>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box text-bg-danger">
      <div class="inner">
        <h3 id="stat-perjalanan"><?= $statistik['Perjalanan'] ?></h3>
        <p>Total Kegiatan Luar Kantor<br>Bulan Ini</p>
      </div>
      <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M18.375 2.25c-1.035 0-1.875.84-1.875 1.875v15.75c0 1.035.84 1.875 1.875 1.875h.75c1.035 0 1.875-.84 1.875-1.875V4.125c0-1.036-.84-1.875-1.875-1.875h-.75zM9.75 8.625c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-.75a1.875 1.875 0 01-1.875-1.875V8.625zM3 13.125c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v6.75c0 1.035-.84 1.875-1.875 1.875h-.75A1.875 1.875 0 013 19.875v-6.75z"></path>
      </svg>
    </div>
  </div>
</div>
<!-- ===== END STATISTIK ===== -->

<!-- ===== FILTER ROW ===== -->
<div class="row mb-3">
  <!-- Pilih Tampilan -->
  <div class="col-lg-3 col-6 mb-2">
    <div class="btn-group w-100">
      <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
        <span id="currentViewLabel">Pilih Tampilan</span>
      </button>
      <ul class="dropdown-menu">
        <li><a class="dropdown-item view-option" data-view="timeGridWeek">Mingguan</a></li>
        <li><a class="dropdown-item view-option" data-view="dayGridMonth">Bulanan</a></li>
        <li><a class="dropdown-item view-option" data-view="timeGridDay">Harian</a></li>
      </ul>
    </div>
  </div>

  <!-- Pilih Kegiatan (dari DB) -->
  <div class="col-lg-3 col-6 mb-2">
    <div class="dropdown w-100">
      <button class="btn btn-success dropdown-toggle w-100" type="button" data-bs-toggle="dropdown">
        Pilih Kegiatan
      </button>
      <ul class="dropdown-menu w-100 p-3" style="max-height:350px;overflow-y:auto;" onclick="event.stopPropagation()">
        <li class="d-flex justify-content-between mb-2 border-bottom pb-2">
          <small><a href="javascript:void(0)" class="select-all text-decoration-none" data-target=".kegiatan-filter">Pilih Semua</a></small>
          <small><a href="javascript:void(0)" class="unselect-all text-decoration-none text-danger" data-target=".kegiatan-filter">Hapus Semua</a></small>
        </li>
        <?php foreach ($jenis_kegiatan as $jk): ?>
        <li class="filter-item"><div class="form-check">
          <input class="form-check-input kegiatan-filter" type="checkbox" value="<?= esc($jk['nama']) ?>" checked id="filter-jenis-<?= $jk['id'] ?>">
          <label class="form-check-label" for="filter-jenis-<?= $jk['id'] ?>">
            <span class="legend-dot" style="background:<?= esc($jk['warna']) ?>"></span><?= esc($jk['nama']) ?>
          </label>
        </div></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>

  <!-- Pilih Tim (dari DB) -->
  <div class="col-lg-3 col-6 mb-2">
    <div class="dropdown w-100">
      <button class="btn btn-warning dropdown-toggle w-100" type="button" data-bs-toggle="dropdown">
        Pilih Tim
      </button>
      <ul class="dropdown-menu w-100 p-3" style="max-height:350px;overflow-y:auto;" onclick="event.stopPropagation()">
        <li>
          <input type="text" class="form-control form-control-sm mb-2 filter-search" placeholder="Cari tim..." data-target=".tim-filter">
        </li>
        <li class="d-flex justify-content-between mb-2 border-bottom pb-2">
          <small><a href="javascript:void(0)" class="select-all text-decoration-none" data-target=".tim-filter">Pilih Semua</a></small>
          <small><a href="javascript:void(0)" class="unselect-all text-decoration-none text-danger" data-target=".tim-filter">Hapus Semua</a></small>
        </li>
        <?php foreach ($tim_list as $tim): ?>
        <li class="filter-item"><div class="form-check">
          <input class="form-check-input tim-filter" type="checkbox" value="<?= esc($tim['nama']) ?>" checked id="filter-tim-<?= $tim['id'] ?>">
          <label class="form-check-label" for="filter-tim-<?= $tim['id'] ?>"><?= esc($tim['nama']) ?></label>
        </div></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>

  <!-- Pilih Ruangan (dari DB) -->
  <div class="col-lg-3 col-6 mb-2">
    <div class="dropdown w-100">
      <button class="btn btn-danger dropdown-toggle w-100" type="button" data-bs-toggle="dropdown">
        Pilih Ruangan
      </button>
      <ul class="dropdown-menu w-100 p-3" style="max-height:350px;overflow-y:auto;" onclick="event.stopPropagation()">
        <li>
          <input type="text" class="form-control form-control-sm mb-2 filter-search" placeholder="Cari ruangan..." data-target=".ruangan-filter">
        </li>
        <li class="d-flex justify-content-between mb-2 border-bottom pb-2">
          <small><a href="javascript:void(0)" class="select-all text-decoration-none" data-target=".ruangan-filter">Pilih Semua</a></small>
          <small><a href="javascript:void(0)" class="unselect-all text-decoration-none text-danger" data-target=".ruangan-filter">Hapus Semua</a></small>
        </li>
        <?php foreach ($ruang_rapat_list as $ruang): ?>
        <li class="filter-item"><div class="form-check">
          <input class="form-check-input ruangan-filter" type="checkbox" value="<?= esc($ruang['nama']) ?>" checked id="filter-ruang-<?= $ruang['id'] ?>">
          <label class="form-check-label" for="filter-ruang-<?= $ruang['id'] ?>"><?= esc($ruang['nama']) ?></label>
        </div></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</div>
<!-- ===== END FILTER ROW ===== -->

<!-- ===== KALENDER CARD ===== -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Kalender Kegiatan</h3>
        <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#bookingModal">
          <i class="bi bi-plus-circle me-1"></i> Tambah Kegiatan
        </button>
      </div>
      <div class="card-body">
        <div id="calendar"></div>
      </div>
    </div>
  </div>
</div>
<!-- ===== END KALENDER CARD ===== -->

<!-- ===== MODAL TAMBAH KEGIATAN ===== -->
<div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="bookingModalLabel">Tambah Kegiatan</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="form-alert" class="alert alert-danger d-none"></div>

        <!-- Jenis Kegiatan (dari DB) -->
        <div class="mb-3">
          <label class="form-label fw-semibold">Jenis Kegiatan <span class="text-danger">*</span></label>
          <select id="jenisKegiatan" class="form-select">
            <option value="">-- Pilih Jenis --</option>
            <?php foreach ($jenis_kegiatan as $jk): ?>
            <option value="<?= esc($jk['nama']) ?>"
                    data-tampilkan-ruangan="<?= $jk['tampilkan_ruangan'] ?>"
                    data-tampilkan-host="<?= $jk['tampilkan_host'] ?>">
              <?= esc($jk['nama']) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- Nama Kegiatan -->
        <div class="mb-3">
          <label class="form-label fw-semibold">Nama Rapat/Kegiatan Luar Kantor/Kegiatan <span class="text-danger">*</span></label>
          <input type="text" id="namaRapat" class="form-control" placeholder="Masukkan nama kegiatan">
        </div>

        <!-- Tim / Bagian (dari DB) -->
        <div class="mb-3">
          <label class="form-label fw-semibold">Tim / Bagian <span class="text-danger">*</span></label>
          <select id="tim" class="form-select">
            <option value="">-- Pilih Tim --</option>
            <?php foreach ($tim_list as $tim): ?>
            <option value="<?= esc($tim['nama']) ?>"><?= esc($tim['nama']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- Ruangan (dari DB) - show/hide berdasarkan jenis -->
        <div class="mb-3" id="div_ruangan">
          <label class="form-label fw-semibold">Ruangan <span id="req_ruangan" class="text-danger d-none">*</span></label>
          <select id="ruangan" class="form-select">
            <option value="">-- Pilih Ruangan --</option>
            <?php foreach ($ruang_rapat_list as $ruang): ?>
            <option value="<?= esc($ruang['nama']) ?>"><?= esc($ruang['nama']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- Host Zoom (dari DB) - show/hide berdasarkan jenis -->
        <div class="mb-3" id="div_host">
          <label class="form-label fw-semibold">Host (Zoom) <span id="req_host" class="text-danger d-none">*</span></label>
          <select id="host" class="form-select">
            <option value="">-- Pilih Host --</option>
            <?php foreach ($zoom_hosts as $host): ?>
            <option value="<?= $host['id'] ?>"><?= esc($host['email']) ?><?= $host['nama'] ? ' (' . esc($host['nama']) . ')' : '' ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- Mulai -->
        <div class="mb-3">
          <label for="start" class="form-label fw-semibold">Mulai <span class="text-danger">*</span></label>
          <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-clock"></i></span>
            <input type="text" id="start" class="form-control" placeholder="Pilih waktu mulai...">
          </div>
        </div>

        <!-- Selesai -->
        <div class="mb-3">
          <label for="end" class="form-label fw-semibold">Selesai <span class="text-danger">*</span></label>
          <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-clock-fill"></i></span>
            <input type="text" id="end" class="form-control" placeholder="Pilih waktu selesai...">
          </div>
        </div>

        <!-- Mengundang Kepala -->
        <div class="mb-3">
          <label class="form-label fw-semibold">Mengundang Kepala? <span class="text-danger">*</span></label><br>
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="kepala" role="switch">
            <label class="form-check-label" for="kepala">Ya, undang Kepala</label>
          </div>
        </div>

        <!-- Rekam Otomatis - show/hide berdasarkan jenis -->
        <div class="mb-3" id="div_rekam">
          <label class="form-label fw-semibold">Rekam Otomatis di Cloud? <span class="text-danger">*</span></label><br>
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="rekam" role="switch">
            <label class="form-check-label" for="rekam">Ya, rekam otomatis</label>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button class="btn btn-primary" id="btnSimpan">
          <span id="btnSimpanText">Simpan</span>
          <span id="btnSimpanSpinner" class="spinner-border spinner-border-sm d-none" role="status"></span>
        </button>
      </div>
    </div>
  </div>
</div>
<!-- ===== END MODAL ===== -->

<!-- ===== MODAL DETAIL EVENT ===== -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title" id="detailModalLabel">Detail Kegiatan</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <table class="table table-borderless">
          <tr><th width="35%">Nama Kegiatan</th><td id="detail-nama">-</td></tr>
          <tr><th>Jenis</th><td id="detail-jenis">-</td></tr>
          <tr><th>Tim</th><td id="detail-tim">-</td></tr>
          <tr><th>Ruangan</th><td id="detail-ruangan">-</td></tr>
          <tr><th>Host Zoom</th><td id="detail-host">-</td></tr>
          <tr><th>Mulai</th><td id="detail-start">-</td></tr>
          <tr><th>Selesai</th><td id="detail-end">-</td></tr>
          <tr><th>Undang Kepala</th><td id="detail-kepala">-</td></tr>
          <tr><th>Rekam Cloud</th><td id="detail-rekam">-</td></tr>
          <tr id="row-zoom-id" class="d-none"><th>Meeting ID</th><td id="detail-zoom-id">-</td></tr>
          <tr id="row-zoom-pass" class="d-none"><th>Password</th><td id="detail-zoom-pass">-</td></tr>
          <tr id="row-zoom-link" class="d-none"><th>Join Link</th><td><a id="detail-zoom-link" href="#" target="_blank" class="btn btn-sm btn-success">Buka Zoom <i class="bi bi-box-arrow-up-right ms-1"></i></a></td></tr>
          <tr><th>Dibuat Oleh</th><td id="detail-creator">-</td></tr>
        </table>
      </div>
      <div class="modal-footer d-flex justify-content-between">
        <div>
          <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
          <div class="btn-group">
            <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-calendar-plus me-1"></i> Tambah ke Kalender
            </button>
            <ul class="dropdown-menu shadow">
              <li><a class="dropdown-item" id="linkGoogle" href="#" target="_blank"><i class="bi bi-google me-2 text-danger"></i>Google Calendar</a></li>
              <li><a class="dropdown-item" id="linkOutlook" href="#" target="_blank"><i class="bi bi-microsoft me-2 text-primary"></i>Outlook / Office 365</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" id="linkIcs" href="#"><i class="bi bi-download me-2 text-success"></i>Download .ics file</a></li>
            </ul>
          </div>
        </div>
        <button class="btn btn-danger" id="btnHapus">
          <i class="bi bi-trash me-1"></i> Hapus
        </button>
      </div>
    </div>
  </div>
</div>
<!-- ===== END MODAL DETAIL ===== -->

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- FullCalendar -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

<script>
const BASE_URL    = '<?= base_url() ?>';
const CSRF_NAME   = '<?= csrf_token() ?>';
const CSRF_HASH   = '<?= csrf_hash() ?>';
let csrfHash      = CSRF_HASH;
let calendar;
let bookingModal, detailModal;
let currentEventId = null;
let availabilityTimer = null;  // debounce timer untuk check availability

// Current user info from session
const CURRENT_USER_ID   = <?= (int) session()->get('user_id') ?>;
const CURRENT_USER_ROLE = '<?= session()->get('user_role') ?>';

// ===== SHOW/HIDE RUANGAN & HOST =====
// Jenis kegiatan config dari PHP (supaya bisa di-extend tanpa ubah JS)
const jenisKegiatanEl = document.getElementById('jenisKegiatan');

function updateFormVisibility() {
  const selected = jenisKegiatanEl.options[jenisKegiatanEl.selectedIndex];
  if (!selected || !selected.value) {
    // Reset: sembunyikan semua conditional
    document.getElementById('div_ruangan').style.display = 'none';
    document.getElementById('div_host').style.display    = 'none';
    document.getElementById('div_rekam').style.display   = 'none';
    return;
  }

  const tampilkanRuangan = parseInt(selected.dataset.tampilkanRuangan ?? '0');
  const tampilkanHost    = parseInt(selected.dataset.tampilkanHost ?? '0');
  const jenis            = selected.value;

  // Ruangan: tampil jika tampilkan_ruangan = 1
  document.getElementById('div_ruangan').style.display = tampilkanRuangan ? '' : 'none';
  // Host zoom: tampil jika tampilkan_host = 1
  document.getElementById('div_host').style.display    = tampilkanHost ? '' : 'none';
  // Rekam: tampil jika ada host (online/hybrid)
  document.getElementById('div_rekam').style.display   = tampilkanHost ? '' : 'none';

  // Toggle * (required) indicator
  // Offline & Hybrid: Ruangan is required
  if (jenis === 'Rapat Offline' || jenis === 'Rapat Hybrid') {
    document.getElementById('req_ruangan').classList.remove('d-none');
  } else {
    document.getElementById('req_ruangan').classList.add('d-none');
  }

  // Online & Hybrid: Host is required
  if (jenis === 'Rapat Online' || jenis === 'Rapat Hybrid') {
    document.getElementById('req_host').classList.remove('d-none');
  } else {
    document.getElementById('req_host').classList.add('d-none');
  }

  // Reset nilai yang disembunyikan
  if (!tampilkanRuangan) document.getElementById('ruangan').value = '';
  if (!tampilkanHost) {
    document.getElementById('host').value = '';
    document.getElementById('rekam').checked = false;
  }
}

jenisKegiatanEl.addEventListener('change', updateFormVisibility);

// Format datetime untuk tampilan
function formatDateTime(dateStr) {
  if (!dateStr) return '-';
  const d = new Date(dateStr);
  return d.toLocaleString('id-ID', {
    weekday: 'long', year: 'numeric', month: 'long',
    day: 'numeric', hour: '2-digit', minute: '2-digit'
  });
}

// Ambil nilai filter yang aktif
function getActiveFilters() {
  const kegiatan = [...document.querySelectorAll('.kegiatan-filter:checked')].map(el => el.value);
  const tim      = [...document.querySelectorAll('.tim-filter:checked')].map(el => el.value);
  const ruangan  = [...document.querySelectorAll('.ruangan-filter:checked')].map(el => el.value);
  return { kegiatan, tim, ruangan };
}

// Refresh statistik widget
function refreshStatistik() {
  fetch(BASE_URL + 'kalender/statistik')
    .then(r => r.json())
    .then(res => {
      if (res.status === 'success') {
        document.getElementById('stat-offline').textContent    = res.data['Rapat Offline'];
        document.getElementById('stat-online').textContent     = res.data['Rapat Online'];
        document.getElementById('stat-hybrid').textContent     = res.data['Rapat Hybrid'];
        document.getElementById('stat-perjalanan').textContent = res.data['Kegiatan Luar Kantor'];
      }
    });
}

document.addEventListener('DOMContentLoaded', function () {
  // Inisialisasi state form
  updateFormVisibility();

  bookingModal = new bootstrap.Modal(document.getElementById('bookingModal'));
  detailModal  = new bootstrap.Modal(document.getElementById('detailModal'));

  // Inisialisasi Flatpickr untuk Form Booking
  const startPicker = flatpickr("#start", {
    enableTime: true,
    dateFormat: "Y-m-d H:i",
    altInput: true,
    altFormat: "d F Y H:i",
    locale: "id",
    time_24hr: true
  });

  const endPicker = flatpickr("#end", {
    enableTime: true,
    dateFormat: "Y-m-d H:i",
    altInput: true,
    altFormat: "d F Y H:i",
    locale: "id",
    time_24hr: true
  });

  const calendarEl = document.getElementById('calendar');

  calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: 'dayGridMonth',
    locale: 'id',
    selectable: true,
    height: 650,
    headerToolbar: {
      left:   'prev,next today',
      center: 'title',
      right:  'dayGridMonth,timeGridWeek,timeGridDay'
    },
    buttonText: {
      today:  'Hari Ini',
      month:  'Bulan',
      week:   'Minggu',
      day:    'Hari',
    },

    // Load events dari server
    events: function(fetchInfo, successCallback, failureCallback) {
      const filters = getActiveFilters();
      const params  = new URLSearchParams();
      
      // Flags to determine if a filter is active and if it's "Select All"
      // Select All = skip filtering (shows everything including nulls)
      // None Selected = show nothing
      
      const totalJenis = document.querySelectorAll('.kegiatan-filter').length;
      if (filters.kegiatan.length === totalJenis) {
        params.append('all_kegiatan', '1');
      } else if (filters.kegiatan.length > 0) {
        filters.kegiatan.forEach(v => params.append('jenis_kegiatan[]', v));
      } else {
        params.append('jenis_kegiatan[]', '__NONE__');
      }

      const totalTim = document.querySelectorAll('.tim-filter').length;
      if (filters.tim.length === totalTim) {
        params.append('all_tim', '1');
      } else if (filters.tim.length > 0) {
        filters.tim.forEach(v => params.append('tim[]', v));
      } else {
        params.append('tim[]', '__NONE__');
      }

      const totalRuangan = document.querySelectorAll('.ruangan-filter').length;
      if (filters.ruangan.length === totalRuangan) {
        params.append('all_ruangan', '1');
      } else if (filters.ruangan.length > 0) {
        filters.ruangan.forEach(v => params.append('ruangan[]', v));
      } else {
        params.append('ruangan[]', '__NONE__');
      }

      fetch(BASE_URL + 'kalender/events?' + params.toString())
        .then(r => r.json())
        .then(data => successCallback(data))
        .catch(() => failureCallback());
    },

    // Klik pada tanggal kosong -> buka modal tambah
    select: function(info) {
      startPicker.setDate(info.startStr.slice(0, 16));
      const endDate = new Date(info.end);
      if (!info.allDay) {
          // Jika di view hari/minggu, kurangi 1 menit agar tidak masuk ke slot berikutnya secara visual
          // endDate.setMinutes(endDate.getMinutes() - 1);
      } else {
          // Jika di view bulan, info.end adalah hari berikutnya jam 00:00:00
          // Kita set ke jam 17:00 hari yang sama atau +1 jam dari start
          endDate.setTime(new Date(info.start).getTime() + (60 * 60 * 1000));
      }
      endPicker.setDate(endDate);
      document.getElementById('form-alert').classList.add('d-none');
      document.getElementById('namaRapat').value     = '';
      document.getElementById('jenisKegiatan').value = '';
      document.getElementById('tim').value           = '';
      document.getElementById('ruangan').value       = '';
      document.getElementById('host').value          = '';
      document.getElementById('kepala').checked      = false;
      document.getElementById('rekam').checked       = false;
      updateFormVisibility();
      bookingModal.show();
    },

    // Klik pada event -> tampilkan detail
    eventClick: function(info) {
      const ev = info.event;
      const ep = ev.extendedProps;
      currentEventId = ev.id;
      document.getElementById('detail-nama').textContent    = ep.nama_rapat || ev.title;
      document.getElementById('detail-jenis').textContent   = ep.jenis_kegiatan || '-';
      document.getElementById('detail-tim').textContent     = ep.tim || '-';
      document.getElementById('detail-ruangan').textContent = ep.ruangan || '-';
      document.getElementById('detail-host').textContent    = ep.host_email ? (ep.host_nama ? ep.host_nama + ' (' + ep.host_email + ')' : ep.host_email) : '-';
      document.getElementById('detail-start').textContent   = formatDateTime(ev.startStr);
      document.getElementById('detail-end').textContent     = formatDateTime(ev.endStr);
      document.getElementById('detail-kepala').textContent  = ep.kepala ? '✅ Ya' : '❌ Tidak';
      document.getElementById('detail-rekam').textContent   = ep.rekam  ? '✅ Ya' : '❌ Tidak';
      document.getElementById('detail-creator').textContent = ep.creator_nama ? `${ep.creator_nama} (${ep.creator_email})` : 'Sistem';

      // --- ZOOM INFO ---
      const rowId   = document.getElementById('row-zoom-id');
      const rowPass = document.getElementById('row-zoom-pass');
      const rowLink = document.getElementById('row-zoom-link');
      
      if (ep.zoom_meeting_id) {
        document.getElementById('detail-zoom-id').innerText = ep.zoom_meeting_id;
        document.getElementById('detail-zoom-pass').innerText = ep.zoom_password || '-';
        document.getElementById('detail-zoom-link').href = ep.join_url;
        rowId.classList.remove('d-none');
        rowPass.classList.remove('d-none');
        rowLink.classList.remove('d-none');
      } else {
        rowId.classList.add('d-none');
        rowPass.classList.add('d-none');
        rowLink.classList.add('d-none');
      }

      // Kontrol tombol hapus: hanya pembuat atau admin
      const btnHapus = document.getElementById('btnHapus');
      if (CURRENT_USER_ROLE === 'admin' || ep.created_by == CURRENT_USER_ID) {
        btnHapus.style.display = '';
      } else {
        btnHapus.style.display = 'none';
      }

      // --- GENERATE CALENDAR LINKS ---
      const title       = encodeURIComponent(ep.nama_rapat || ev.title);
      const location    = encodeURIComponent(ep.ruangan ? 'Ruangan: ' + ep.ruangan : (ep.join_url ? 'Zoom: ' + ep.join_url : (ep.host_email ? 'Zoom: ' + ep.host_email : '')));
      
      // Build description with Zoom info if available
      let descriptionParts = [
        `Jenis: ${ep.jenis_kegiatan}`,
        `Tim: ${ep.tim}`,
        `Host: ${ep.host_nama || '-'}`,
        `Dibuat oleh: ${ep.creator_nama}`
      ];
      
      // Add Zoom information if available
      if (ep.zoom_meeting_id) {
        descriptionParts.push('');
        descriptionParts.push('--- ZOOM MEETING ---');
        descriptionParts.push(`Meeting ID: ${ep.zoom_meeting_id}`);
        if (ep.zoom_password) {
          descriptionParts.push(`Password: ${ep.zoom_password}`);
        }
        if (ep.join_url) {
          descriptionParts.push(`Join Link: ${ep.join_url}`);
        }
      }
      
      const description = encodeURIComponent(descriptionParts.join('\n'));
      
      // Format: YYYYMMDDTHHmmSSZ
      const dateToCalStr = (d) => d.toISOString().replace(/-|:|\.\d+/g, '');
      const startStrCal  = dateToCalStr(new Date(ev.startStr));
      const endStrCal    = dateToCalStr(new Date(ev.endStr));

      // 1. Google
      document.getElementById('linkGoogle').href = `https://calendar.google.com/calendar/render?action=TEMPLATE&text=${title}&dates=${startStrCal}/${endStrCal}&details=${description}&location=${location}`;

      // 2. Outlook / Office 365
      document.getElementById('linkOutlook').href = `https://outlook.office.com/calendar/0/deeplink/compose?subject=${title}&startdt=${ev.startStr}&enddt=${ev.endStr}&body=${description}&location=${location}`;

      // 3. ICS File Download
      document.getElementById('linkIcs').onclick = function(e) {
        e.preventDefault();
        
        // Build ICS description with proper formatting
        let icsDescriptionParts = [
          `${ep.jenis_kegiatan} - ${ep.tim}`,
          `Host: ${ep.host_nama || '-'}`,
          `Generated from Kalender BPS`
        ];
        
        // Add Zoom information to ICS if available
        if (ep.zoom_meeting_id) {
          icsDescriptionParts.push('');
          icsDescriptionParts.push('--- ZOOM MEETING ---');
          icsDescriptionParts.push(`Meeting ID: ${ep.zoom_meeting_id}`);
          if (ep.zoom_password) {
            icsDescriptionParts.push(`Password: ${ep.zoom_password}`);
          }
          if (ep.join_url) {
            icsDescriptionParts.push(`Join Link: ${ep.join_url}`);
          }
        }
        
        const icsDescription = icsDescriptionParts.join('\\n');
        
        // Build ICS location
        let icsLocation = ep.ruangan || ep.join_url || ep.host_email || '';
        
        const icsContent = [
          'BEGIN:VCALENDAR',
          'VERSION:2.0',
          'PROID:-//Kalender BPS DKI//ID',
          'BEGIN:VEVENT',
          'UID:' + ev.id + '@kalender.bps.go.id',
          'DTSTAMP:' + dateToCalStr(new Date()),
          'DTSTART:' + startStrCal,
          'DTEND:' + endStrCal,
          'SUMMARY:' + (ep.nama_rapat || ev.title),
          'DESCRIPTION:' + icsDescription,
          'LOCATION:' + icsLocation,
          'END:VEVENT',
          'END:VCALENDAR'
        ].join('\r\n');

        const blob = new Blob([icsContent], { type: 'text/calendar;charset=utf-8' });
        const link = document.createElement('a');
        link.href = window.URL.createObjectURL(blob);
        link.setAttribute('download', (ep.nama_rapat || 'kegiatan').replace(/\s+/g, '_') + '.ics');
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
      };

      detailModal.show();
    }
  });

  calendar.render();

  // ===== SIMPAN EVENT =====
  document.getElementById('btnSimpan').addEventListener('click', function () {
    const namaRapat     = document.getElementById('namaRapat').value.trim();
    const jenisKegiatan = document.getElementById('jenisKegiatan').value;
    const tim           = document.getElementById('tim').value;
    const ruangan       = document.getElementById('ruangan').value;
    const host          = document.getElementById('host').value;
    const start         = document.getElementById('start').value;
    const end           = document.getElementById('end').value;
    const kepala        = document.getElementById('kepala').checked ? 1 : 0;
    const rekam         = document.getElementById('rekam').checked ? 1 : 0;
    const alertEl       = document.getElementById('form-alert');

    if (!namaRapat || !jenisKegiatan || !tim || !start || !end) {
      alertEl.textContent = 'Nama kegiatan, jenis kegiatan, tim, waktu mulai dan selesai wajib diisi!';
      alertEl.classList.remove('d-none');
      return;
    }

    // Validasi kondisional berdasarkan jenis
    if ((jenisKegiatan === 'Rapat Offline' || jenisKegiatan === 'Rapat Hybrid') && !ruangan) {
      alertEl.textContent = 'Ruangan wajib diisi untuk ' + jenisKegiatan + '!';
      alertEl.classList.remove('d-none');
      return;
    }

    if ((jenisKegiatan === 'Rapat Online' || jenisKegiatan === 'Rapat Hybrid') && !host) {
      alertEl.textContent = 'Host Zoom wajib diisi untuk ' + jenisKegiatan + '!';
      alertEl.classList.remove('d-none');
      return;
    }

    // Validasi frontend: start harus < end
    if (new Date(start) >= new Date(end)) {
      alertEl.textContent = 'Waktu mulai harus lebih awal dari waktu selesai!';
      alertEl.classList.remove('d-none');
      return;
    }

    alertEl.classList.add('d-none');
    document.getElementById('btnSimpanText').textContent = 'Menyimpan...';
    document.getElementById('btnSimpanSpinner').classList.remove('d-none');
    this.disabled = true;

    const formData = new FormData();
    formData.append('nama_rapat',     namaRapat);
    formData.append('jenis_kegiatan', jenisKegiatan);
    formData.append('tim',            tim);
    formData.append('ruangan',        ruangan);
    formData.append('host_id',        host);
    formData.append('kepala',         kepala);
    formData.append('rekam',          rekam);
    formData.append('start',          start);
    formData.append('end',            end);
    formData.append(CSRF_NAME,        csrfHash);

    fetch(BASE_URL + 'kalender/store', {
      method: 'POST',
      body: formData,
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => {
      const newHash = r.headers.get('X-CSRF-TOKEN');
      if (newHash) csrfHash = newHash;
      return r.json();
    })
    .then(res => {
      if (res.status === 'success') {
        if (res.csrf_hash) csrfHash = res.csrf_hash;
        calendar.refetchEvents();
        refreshStatistik();
        bookingModal.hide();
      } else {
        const msgs = typeof res.message === 'object'
          ? Object.values(res.message).join('<br>')
          : res.message;
        alertEl.innerHTML = msgs;
        alertEl.classList.remove('d-none');
      }
    })
    .catch(() => {
      alertEl.textContent = 'Terjadi kesalahan. Silakan coba lagi.';
      alertEl.classList.remove('d-none');
    })
    .finally(() => {
      document.getElementById('btnSimpanText').textContent = 'Simpan';
      document.getElementById('btnSimpanSpinner').classList.add('d-none');
      document.getElementById('btnSimpan').disabled = false;
    });
  });

  // ===== HAPUS EVENT =====
  document.getElementById('btnHapus').addEventListener('click', function () {
    if (!currentEventId) return;
    if (!confirm('Yakin ingin menghapus kegiatan ini?')) return;

    fetch(BASE_URL + 'kalender/delete/' + currentEventId + '?' + CSRF_NAME + '=' + csrfHash, {
      method: 'DELETE',
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': csrfHash
      }
    })
    .then(r => r.json())
    .then(res => {
      if (res.status === 'success') {
        calendar.refetchEvents();
        refreshStatistik();
        detailModal.hide();
      } else {
        alert('Gagal menghapus: ' + res.message);
      }
    })
    .catch(() => alert('Terjadi kesalahan saat menghapus.'));
  });

  // ===== FILTER KEGIATAN/TIM/RUANGAN =====
  document.querySelectorAll('.kegiatan-filter, .tim-filter, .ruangan-filter').forEach(el => {
    el.addEventListener('change', function () {
      calendar.refetchEvents();
    });
  });

  // ===== SELECT ALL / UNSELECT ALL =====
  document.querySelectorAll('.select-all').forEach(el => {
    el.addEventListener('click', function() {
      const target = this.dataset.target;
      document.querySelectorAll(target).forEach(cb => {
        cb.checked = true;
      });
      calendar.refetchEvents();
    });
  });

  document.querySelectorAll('.unselect-all').forEach(el => {
    el.addEventListener('click', function() {
      const target = this.dataset.target;
      document.querySelectorAll(target).forEach(cb => {
        cb.checked = false;
      });
      calendar.refetchEvents();
    });
  });

  // ===== SEARCH FILTER =====
  document.querySelectorAll('.filter-search').forEach(el => {
    el.addEventListener('input', function() {
      const query = this.value.toLowerCase();
      const parent = this.closest('.dropdown-menu');
      parent.querySelectorAll('.filter-item').forEach(item => {
        const text = item.innerText.toLowerCase();
        item.style.display = text.includes(query) ? '' : 'none';
      });
    });
  });

  // ===== PILIH TAMPILAN =====
  document.querySelectorAll('.view-option').forEach(item => {
    item.addEventListener('click', function (e) {
      e.preventDefault();
      calendar.changeView(this.dataset.view);
      document.getElementById('currentViewLabel').textContent = this.textContent;
    });
  });

  // ===== VALIDASI REAL-TIME: KETERSEDIAAN RUANGAN & HOST =====
  function showAvailMsg(elId, msg, isError) {
    let el = document.getElementById(elId);
    if (!el) {
      el = document.createElement('div');
      el.id = elId;
      el.className = 'form-text mt-1';
      const parent = document.getElementById(
        elId === 'msg-ruangan' ? 'div_ruangan' : 'div_host'
      );
      if (parent) parent.appendChild(el);
    }
    el.textContent = msg;
    el.className = 'form-text mt-1 ' + (isError ? 'text-danger fw-semibold' : 'text-success');
  }

  function clearAvailMsg(elId) {
    const el = document.getElementById(elId);
    if (el) el.textContent = '';
  }

  function checkAvailability() {
    const start   = document.getElementById('start').value;
    const end     = document.getElementById('end').value;
    const ruangan = document.getElementById('ruangan').value;
    const hostId  = document.getElementById('host').value;

    if (!start || !end) return;

    // Validasi start < end langsung di sini juga
    if (new Date(start) >= new Date(end)) {
      document.getElementById('form-alert').textContent = 'Waktu mulai harus lebih awal dari waktu selesai!';
      document.getElementById('form-alert').classList.remove('d-none');
    } else {
      const alertEl = document.getElementById('form-alert');
      if (alertEl.textContent.includes('Waktu mulai')) {
        alertEl.classList.add('d-none');
      }
    }

    if (!ruangan && !hostId) return;

    const params = new URLSearchParams({ start, end });
    if (ruangan) params.append('ruangan', ruangan);
    if (hostId)  params.append('host_id', hostId);

    fetch(BASE_URL + 'kalender/check?' + params.toString())
      .then(r => r.json())
      .then(res => {
        if (res.available) {
          if (ruangan) showAvailMsg('msg-ruangan', '✅ Ruangan tersedia', false);
          if (hostId)  showAvailMsg('msg-host', '✅ Host tersedia', false);
        } else {
          if (res.errors?.ruangan) showAvailMsg('msg-ruangan', '⚠️ ' + res.errors.ruangan, true);
          else if (ruangan)        showAvailMsg('msg-ruangan', '✅ Ruangan tersedia', false);
          if (res.errors?.host)    showAvailMsg('msg-host', '⚠️ ' + res.errors.host, true);
          else if (hostId)         showAvailMsg('msg-host', '✅ Host tersedia', false);
        }
      })
      .catch(() => {});
  }

  // Debounce: cek setelah 600ms tidak ada perubahan
  function scheduleCheck() {
    clearTimeout(availabilityTimer);
    availabilityTimer = setTimeout(checkAvailability, 600);
  }

  ['start', 'end', 'ruangan', 'host'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.addEventListener('change', scheduleCheck);
  });

  // Reset availability messages saat modal dibuka
  document.getElementById('bookingModal').addEventListener('show.bs.modal', () => {
    ['msg-ruangan', 'msg-host'].forEach(id => clearAvailMsg(id));
  });
});
</script>
<?= $this->endSection() ?>