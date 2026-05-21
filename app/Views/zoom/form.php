<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-video me-2"></i>Request Zoom Meeting</h5>
                </div>
                <div class="card-body">
                    <?php if (session()->get('error')): ?>
                        <div class="alert alert-danger">
                            <?= session()->get('error') ?>
                        </div>
                    <?php endif; ?>

                    <?= form_open('zoom-requests/submit', ['class' => 'needs-validation', 'novalidate']) ?>

                    <div class="mb-3">
                        <label for="nama_rapat" class="form-label">Nama Rapat <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control <?= $validation && $validation->hasError('nama_rapat') ? 'is-invalid' : '' ?>"
                               id="nama_rapat"
                               name="nama_rapat"
                               value="<?= old('nama_rapat') ?>"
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
                                <option value="<?= esc($tim['nama']) ?>" <?= old('tim') === $tim['nama'] ? 'selected' : '' ?>>
                                    <?= esc($tim['nama']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if ($validation && $validation->hasError('tim')): ?>
                            <div class="invalid-feedback"><?= $validation->getError('tim') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="host" class="form-label">Host Zoom <span class="text-danger">*</span></label>
                        <select class="form-select <?= $validation && $validation->hasError('host') ? 'is-invalid' : '' ?>"
                                id="host"
                                name="host"
                                required>
                            <option value="">-- Pilih Host --</option>
                            <?php foreach ($zoom_hosts as $host): ?>
                                <option value="<?= esc($host['email']) ?>" <?= old('host') === $host['email'] ? 'selected' : '' ?>>
                                    <?= esc($host['nama']) ?> (<?= esc($host['email']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if ($validation && $validation->hasError('host')): ?>
                            <div class="invalid-feedback"><?= $validation->getError('host') ?></div>
                        <?php endif; ?>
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

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="start_date" class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                                <input type="date"
                                       class="form-control <?= $validation && $validation->hasError('start_date') ? 'is-invalid' : '' ?>"
                                       id="start_date"
                                       name="start_date"
                                       value="<?= old('start_date') ?>"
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
                                       value="<?= old('start_time') ?>"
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
                                       value="<?= old('end_date') ?>"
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
                                       value="<?= old('end_time') ?>"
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
                                       <?= old('auto_record') === 'Ya' ? 'checked' : '' ?>
                                       required>
                                <label class="form-check-label" for="auto_record_ya">Ya</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input"
                                       type="radio"
                                       id="auto_record_tidak"
                                       name="auto_record"
                                       value="Tidak"
                                       <?= old('auto_record') === 'Tidak' ? 'checked' : '' ?>>
                                <label class="form-check-label" for="auto_record_tidak">Tidak</label>
                            </div>
                        </div>
                        <?php if ($validation && $validation->hasError('auto_record')): ?>
                            <div class="text-danger small"><?= $validation->getError('auto_record') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <small>Email pemohon akan diambil dari akun yang sedang login.</small>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-2"></i>Submit Request
                        </button>
                        <a href="/zoom-requests" class="btn btn-outline-secondary">
                            <i class="fas fa-list me-2"></i>Lihat Daftar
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
    // Set min date to today
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('start_date').setAttribute('min', today);
    document.getElementById('end_date').setAttribute('min', today);

    // Auto-update end date when start date changes
    document.getElementById('start_date').addEventListener('change', function() {
        document.getElementById('end_date').value = this.value;
    });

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
