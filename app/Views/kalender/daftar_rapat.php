<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
  .badge-jenis { font-size: 0.78rem; }
  .table th { white-space: nowrap; }
  .page-header { border-left: 4px solid #0d6efd; padding-left: 12px; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mt-3 mb-3">
  <div class="page-header">
    <h4 class="mb-0"><i class="bi bi-camera-video-fill me-2 text-primary"></i>Daftar Rapat</h4>
    <small class="text-muted">Semua kegiatan rapat yang terjadwal</small>
  </div>
  <a href="<?= base_url('/') ?>" class="btn btn-outline-primary btn-sm">
    <i class="bi bi-calendar3 me-1"></i>Lihat Kalender
  </a>
</div>

<!-- Form Filter -->
<div class="card mb-4 shadow-sm border-0 bg-light">
  <div class="card-body">
    <form action="<?= base_url('daftar/rapat') ?>" method="get" class="row g-3 align-items-end">
      <div class="col-md-3">
        <label class="form-label fw-bold small">Jenis Rapat</label>
        <select name="jenis_kegiatan" class="form-select form-select-sm shadow-xs" onchange="this.form.submit()">
          <option value="">-- Semua Jenis --</option>
          <?php foreach ($jenis_kegiatan_list as $jk): ?>
            <?php if ($jk['nama'] === 'Perjalanan') continue; ?>
            <option value="<?= esc($jk['nama']) ?>" <?= $filters['jenis_kegiatan'] == $jk['nama'] ? 'selected' : '' ?>>
              <?= esc($jk['nama']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label fw-bold small">Tim</label>
        <select name="tim" class="form-select form-select-sm shadow-xs" onchange="this.form.submit()">
          <option value="">-- Semua Tim --</option>
          <?php foreach ($tim_list as $tim): ?>
            <option value="<?= esc($tim['nama']) ?>" <?= $filters['tim'] == $tim['nama'] ? 'selected' : '' ?>>
              <?= esc($tim['nama']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label fw-bold small">Ruangan</label>
        <select name="ruangan" class="form-select form-select-sm shadow-xs" onchange="this.form.submit()">
          <option value="">-- Semua Ruangan --</option>
          <?php foreach ($ruangan_list as $r): ?>
            <option value="<?= esc($r['nama']) ?>" <?= $filters['ruangan'] == $r['nama'] ? 'selected' : '' ?>>
              <?= esc($r['nama']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label fw-bold small">Host Zoom</label>
        <select name="host_id" class="form-select form-select-sm shadow-xs" onchange="this.form.submit()">
          <option value="">-- Semua Host --</option>
          <?php foreach ($zoom_list as $z): ?>
            <option value="<?= $z['id'] ?>" <?= $filters['host_id'] == $z['id'] ? 'selected' : '' ?>>
              <?= esc($z['nama']) ?> (<?= esc($z['email']) ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-1 text-md-end">
        <a href="<?= base_url('daftar/rapat') ?>" class="btn btn-secondary btn-sm w-100" title="Reset Filter">
          <i class="bi bi-arrow-counterclockwise"></i>
        </a>
      </div>
    </form>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover table-striped mb-0" id="tabelRapat">
        <thead class="table-dark">
          <tr>
            <th>#</th>
            <th>Nama Kegiatan</th>
            <th>Jenis</th>
            <th>Tim / Bagian</th>
            <th>Ruangan</th>
            <th>Host Zoom</th>
            <th>Mulai</th>
            <th>Selesai</th>
            <th>Kepala</th>
            <th>Rekam</th>
            <th>Pembuat</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($events)): ?>
          <tr>
            <td colspan="10" class="text-center py-4 text-muted">
              <i class="bi bi-inbox fs-2 d-block mb-2"></i>Belum ada data rapat.
            </td>
          </tr>
          <?php else: ?>
          <?php foreach ($events as $i => $e): ?>
          <tr>
            <td><?= $i + 1 ?></td>
            <td><strong><?= esc($e['nama_rapat']) ?></strong></td>
            <td>
              <?php
                $badgeMap = [
                  'Rapat Online'  => 'success',
                  'Rapat Offline' => 'primary',
                  'Rapat Hybrid'  => 'warning',
                ];
                $badge = $badgeMap[$e['jenis_kegiatan']] ?? 'secondary';
              ?>
              <span class="badge text-bg-<?= $badge ?> badge-jenis"><?= esc($e['jenis_kegiatan']) ?></span>
            </td>
            <td><?= esc($e['tim'] ?: '-') ?></td>
            <td><?= esc($e['ruangan'] ?: '-') ?></td>
            <td>
              <?php if ($e['host_email']): ?>
                <span title="<?= esc($e['host_email']) ?>">
                  <?= esc($e['host_nama'] ?: $e['host_email']) ?>
                </span>
              <?php else: ?>
                <span class="text-muted">-</span>
              <?php endif; ?>
            </td>
            <td><?= date('d M Y H:i', strtotime($e['start'])) ?></td>
            <td><?= date('d M Y H:i', strtotime($e['end'])) ?></td>
            <td class="text-center"><?= $e['kepala'] ? '<span class="text-success"><i class="bi bi-check-circle-fill"></i></span>' : '<span class="text-muted"><i class="bi bi-dash-circle"></i></span>' ?></td>
            <td class="text-center"><?= $e['rekam']  ? '<span class="text-success"><i class="bi bi-check-circle-fill"></i></span>' : '<span class="text-muted"><i class="bi bi-dash-circle"></i></span>' ?></td>
            <td><small><?= esc($e['creator_nama'] ?: 'Sistem') ?></small></td>
          </tr>
          <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
  <div class="card-footer text-muted small">
    Total: <strong><?= count($events) ?></strong> kegiatan rapat
  </div>
</div>

<?= $this->endSection() ?>
