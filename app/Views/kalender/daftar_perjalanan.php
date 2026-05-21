<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
  .table th { white-space: nowrap; }
  .page-header { border-left: 4px solid #dc3545; padding-left: 12px; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mt-3 mb-3">
  <div class="page-header">
    <h4 class="mb-0"><i class="bi bi-airplane-fill me-2 text-danger"></i>Daftar Kegiatan Luar Kantor</h4>
    <small class="text-muted">Semua kegiatan perjalanan yang terjadwal</small>
  </div>
  <a href="<?= base_url('/') ?>" class="btn btn-outline-danger btn-sm">
    <i class="bi bi-calendar3 me-1"></i>Lihat Kalender
  </a>
</div>

<div class="card shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover table-striped mb-0" id="tabelPerjalanan">
        <thead class="table-dark">
          <tr>
            <th>#</th>
            <th>Nama Kegiatan Luar Kantor</th>
            <th>Tim / Bagian</th>
            <th>Tanggal Berangkat</th>
            <th>Tanggal Kembali</th>
            <th>Durasi</th>
            <th>Kepala Ikut?</th>
            <th>Pembuat</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($events)): ?>
          <tr>
            <td colspan="7" class="text-center py-4 text-muted">
              <i class="bi bi-inbox fs-2 d-block mb-2"></i>Belum ada data kegiatan luar kantor.
            </td>
          </tr>
          <?php else: ?>
          <?php foreach ($events as $i => $e):
            $startTs = strtotime($e['start']);
            $endTs   = strtotime($e['end']);
            $durasi  = ceil(($endTs - $startTs) / 86400);
          ?>
          <tr>
            <td><?= $i + 1 ?></td>
            <td><strong><?= esc($e['nama_rapat']) ?></strong></td>
            <td><?= esc($e['tim'] ?: '-') ?></td>
            <td><?= date('d M Y', $startTs) ?></td>
            <td><?= date('d M Y', $endTs) ?></td>
            <td>
              <span class="badge text-bg-secondary"><?= $durasi ?> hari</span>
            </td>
            <td class="text-center">
              <?= $e['kepala']
                ? '<span class="badge text-bg-success"><i class="bi bi-check-lg me-1"></i>Ya</span>'
                : '<span class="badge text-bg-light text-muted">Tidak</span>'
              ?>
            </td>
            <td><small><?= esc($e['creator_nama'] ?: 'Sistem') ?></small></td>
          </tr>
          <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
  <div class="card-footer text-muted small">
    Total: <strong><?= count($events) ?></strong> kegiatan luar kantor
  </div>
</div>

<?= $this->endSection() ?>
