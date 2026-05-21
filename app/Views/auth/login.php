<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Login | Kalender BPS DKI Jakarta</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="<?= base_url('public/images/logo.png') ?>" type="image/png">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <!-- Bootstrap 5 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    * { font-family: 'Inter', sans-serif; }

    body {
      min-height: 100vh;
      background: linear-gradient(135deg, #003087 0%, #0060b9 45%, #009ee3 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1rem;
    }

    .login-wrapper {
      width: 100%;
      max-width: 440px;
    }

    .logo-area {
      text-align: center;
      margin-bottom: 2rem;
    }

    .logo-circle {
      width: 80px;
      height: 80px;
      background: rgba(255,255,255,0.2);
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1rem;
      backdrop-filter: blur(10px);
      border: 2px solid rgba(255,255,255,0.3);
    }

    .logo-circle img {
      width: 120px;
      height: 120px;
      object-fit: contain;
    }

    .logo-area h1 {
      color: #fff;
      font-size: 1.5rem;
      font-weight: 700;
      margin-bottom: 0.25rem;
      line-height: 1.3;
    }

    .logo-area p {
      color: rgba(255,255,255,0.8);
      font-size: 0.9rem;
      margin: 0;
    }

    .card-login {
      background: #fff;
      border-radius: 20px;
      padding: 2.25rem 2.5rem;
      box-shadow: 0 25px 60px rgba(0,0,0,0.25);
    }

    .card-login h2 {
      font-size: 1.25rem;
      font-weight: 600;
      color: #1a2b4a;
      margin-bottom: 0.25rem;
    }

    .card-login p.sub {
      color: #64748b;
      font-size: 0.875rem;
      margin-bottom: 1.75rem;
    }

    .form-label {
      font-weight: 500;
      font-size: 0.875rem;
      color: #374151;
    }

    .form-control {
      border-radius: 10px;
      border: 1.5px solid #e2e8f0;
      padding: 0.65rem 1rem;
      font-size: 0.9rem;
      transition: border-color .2s, box-shadow .2s;
    }

    .form-control:focus {
      border-color: #0060b9;
      box-shadow: 0 0 0 3px rgba(0,96,185,0.12);
    }

    .input-group .input-group-text {
      border-radius: 10px 0 0 10px;
      border: 1.5px solid #e2e8f0;
      border-right: none;
      background: #f8fafc;
      color: #64748b;
    }

    .input-group .form-control {
      border-radius: 0 10px 10px 0;
    }

    .btn-login {
      background: linear-gradient(135deg, #003087, #0060b9);
      border: none;
      border-radius: 10px;
      padding: 0.75rem;
      font-weight: 600;
      font-size: 0.95rem;
      letter-spacing: 0.3px;
      transition: opacity .2s, transform .1s;
    }

    .btn-login:hover {
      opacity: 0.92;
      transform: translateY(-1px);
    }

    .alert-error {
      background: #fef2f2;
      border: 1px solid #fecaca;
      border-radius: 10px;
      color: #991b1b;
      font-size: 0.875rem;
      padding: 0.75rem 1rem;
      margin-bottom: 1.25rem;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .info-box {
      background: #eff6ff;
      border: 1px solid #bfdbfe;
      border-radius: 10px;
      padding: 0.75rem 1rem;
      margin-top: 1.5rem;
      font-size: 0.8rem;
      color: #1e40af;
    }

    .footer-text {
      text-align: center;
      color: rgba(255,255,255,0.7);
      font-size: 0.75rem;
      margin-top: 1.5rem;
    }
  </style>
</head>
<body>
  <div class="login-wrapper">

    <!-- Logo & Judul -->
    <div class="logo-area">
      <div class="logo-circle">
        <img src="<?= base_url('public/images/logo.png') ?>" alt="Logo Kalender">
      </div>
      <h1>Kalender BPS<br>DKI Jakarta</h1>
      <p>Sistem Manajemen Kegiatan & Perjalanan</p>
    </div>

    <!-- Card Form Login -->
    <div class="card-login">
      <h2>Selamat Datang</h2>
      <p class="sub">Masuk menggunakan akun BPS Anda</p>

      <?php if (session()->getFlashdata('error')): ?>
      <div class="alert-error">
        <i class="bi bi-exclamation-circle-fill"></i>
        <?= esc(session()->getFlashdata('error')) ?>
      </div>
      <?php endif; ?>

      <form method="POST" action="<?= base_url('/login') ?>">
        <?= csrf_field() ?>

        <div class="mb-3">
          <label class="form-label" for="email">Email</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
            <input type="email" class="form-control" id="email" name="email"
                   value="<?= old('email') ?>"
                   placeholder="nama@bps.go.id" required autofocus>
          </div>
        </div>

        <div class="mb-4">
          <label class="form-label" for="password">Password</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
            <input type="password" class="form-control" id="password" name="password"
                   placeholder="Masukkan password" required>
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-login w-100 text-white">
          <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
        </button>
      </form>

      <div class="divider my-4 d-flex align-items-center">
        <span class="flex-grow-1 border-top"></span>
        <span class="px-3 text-muted small">ATAU</span>
        <span class="flex-grow-1 border-top"></span>
      </div>

      <a href="<?= base_url('/auth/sso') ?>" class="btn btn-outline-primary w-100 d-flex align-items-center justify-content-center py-2" style="border-radius: 10px;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="me-2">
          <path d="M12 2L2 7L12 12L22 7L12 2Z" fill="#003087"/>
          <path d="M2 17L12 22L22 17" stroke="#003087" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M2 12L12 17L22 12" stroke="#003087" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        Masuk dengan SSO BPS
      </a>
    </div>

    <div class="footer-text">
      &copy; <?= date('Y') ?> BPS Provinsi DKI Jakarta &mdash; Kalender Kegiatan
    </div>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
