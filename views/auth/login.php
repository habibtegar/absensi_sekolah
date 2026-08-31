<?php
/**
 * File: views/auth/login.php
 * Fungsi: Halaman login utama — modern & responsive
 */

// Ambil pesan error jika ada dari session
if (session_status() === PHP_SESSION_NONE) session_start();
$error = $_SESSION['login_error'] ?? null;
unset($_SESSION['login_error']);

if (!$error && isset($_GET['err'])) {
    $error = "Login gagal. Silakan periksa kembali data Anda.";
}

// Jika sudah login, langsung ke dashboard
if (isset($_SESSION['user_id'])) {
    $role = $_SESSION['user_role'] ?? 'siswa';
    header('Location: ' . BASE_URL . '/dashboard/' . $role);
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login — <?= APP_NAME ?></title>

  <!-- Google Fonts: Inter -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  
  <!-- Bootstrap 5.3 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />

  <style>
    :root {
      --primary: #4f46e5;
      --primary-dark: #4338ca;
      --accent: #7c3aed;
      --bg-gradient: linear-gradient(135deg, #f5f3ff 0%, #ede9fe 100%);
      --card-bg: rgba(255, 255, 255, 0.95);
      --text-main: #1e1b4b;
      --text-muted: #64748b;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: var(--bg-gradient);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--text-main);
      overflow-x: hidden;
      padding: 1.5rem;
    }

    /* Background Shapes */
    .shape {
      position: fixed;
      z-index: 0;
      filter: blur(80px);
      opacity: 0.4;
      pointer-events: none;
    }
    .shape-1 { width: 400px; height: 400px; background: var(--primary); top: -100px; left: -100px; border-radius: 50%; }
    .shape-2 { width: 300px; height: 300px; background: var(--accent); bottom: -50px; right: -50px; border-radius: 50%; }

    .login-wrapper {
      position: relative;
      z-index: 1;
      width: 100%;
      max-width: 440px;
    }

    .login-card {
      background: var(--card-bg);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.8);
      border-radius: 28px;
      padding: 2.5rem 2.25rem;
      box-shadow: 0 25px 50px -12px rgba(79, 70, 229, 0.15);
      animation: fadeInScale 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }

    @keyframes fadeInScale {
      from { opacity: 0; transform: scale(0.95) translateY(10px); }
      to { opacity: 1; transform: scale(1) translateY(0); }
    }

    .brand-section {
      text-align: center;
      margin-bottom: 2rem;
    }

    .logo-box {
      width: 72px;
      height: 72px;
      border-radius: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 1.25rem;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
      overflow: hidden;
      border: 2px solid rgba(255, 255, 255, 0.8);
      background: #f8fafc;
    }
    .logo-box img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 18px;
    }

    .brand-section h1 {
      font-size: 1.6rem;
      font-weight: 800;
      letter-spacing: -0.5px;
      margin-bottom: 0.25rem;
    }

    .brand-section p {
      font-size: 0.88rem;
      color: var(--text-muted);
    }

    /* Form Styles */
    .form-label {
      font-size: 0.75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      color: var(--text-muted);
      margin-bottom: 0.5rem;
      display: block;
    }

    .input-group-modern {
      position: relative;
      margin-bottom: 1.25rem;
    }

    .input-icon {
      position: absolute;
      left: 1.1rem;
      top: 50%;
      transform: translateY(-50%);
      color: var(--text-muted);
      font-size: 1.1rem;
      transition: color 0.3s;
      z-index: 5;
    }

    .form-control-modern {
      width: 100%;
      padding: 0.75rem 1rem 0.75rem 3rem;
      background: #f8fafc;
      border: 1.5px solid #e2e8f0;
      border-radius: 14px;
      font-size: 0.95rem;
      transition: all 0.3s;
    }

    .form-control-modern:focus {
      background: #fff;
      border-color: var(--primary);
      box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
      outline: none;
    }

    .form-control-modern:focus + .input-icon {
      color: var(--primary);
    }

    .toggle-pass {
      position: absolute;
      right: 1.1rem;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: var(--text-muted);
      cursor: pointer;
      padding: 0;
      z-index: 5;
    }

    .btn-login {
      width: 100%;
      padding: 0.85rem;
      background: linear-gradient(135deg, var(--primary), var(--accent));
      color: white;
      border: none;
      border-radius: 14px;
      font-weight: 700;
      font-size: 1rem;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      transition: all 0.3s;
      box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3);
      cursor: pointer;
    }

    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 20px 25px -5px rgba(79, 70, 229, 0.4);
      filter: brightness(1.05);
    }

    .btn-login:active {
      transform: translateY(0);
    }

    .btn-login:disabled {
      opacity: 0.7;
      cursor: not-allowed;
    }

    .login-footer {
      text-align: center;
      font-size: 0.85rem;
      color: var(--text-muted);
    }

    .login-footer a {
      color: var(--primary);
      text-decoration: none;
      font-weight: 600;
    }

    .login-footer a:hover {
      text-decoration: underline;
    }

    /* Animation for loading spinner */
    .spinner {
      display: none;
      width: 1.2rem;
      height: 1.2rem;
      border: 3px solid rgba(255,255,255,0.3);
      border-radius: 50%;
      border-top-color: #fff;
      animation: spin 0.8s linear infinite;
    }

    @keyframes spin {
      to { transform: rotate(360deg); }
    }

    .hover-bg-light:hover {
      background-color: #f1f5f9 !important;
      padding-left: 1.25rem !important;
    }

    #siswaList::-webkit-scrollbar {
      width: 6px;
    }
    #siswaList::-webkit-scrollbar-track {
      background: #f1f5f9;
    }
    #siswaList::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 10px;
    }
    #siswaList::-webkit-scrollbar-thumb:hover {
      background: #94a3b8;
    }

  </style>
