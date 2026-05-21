<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-video me-2"></i>Daftar Zoom Meeting</h2>
        <a href="/zoom-requests/create" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Buat Baru
        </a>
    </div>

    <?php if (session()->get('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->get('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->get('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= session()->get('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (empty($rows)): ?>
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <p class="text-muted">Belum ada Zoom Meeting yang dibuat.</p>
                <a href="/zoom-requests/create" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Buat Sekarang
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="card shadow">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Rapat</th>
                                <th>Tim</th>
                                <th>Host</th>
                                <th>Waktu</th>
                                <th>Durasi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $row): ?>
                                <?php
                                    $start = new \DateTime($row['start'], new \DateTimeZone('Asia/Jakarta'));
                                    $end = new \DateTime($row['end'], new \DateTimeZone('Asia/Jakarta'));
                                    $duration = ($end->getTimestamp() - $start->getTimestamp()) / 60;
                                    $isOwner = ((int)$row['created_by'] === $viewerId);
                                    $isAdmin = ($viewerRole === 'admin');
                                    $canEdit = $isOwner || $isAdmin;
                                ?>
                                <tr>
                                    <td>
                                        <strong><?= esc($row['nama_rapat']) ?></strong>
                                        <?php if ($row['rekam']): ?>
                                            <span class="badge bg-info ms-1"><i class="fas fa-video"></i></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= esc($row['tim']) ?></td>
                                    <td>
                                        <?= esc($row['host_nama'] ?? $row['host_email']) ?>
                                        <br>
                                        <small class="text-muted"><?= esc($row['host_email']) ?></small>
                                    </td>
                                    <td>
                                        <small><?= $start->format('d-m-Y') ?></small><br>
                                        <strong><?= $start->format('H:i') ?></strong> -
                                        <strong><?= $end->format('H:i') ?></strong> WIB
                                    </td>
                                    <td><?= round($duration) ?> menit</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="/zoom-requests/<?= $row['id'] ?>"
                                               class="btn btn-info"
                                               title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php if ($canEdit): ?>
                                                <a href="/zoom-requests/<?= $row['id'] ?>/edit"
                                                   class="btn btn-warning"
                                                   title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="/kalender" class="btn btn-outline-secondary">
            <i class="fas fa-calendar me-2"></i>Lihat di Kalender
        </a>
    </div>
</div>
<?= $this->endSection() ?>
