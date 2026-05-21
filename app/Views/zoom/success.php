<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow border-success">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-check-circle me-2"></i>Zoom Meeting Berhasil Dibuat</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-success">
                        <i class="fas fa-check me-2"></i>
                        Request Zoom Meeting Anda telah berhasil diproses.
                    </div>

                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th width="30%">Nama Rapat</th>
                                <td><?= esc($data['nama']) ?></td>
                            </tr>
                            <tr>
                                <th>Tim</th>
                                <td><?= esc($data['tim']) ?></td>
                            </tr>
                            <tr>
                                <th>Host</th>
                                <td><?= esc($data['host']) ?></td>
                            </tr>
                            <?php if (!empty($data['fungsi'])): ?>
                            <tr>
                                <th>Fungsi</th>
                                <td><?= esc($data['fungsi']) ?></td>
                            </tr>
                            <?php endif; ?>
                            <tr>
                                <th>Waktu Mulai</th>
                                <td><strong><?= esc($data['start']) ?></strong></td>
                            </tr>
                            <tr>
                                <th>Waktu Selesai</th>
                                <td><strong><?= esc($data['end']) ?></strong></td>
                            </tr>
                            <tr>
                                <th>Durasi</th>
                                <td><?= esc($data['durasi']) ?> menit</td>
                            </tr>
                            <tr>
                                <th>Meeting ID</th>
                                <td><code><?= esc($data['meeting_id']) ?></code></td>
                            </tr>
                            <tr>
                                <th>Password</th>
                                <td><code><?= esc($data['password']) ?></code></td>
                            </tr>
                            <tr>
                                <th>Join URL</th>
                                <td>
                                    <a href="<?= esc($data['join_url']) ?>" target="_blank" class="btn btn-sm btn-primary">
                                        <i class="fas fa-external-link-alt me-1"></i>Join Meeting
                                    </a>
                                    <button class="btn btn-sm btn-outline-secondary ms-1" onclick="copyToClipboard('<?= esc($data['join_url']) ?>')">
                                        <i class="fas fa-copy"></i> Copy
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="d-grid gap-2 mt-4">
                        <a href="/zoom-requests/<?= $data['id'] ?>" class="btn btn-info">
                            <i class="fas fa-eye me-2"></i>Lihat Detail
                        </a>
                        <a href="/zoom-requests" class="btn btn-outline-secondary">
                            <i class="fas fa-list me-2"></i>Kembali ke Daftar
                        </a>
                        <a href="/kalender" class="btn btn-outline-primary">
                            <i class="fas fa-calendar me-2"></i>Lihat di Kalender
                        </a>
                        <a href="/zoom-requests/create" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Buat Baru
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
        alert('Link berhasil disalin!');
    }).catch(function(err) {
        console.error('Gagal menyalin: ', err);
        alert('Gagal menyalin link. Silakan copy manual.');
    });
}
</script>
<?= $this->endSection() ?>
