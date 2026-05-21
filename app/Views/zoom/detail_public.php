<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Detail Zoom Meeting</h5>
                    <?php if ($canViewSensitive): ?>
                        <span class="badge bg-light text-dark">Owner</span>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th width="30%">Nama Rapat</th>
                                <td><strong><?= esc($row['nama_rapat']) ?></strong></td>
                            </tr>
                            <tr>
                                <th>Tim</th>
                                <td><?= esc($row['tim']) ?></td>
                            </tr>
                            <tr>
                                <th>Host</th>
                                <td>
                                    <?= esc($row['host_nama'] ?? $row['host_email']) ?>
                                    <br>
                                    <small class="text-muted"><?= esc($row['host_email']) ?></small>
                                </td>
                            </tr>
                            <tr>
                                <th>Dibuat Oleh</th>
                                <td>
                                    <?= esc($row['creator_nama']) ?>
                                    <br>
                                    <small class="text-muted"><?= esc($row['creator_email']) ?></small>
                                </td>
                            </tr>
                            <tr>
                                <th>Waktu Mulai</th>
                                <td>
                                    <strong>
                                        <?php
                                            $start = new \DateTime($row['start'], new \DateTimeZone('Asia/Jakarta'));
                                            echo $start->format('d-m-Y H:i') . ' WIB';
                                        ?>
                                    </strong>
                                </td>
                            </tr>
                            <tr>
                                <th>Waktu Selesai</th>
                                <td>
                                    <strong>
                                        <?php
                                            $end = new \DateTime($row['end'], new \DateTimeZone('Asia/Jakarta'));
                                            echo $end->format('d-m-Y H:i') . ' WIB';
                                        ?>
                                    </strong>
                                </td>
                            </tr>
                            <tr>
                                <th>Durasi</th>
                                <td>
                                    <?php
                                        $duration = ($end->getTimestamp() - $start->getTimestamp()) / 60;
                                        echo round($duration) . ' menit';
                                    ?>
                                </td>
                            </tr>
                            <?php if ($row['rekam']): ?>
                            <tr>
                                <th>Recording</th>
                                <td><span class="badge bg-info"><i class="fas fa-video"></i> Auto Recording Aktif</span></td>
                            </tr>
                            <?php endif; ?>

                            <?php if ($canViewSensitive): ?>
                                <tr class="table-info">
                                    <th colspan="2" class="text-center">
                                        <i class="fas fa-key me-2"></i>Informasi Zoom (Sensitif)
                                    </th>
                                </tr>
                                <tr>
                                    <th>Meeting ID</th>
                                    <td>
                                        <code><?= esc($row['zoom_meeting_id']) ?></code>
                                        <button class="btn btn-sm btn-outline-secondary ms-2"
                                                onclick="copyToClipboard('<?= esc($row['zoom_meeting_id']) ?>')">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Password</th>
                                    <td>
                                        <code><?= esc($row['zoom_password']) ?></code>
                                        <button class="btn btn-sm btn-outline-secondary ms-2"
                                                onclick="copyToClipboard('<?= esc($row['zoom_password']) ?>')">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Join URL</th>
                                    <td>
                                        <a href="<?= esc($row['join_url']) ?>" target="_blank" class="btn btn-sm btn-primary">
                                            <i class="fas fa-external-link-alt me-1"></i>Join
                                        </a>
                                        <button class="btn btn-sm btn-outline-secondary ms-2"
                                                onclick="copyToClipboard('<?= esc($row['join_url']) ?>')">
                                            <i class="fas fa-copy"></i> Copy Link
                                        </button>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <tr class="table-warning">
                                    <td colspan="2" class="text-center">
                                        <i class="fas fa-lock me-2"></i>
                                        Informasi Zoom hanya dapat dilihat oleh pemilik atau admin.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>

                    <?php if ($canViewSensitive && !empty($waText)): ?>
                    <div class="card bg-light mb-3">
                        <div class="card-body">
                            <h6 class="card-title"><i class="fab fa-whatsapp text-success me-2"></i>Bagikan ke WhatsApp</h6>
                            <textarea class="form-control" rows="6" readonly><?= esc($waText) ?></textarea>
                            <div class="mt-2">
                                <button class="btn btn-sm btn-success" onclick="copyToClipboard(<?= json_encode($waText) ?>)">
                                    <i class="fas fa-copy me-1"></i>Copy untuk WhatsApp
                                </button>
                                <a href="https://wa.me/?text=<?= rawurlencode($waText) ?>"
                                   target="_blank"
                                   class="btn btn-sm btn-success">
                                    <i class="fab fa-whatsapp me-1"></i>Share ke WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="d-grid gap-2 mt-4">
                        <?php if ($isOwner || $isAdmin): ?>
                            <a href="/zoom-requests/<?= $row['id'] ?>/edit" class="btn btn-warning">
                                <i class="fas fa-edit me-2"></i>Edit
                            </a>
                        <?php endif; ?>
                        <a href="/zoom-requests" class="btn btn-outline-secondary">
                            <i class="fas fa-list me-2"></i>Kembali ke Daftar
                        </a>
                        <a href="/kalender" class="btn btn-outline-primary">
                            <i class="fas fa-calendar me-2"></i>Lihat di Kalender
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        alert('Teks berhasil disalin!');
    }).catch(function(err) {
        console.error('Gagal menyalin: ', err);
        alert('Gagal menyalin. Silakan copy manual.');
    });
}
</script>
<?= $this->endSection() ?>
