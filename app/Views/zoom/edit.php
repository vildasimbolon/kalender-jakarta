<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-warning">
                    <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Zoom Meeting</h5>
                </div>
                <div class="card-body">
                    <?= form_open('zoom-requests/' . $row['id'] . '/update', ['class' => 'needs-validation', 'novalidate']) ?>

                    <div class="mb-3">
                        <label for="nama_rapat" class="form-label">Nama Rapat <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control <?= $validation && $validation->hasError('nama_rapat') ? 'is-invalid' : '' ?>"
                               id="nama_rapat"
                               name="nama_rapat"
                               value="<?= old('nama_rapat', $row['nama_rapat']) ?>"
                               required>
                        <?php if ($validation && $validation->hasError('nama_rapat')): ?>
                            <div class="invalid-feedback"><?= $validation->getError('nama_rapat') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="tim" class="form-label">Tim <span class="text-danger">*</span></label>
                        <select class="form-select <?= $validation && $validation->hasError('tim') ? 'is-invalid' : '' ?>"
                                id="tim"
                                name="tim"
                                required>
                            <option value="">-- Pilih Tim --</option>
                            <?php foreach ($tim_list as $tim): ?>
                                <option value="<?= esc($tim['nama']) ?>"
                                        <?= old('tim', $row['tim']) === $tim['nama'] ? 'selected' : '' ?>>
                                    <?= esc($tim['nama']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if ($validation && $validation->hasError('tim')): ?>
                            <div class="invalid-feedback"><?= $validation->getError('tim') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Host Zoom</label>
                        <input type="text"
                               class="form-control"
                               value="<?= esc($row['host_email'] ?? '') ?>"
                               disabled
                               title="Host tidak dapat diubah">
                        <small class="text-muted">Host Zoom tidak dapat diubah</small>
                    </div>

                    <div class="mb-3">
                        <label for="fungsi" class="form-label">Fungsi</label>
                        <input type="text"
                               class="form-control"
                               id="fungsi"
                               name="fungsi"
                               value="<?= old('fungsi') ?>"
                               placeholder="Keterangan tambahan (opsional)">
                    </div>

                    <?php
                        $start = new \DateTime($row['start'], new \DateTimeZone('Asia/Jakarta'));
                        $end = new \DateTime($row['end'], new \DateTimeZone('Asia/Jakarta'));
                    ?>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="start_date" class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                                <input type="date"
                                       class="form-control <?= $validation && $validation->hasError('start_date') ? 'is-invalid' : '' ?>"
                                       id="start_date"
                                       name="start_date"
                                       value="<?= old('start_date', $start->format('Y-m-d')) ?>"
                                       required>
                                <?php if ($validation && $validation->hasError('start_date')): ?>
                                    <div class="invalid-feedback"><?= $validation->getError('start_date') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="start_time" class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                                <input type="time"
                                       class="form-control <?= $validation && $validation->hasError('start_time') ? 'is-invalid' : '' ?>"
                                       id="start_time"
                                       name="start_time"
                                       value="<?= old('start_time', $start->format('H:i')) ?>"
                                       required>
                                <?php if ($validation && $validation->hasError('start_time')): ?>
                                    <div class="invalid-feedback"><?= $validation->getError('start_time') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="end_date" class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                                <input type="date"
                                       class="form-control <?= $validation && $validation->hasError('end_date') ? 'is-invalid' : '' ?>"
                                       id="end_date"
                                       name="end_date"
                                       value="<?= old('end_date', $end->format('Y-m-d')) ?>"
                                       required>
                                <?php if ($validation && $validation->hasError('end_date')): ?>
                                    <div class="invalid-feedback"><?= $validation->getError('end_date') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="end_time" class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                                <input type="time"
                                       class="form-control <?= $validation && $validation->hasError('end_time') ? 'is-invalid' : '' ?>"
                                       id="end_time"
                                       name="end_time"
                                       value="<?= old('end_time', $end->format('H:i')) ?>"
                                       required>
                                <?php if ($validation && $validation->hasError('end_time')): ?>
                                    <div class="invalid-feedback"><?= $validation->getError('end_time') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Auto Recording <span class="text-danger">*</span></label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input"
                                       type="radio"
                                       id="auto_record_ya"
                                       name="auto_record"
                                       value="Ya"
                                       <?= old('auto_record', $row['rekam'] ? 'Ya' : 'Tidak') === 'Ya' ? 'checked' : '' ?>
                                       required>
                                <label class="form-check-label" for="auto_record_ya">Ya</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input"
                                       type="radio"
                                       id="auto_record_tidak"
                                       name="auto_record"
                                       value="Tidak"
                                       <?= old('auto_record', $row['rekam'] ? 'Ya' : 'Tidak') === 'Tidak' ? 'checked' : '' ?>>
                                <label class="form-check-label" for="auto_record_tidak">Tidak</label>
                            </div>
                        </div>
                        <?php if ($validation && $validation->hasError('auto_record')): ?>
                            <div class="text-danger small"><?= $validation->getError('auto_record') ?></div>
                        <?php endif; ?>
                    </div>

                    <?php if ($row['zoom_meeting_id']): ?>
                    <div class="alert alert-info">
                        <strong>Info Zoom Meeting:</strong><br>
                        <small>Meeting ID: <?= esc($row['zoom_meeting_id']) ?></small><br>
                        <small>Password: <?= esc($row['zoom_password']) ?></small>
                    </div>
                    <?php endif; ?>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save me-2"></i>Simpan Perubahan
                        </button>
                        <a href="/zoom-requests/<?= $row['id'] ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>Batal
                        </a>
                    </div>

                    <?= form_close() ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Form validation
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
});
</script>
<?= $this->endSection() ?>
