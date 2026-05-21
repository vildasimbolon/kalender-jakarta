<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0"><?= $title ?></h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Ketersediaan</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <!-- Filter Tanggal -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <form action="<?= base_url('ketersediaan') ?>" method="get" class="row align-items-end g-3">
                    <div class="col-md-4">
                        <label for="datepicker" class="form-label fw-bold"><i class="bi bi-calendar-event me-2"></i>Pilih Tanggal</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-calendar-date"></i></span>
                            <input type="text" id="datepicker" name="date" class="form-control border-start-0" value="<?= $date ?>" placeholder="Pilih tanggal...">
                            <button type="submit" class="btn btn-primary px-3 shadow-xs">
                                <i class="bi bi-search"></i>
                            </button>
                            <a href="<?= base_url('ketersediaan') ?>" class="btn btn-outline-secondary shadow-xs" title="Hari Ini">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-8 text-md-end pb-1">
                        <span class="text-muted small">Menampilkan ketersediaan pada: <strong class="text-dark bg-warning px-2 py-1 rounded"><?= date('l, d F Y', strtotime($date)) ?></strong></span>
                    </div>
                </form>
            </div>
        </div>

        <div class="row">
            <!-- TABEL RUANGAN -->
            <div class="col-lg-6">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-primary text-white d-flex align-items-center">
                        <i class="bi bi-building me-2"></i>
                        <h5 class="card-title mb-0">Ruang Rapat</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 40%">Nama Ruangan</th>
                                        <th>Status & Jadwal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($ruang_rapat_list as $ruang): ?>
                                    <tr>
                                        <td class="fw-semibold text-primary">
                                            <?= esc($ruang['nama']) ?>
                                        </td>
                                        <td>
                                            <?php if (isset($roomBookings[$ruang['nama']])): ?>
                                                <?php foreach ($roomBookings[$ruang['nama']] as $b): ?>
                                                    <div class="p-2 mb-2 rounded bg-light border-start border-4 border-danger shadow-xs">
                                                        <div class="d-flex justify-content-between align-items-start mb-1">
                                                            <span class="badge bg-danger">Booked</span>
                                                            <small class="text-muted fw-bold">
                                                                <?= date('H:i', strtotime($b['start'])) ?> - <?= date('H:i', strtotime($b['end'])) ?>
                                                            </small>
                                                        </div>
                                                        <div class="fw-bold small text-dark mb-1"><?= esc($b['nama_rapat']) ?></div>
                                                        <div class="text-muted" style="font-size: 0.75rem;">
                                                            <i class="bi bi-person me-1"></i> <?= esc($b['creator_nama']) ?>
                                                            <span class="mx-1">•</span>
                                                            <i class="bi bi-people me-1"></i> <?= esc($b['tim']) ?>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <span class="badge bg-success shadow-xs"><i class="bi bi-check-circle me-1"></i>Available</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TABEL ZOOM -->
            <div class="col-lg-6">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-success text-white d-flex align-items-center">
                        <i class="bi bi-camera-video me-2"></i>
                        <h5 class="card-title mb-0">Host Zoom</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 40%">Host (Email)</th>
                                        <th>Status & Jadwal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($zoom_hosts as $host): ?>
                                    <tr>
                                        <td class="fw-semibold text-success">
                                            <div class="mb-0"><?= esc($host['nama']) ?></div>
                                            <small class="text-muted d-block" style="font-size: 0.75rem;"><?= esc($host['email']) ?></small>
                                        </td>
                                        <td>
                                            <?php if (isset($zoomBookings[$host['id']])): ?>
                                                <?php foreach ($zoomBookings[$host['id']] as $b): ?>
                                                    <div class="p-2 mb-2 rounded bg-light border-start border-4 border-warning shadow-xs">
                                                        <div class="d-flex justify-content-between align-items-start mb-1">
                                                            <span class="badge bg-warning text-dark">Occupied</span>
                                                            <small class="text-muted fw-bold">
                                                                <?= date('H:i', strtotime($b['start'])) ?> - <?= date('H:i', strtotime($b['end'])) ?>
                                                            </small>
                                                        </div>
                                                        <div class="fw-bold small text-dark mb-1"><?= esc($b['nama_rapat']) ?></div>
                                                        <div class="text-muted" style="font-size: 0.75rem;">
                                                            <i class="bi bi-person me-1"></i> <?= esc($b['creator_nama']) ?>
                                                            <span class="mx-1">•</span>
                                                            <i class="bi bi-people me-1"></i> <?= esc($b['tim']) ?>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <span class="badge bg-success shadow-xs"><i class="bi bi-check-circle me-1"></i>Available</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .shadow-xs {
        box-shadow: 0 .125rem .25rem rgba(0,0,0,.075)!important;
    }
    .table-hover tbody tr:hover {
        background-color: rgba(0,0,0,.01);
    }
    .card-header {
        border-bottom: 0;
        padding: 1rem 1.25rem;
    }
    .form-select, .form-control {
        border-radius: 8px;
    }
    .badge {
        padding: 0.5em 0.8em;
        font-weight: 500;
        border-radius: 6px;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        flatpickr("#datepicker", {
            locale: "id",
            dateFormat: "Y-m-d",
            altInput: true,
            altFormat: "d F Y",
            allowInput: true,
            onChange: function(selectedDates, dateStr, instance) {
                if (dateStr) {
                    instance.element.form.submit();
                }
            }
        });
    });
</script>
<?= $this->endSection() ?>