</head>
<body>

<div class="shape shape-1"></div>
<div class="shape shape-2"></div>

<div class="login-wrapper">
  <div class="login-card">
    
    <div class="brand-section">
      <div class="logo-box">
        <img src="<?= BASE_URL ?>/public/img/logo.png" alt="<?= APP_NAME ?>">
      </div>
      <h1><?= APP_NAME ?></h1>
      <p>Silakan masuk untuk melanjutkan</p>
    </div>

    <!-- Alert Error -->
    <?php if ($error): ?>
      <div class="alert alert-danger d-flex align-items-center" role="alert" style="font-size: .85rem; border-radius: 12px; margin-bottom: 1.5rem;">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <div><?= htmlspecialchars($error) ?></div>
      </div>
    <?php endif; ?>

    <!-- Nav Tabs -->
    <ul class="nav nav-pills nav-fill mb-4 p-1 bg-light rounded-pill border" id="loginTabs" role="tablist">
      <li class="nav-item">
        <button class="nav-link active rounded-pill fw-bold" id="admin-tab" data-bs-toggle="tab" data-bs-target="#admin" type="button" role="tab">Admin</button>
      </li>
      <li class="nav-item">
        <button class="nav-link rounded-pill fw-bold" id="guru-tab" data-bs-toggle="tab" data-bs-target="#guru" type="button" role="tab">Guru</button>
      </li>
      <li class="nav-item">
        <button class="nav-link rounded-pill fw-bold" id="siswa-tab" data-bs-toggle="tab" data-bs-target="#siswa" type="button" role="tab">Siswa</button>
      </li>
    </ul>

    <div class="tab-content">
      <!-- TAB ADMIN -->
      <div class="tab-pane fade show active" id="admin" role="tabpanel">
        <form id="loginForm" method="POST" action="<?= BASE_URL ?>/login/proses" novalidate>
          <input type="hidden" name="login_type" value="admin">
          <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <div class="input-group-modern">
              <i class="bi bi-person input-icon"></i>
              <input type="text" id="username" name="username" class="form-control-modern" placeholder="Masukkan username" required autocomplete="username" />
            </div>
          </div>

          <div class="mb-4">
            <label for="password" class="form-label">Password</label>
            <div class="input-group-modern">
              <i class="bi bi-lock input-icon"></i>
              <input type="password" id="password" name="password" class="form-control-modern" placeholder="••••••••" required autocomplete="current-password" />
              <button type="button" class="toggle-pass" id="togglePass">
                <i class="bi bi-eye" id="eyeIcon"></i>
              </button>
            </div>
          </div>

          <button type="submit" class="btn-login mb-2" id="btnLogin">
            <span class="spinner" id="btnSpinner"></span>
            <span id="btnText"><i class="bi bi-box-arrow-in-right me-1"></i> Masuk</span>
          </button>




        </form>
      </div>

      <!-- TAB GURU -->
      <div class="tab-pane fade" id="guru" role="tabpanel">
        <form id="loginFormGuru" method="POST" action="<?= BASE_URL ?>/login/proses" novalidate>
          <input type="hidden" name="login_type" value="guru">

          <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <div class="input-group-modern">
              <i class="bi bi-person input-icon"></i>
              <input type="text" id="usernameGuru" name="username" class="form-control-modern" placeholder="Masukkan username" required autocomplete="username" />
            </div>
          </div>

          <div class="mb-4">
            <label for="password" class="form-label">Password</label>
            <div class="input-group-modern">
              <i class="bi bi-lock input-icon"></i>
              <input type="password" id="passwordGuru" name="password" class="form-control-modern" placeholder="••••••••" required autocomplete="current-password" />
              <button type="button" class="toggle-pass" id="togglePassGuru">
                <i class="bi bi-eye" id="eyeIconGuru"></i>
              </button>
            </div>
          </div>

          <button type="submit" class="btn-login mb-2" id="btnLoginGuru">
            <span class="spinner" id="btnSpinnerGuru"></span>
            <span id="btnTextGuru"><i class="bi bi-box-arrow-in-right me-1"></i> Masuk</span>
          </button>
        </form>
      </div>

      <!-- TAB SISWA (CARI NAMA) -->
      <div class="tab-pane fade" id="siswa" role="tabpanel">
        <div class="mb-3">
          <label class="form-label">Cari Nama Anda</label>
          <div class="input-group-modern mb-2">
            <i class="bi bi-search input-icon"></i>
            <input type="text" id="siswaSearch" class="form-control-modern" placeholder="Ketik nama untuk mencari..." autocomplete="off">
          </div>
          
          <div id="siswaList" class="overflow-y-auto" style="max-height: 250px; border-radius: 14px; border: 1.5px solid #e2e8f0; background: #fff;">
            <?php foreach ($listSiswa as $s): ?>
              <form action="<?= BASE_URL ?>/login/proses" method="POST" class="siswa-item-form">
                <input type="hidden" name="login_type" value="siswa">
                <input type="hidden" name="user_id" value="<?= $s['user_id'] ?>">
                <button type="submit" class="w-100 text-start border-0 bg-transparent p-3 border-bottom hover-bg-light siswa-name-btn" style="transition: .2s">
                  <div class="d-flex align-items-center">
                    <div class="rounded-circle overflow-hidden me-3 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; border:1px solid rgba(99,102,241,0.25); background:#eef2ff;">
                      <?php if (!empty($s['foto'])): ?>
                        <img src="<?= BASE_URL ?>/public/uploads/siswa/<?= htmlspecialchars($s['foto']) ?>" alt="Foto Siswa" style="width:100%;height:100%;object-fit:cover;"/>
                      <?php else: ?>
                        <i class="bi bi-person-fill" style="color:#4f46e5;"></i>
                      <?php endif; ?>
                    </div>
                    <span class="fw-medium text-dark"><?= htmlspecialchars($s['nama']) ?></span>

                  </div>
                </button>
              </form>
            <?php endforeach; ?>
            <?php if (empty($listSiswa)): ?>
              <div class="p-4 text-center text-muted small">Data siswa tidak ditemukan.</div>
            <?php endif; ?>
          </div>
        </div>
        <p class="text-center small text-muted">Klik nama Anda untuk masuk ke sistem.</p>
      </div>
    </div>

    <!-- Footer -->
    <div class="login-footer mt-4">
      &copy; <?= date('Y') ?> <?= APP_NAME ?> &mdash; <?= SCHOOL_NAME ?>
    </div>

  </div><!-- /.login-card -->
</div><!-- /.login-wrapper -->

<!-- Bootstrap 5.3 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
  const togglePass = document.getElementById('togglePass');
  const password = document.getElementById('password');
  const eyeIcon = document.getElementById('eyeIcon');
  const loginForm = document.getElementById('loginForm');
  const btnLogin = document.getElementById('btnLogin');
  const btnSpinner = document.getElementById('btnSpinner');
  const btnText = document.getElementById('btnText');

  // Toggle tampilkan/sembunyikan password (ADMIN)
  togglePass?.addEventListener('click', function () {
    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
    password.setAttribute('type', type);
    eyeIcon.classList.toggle('bi-eye');
    eyeIcon.classList.toggle('bi-eye-slash');
  });

  // Toggle tampilkan/sembunyikan password (GURU)
  const togglePassGuru = document.getElementById('togglePassGuru');
  const passwordGuru = document.getElementById('passwordGuru');
  const eyeIconGuru = document.getElementById('eyeIconGuru');
  togglePassGuru?.addEventListener('click', function () {
    const type = passwordGuru.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordGuru.setAttribute('type', type);
    eyeIconGuru.classList.toggle('bi-eye');
    eyeIconGuru.classList.toggle('bi-eye-slash');
  });


  // Filter pencarian nama siswa
  const siswaSearch = document.getElementById('siswaSearch');
  const siswaList = document.getElementById('siswaList');
  const siswaItems = document.querySelectorAll('.siswa-item-form');

  if (siswaSearch) {
    siswaSearch.addEventListener('input', function() {
      const q = this.value.toLowerCase();
      siswaItems.forEach(item => {
        const name = item.querySelector('.fw-medium').textContent.toLowerCase();
        if (name.includes(q)) {
          item.style.display = 'block';
        } else {
          item.style.display = 'none';
        }
      });
    });
  }

  // Animasi saat submit (ADMIN)
  loginForm?.addEventListener('submit', function (e) {
    const userEl = document.getElementById('username');
    const userVal = userEl?.value?.trim() ?? '';
    const passVal = password.value.trim();

    if (!userVal || !passVal) {
      e.preventDefault();
      alert('Username dan password harus diisi.');
      return;
    }

    btnSpinner.style.display = 'block';
    btnText.style.opacity = '0';
    btnLogin.disabled = true;
  });

  // Animasi saat submit (GURU)
  const loginFormGuru = document.getElementById('loginFormGuru');
  const btnLoginGuru = document.getElementById('btnLoginGuru');
  const btnSpinnerGuru = document.getElementById('btnSpinnerGuru');
  const btnTextGuru = document.getElementById('btnTextGuru');
  loginFormGuru?.addEventListener('submit', function (e) {
    const userEl = document.getElementById('usernameGuru');
    const userVal = userEl?.value?.trim() ?? '';
    const passVal = passwordGuru.value.trim();

    if (!userVal || !passVal) {
      e.preventDefault();
      alert('Username dan password harus diisi.');
      return;
    }

    btnSpinnerGuru.style.display = 'block';
    btnTextGuru.style.opacity = '0';
    btnLoginGuru.disabled = true;
  });


  // Handle klik pada tombol nama siswa (loading state)
  document.querySelectorAll('.siswa-name-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      this.innerHTML = '<div class="p-3 text-center"><span class="spinner-border spinner-border-sm text-primary"></span> Memproses...</div>';
      this.classList.add('disabled');
    });
  });

  // Hapus alert otomatis setelah 5 detik
  const alertEl = document.querySelector('.alert');
  if (alertEl) {
    setTimeout(() => {
      alertEl.style.transition = 'opacity 0.5s ease';
      alertEl.style.opacity = '0';
      setTimeout(() => alertEl.remove(), 500);
    }, 5000);
  }
</script>

</body>
</html>
