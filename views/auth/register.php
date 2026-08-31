<?php
/**
 * File: views/auth/register.php
 * Fungsi: Halaman registrasi akun baru (tanpa perlu admin)
 */
$error   = $_SESSION['reg_error']   ?? null;
$success = $_SESSION['reg_success'] ?? null;
unset($_SESSION['reg_error'], $_SESSION['reg_success']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Daftar Akun — Sistem Absensi Sekolah</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
<style>
:root{--primary:#4f46e5;--accent:#7c3aed;--primary-light:#ede9fe;--text:#1e1b4b;--muted:#6b7280;--border:#e5e7eb;}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Inter',sans-serif;background:#f5f3ff;min-height:100vh;display:flex;align-items:center;justify-content:center;position:relative;overflow-x:hidden;padding:2rem 1rem}
body::before,body::after{content:'';position:fixed;border-radius:50%;filter:blur(80px);opacity:.4;pointer-events:none;z-index:0}
body::before{width:500px;height:500px;background:radial-gradient(circle,#a78bfa,#7c3aed);top:-120px;left:-120px}
body::after{width:400px;height:400px;background:radial-gradient(circle,#6366f1,#4f46e5);bottom:-100px;right:-80px}

.wrapper{position:relative;z-index:1;width:100%;max-width:460px}

.card{background:#fff;border-radius:24px;box-shadow:0 20px 60px rgba(79,70,229,.15);padding:2.25rem 2rem;border:1px solid rgba(255,255,255,.8);animation:slideUp .5s cubic-bezier(.16,1,.3,1) both}
@keyframes slideUp{from{opacity:0;transform:translateY(28px)}to{opacity:1;transform:translateY(0)}}

.logo{width:64px;height:64px;border-radius:18px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;box-shadow:0 8px 24px rgba(0,0,0,.15);overflow:hidden;border:2px solid #fff;background:#f8fafc}
.logo img{width:100%;height:100%;object-fit:cover;border-radius:16px}
.logo i{font-size:1.8rem;color:#fff}

h1{font-size:1.4rem;font-weight:700;color:var(--text);text-align:center;margin-bottom:.2rem}
.sub{font-size:.82rem;color:var(--muted);text-align:center;margin-bottom:1.5rem}

.form-label{font-size:.75rem;font-weight:700;color:var(--text);text-transform:uppercase;letter-spacing:.3px;margin-bottom:.35rem;display:block}

.input-group-text{background:var(--primary-light);border:1.5px solid var(--border);border-right:none;color:var(--primary)}
.form-control,.form-select{border:1.5px solid var(--border);border-left:none;font-size:.88rem;padding:.6rem .9rem;transition:border-color .2s,box-shadow .2s}
.form-control:focus,.form-select:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(79,70,229,.12);outline:none}
.form-select{border-left:1.5px solid var(--border)!important}

/* Role selector cards */
.role-options{display:flex;gap:.75rem;margin-bottom:1.25rem}
.role-opt{flex:1;border:2px solid var(--border);border-radius:12px;padding:.65rem .5rem;text-align:center;cursor:pointer;transition:.2s;position:relative}
.role-opt:hover{border-color:var(--primary);background:var(--primary-light)}
.role-opt input{position:absolute;opacity:0;width:0;height:0}
.role-opt.selected{border-color:var(--primary);background:var(--primary-light)}
.role-opt i{font-size:1.3rem;display:block;margin-bottom:.3rem;color:var(--muted)}
.role-opt.selected i{color:var(--primary)}
.role-opt span{font-size:.75rem;font-weight:600;color:var(--muted)}
.role-opt.selected span{color:var(--primary)}

.btn-reg{background:linear-gradient(135deg,var(--primary),var(--accent));color:#fff;border:none;border-radius:12px;font-size:.92rem;font-weight:600;padding:.72rem;width:100%;margin-top:.5rem;transition:.2s;box-shadow:0 4px 16px rgba(79,70,229,.35)}
.btn-reg:hover{opacity:.9;transform:translateY(-1px)}

.alert-success{background:#f0fdf4;border:1.5px solid #86efac;color:#166534;border-radius:12px;padding:.75rem 1rem;font-size:.85rem;display:flex;align-items:center;gap:.5rem;margin-bottom:1rem}
.alert-error{background:#fef2f2;border:1.5px solid #fca5a5;color:#b91c1c;border-radius:12px;padding:.75rem 1rem;font-size:.85rem;display:flex;align-items:center;gap:.5rem;margin-bottom:1rem}

.back-link{text-align:center;margin-top:1rem;font-size:.8rem;color:var(--muted)}
.back-link a{color:var(--primary);font-weight:600;text-decoration:none}
.back-link a:hover{text-decoration:underline}
.err-msg{font-size:.75rem;color:#dc2626;margin-top:.25rem;display:none}
</style>
</head>
<body>

<div class="wrapper">
<div class="card">

  <div class="logo"><img src="<?= BASE_URL ?>/public/img/logo.png" alt="<?= APP_NAME ?>"></div>
  <h1>Buat Akun Baru</h1>
  <p class="sub">Daftar untuk mengakses Sistem Absensi Sekolah</p>

  <!-- Alert -->
  <?php if ($success): ?>
    <div class="alert-success">
      <i class="bi bi-check-circle-fill"></i>
      <?= htmlspecialchars($success) ?>
      <a href="<?= BASE_URL ?>/login" style="margin-left:auto;font-weight:600;color:#166534">Login →</a>
    </div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="alert-error"><i class="bi bi-exclamation-circle-fill"></i><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form id="regForm" method="POST" action="<?= BASE_URL ?>/register/proses" novalidate>

    <!-- Pilih Role -->
    <div class="mb-3">
      <div class="form-label">Daftar sebagai</div>
      <div class="role-options">
        <label class="role-opt selected" id="opt-admin">
          <input type="radio" name="role" value="admin" checked onchange="selectRole(this)"/>
          <i class="bi bi-shield-fill-check"></i>
          <span>Admin</span>
        </label>
        <label class="role-opt" id="opt-guru">
          <input type="radio" name="role" value="guru" onchange="selectRole(this)"/>
          <i class="bi bi-person-badge-fill"></i>
          <span>Guru</span>
        </label>
        <label class="role-opt" id="opt-siswa">
          <input type="radio" name="role" value="siswa" onchange="selectRole(this)"/>
          <i class="bi bi-mortarboard-fill"></i>
          <span>Siswa</span>
        </label>
      </div>
    </div>

    <!-- Nama Lengkap -->
    <div class="mb-3">
      <label class="form-label" for="nama">Nama Lengkap</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
        <input type="text" id="nama" name="nama" class="form-control"
              placeholder="Masukkan nama lengkap" maxlength="100" required
              value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"/>
      </div>
      <div class="err-msg" id="errNama">Nama tidak boleh kosong.</div>
    </div>

    <!-- Username -->
    <div class="mb-3">
      <label class="form-label" for="username">Username</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-at"></i></span>
        <input type="text" id="username" name="username" class="form-control"
               placeholder="Buat username unik" maxlength="50" required
               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"/>
      </div>
      <div class="err-msg" id="errUsername">Username tidak boleh kosong (min 4 karakter).</div>
    </div>

    <!-- Email -->
    <div class="mb-3">
      <label class="form-label" for="email">Email</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
        <input type="email" id="email" name="email" class="form-control"
               placeholder="email@contoh.com" maxlength="100"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"/>
      </div>
    </div>

    <!-- Jenis Kelamin -->
    <div class="mb-3">
      <label class="form-label">Jenis Kelamin</label>
      <div class="d-flex gap-3 mt-1">
        <div class="form-check">
          <input class="form-check-input" type="radio" name="jenis_kelamin" id="jkL" value="L" checked>
          <label class="form-check-label" for="jkL">Laki-laki</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="jenis_kelamin" id="jkP" value="P">
          <label class="form-check-label" for="jkP">Perempuan</label>
        </div>
      </div>
    </div>

    <!-- Password -->
    <div class="mb-3">
      <label class="form-label" for="password">Password</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
        <input type="password" id="password" name="password" class="form-control"
               placeholder="Min. 6 karakter" maxlength="255" required/>
        <button type="button" id="togglePass"
                style="border:1.5px solid var(--border);border-left:none;background:var(--primary-light);color:var(--primary);padding:.5rem .75rem;cursor:pointer;border-radius:0 8px 8px 0">
          <i class="bi bi-eye-fill" id="eyeIcon"></i>
        </button>
      </div>
      <div class="err-msg" id="errPass">Password minimal 6 karakter.</div>
    </div>

    <!-- Konfirmasi Password -->
    <div class="mb-3">
      <label class="form-label" for="password_confirm">Konfirmasi Password</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
        <input type="password" id="password_confirm" name="password_confirm" class="form-control"
               placeholder="Ulangi password" maxlength="255" required/>
      </div>
      <div class="err-msg" id="errPassConf">Password tidak cocok.</div>
    </div>

    <button type="submit" class="btn-reg" id="btnReg">
      <i class="bi bi-person-check-fill me-1"></i> Buat Akun
    </button>
  </form>

  <div class="back-link">
    Sudah punya akun? <a href="<?= BASE_URL ?>/login">Login di sini</a>
  </div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Role selector
function selectRole(radio) {
  document.querySelectorAll('.role-opt').forEach(el => el.classList.remove('selected'));
  radio.closest('.role-opt').classList.add('selected');
}

// Toggle password visibility
document.getElementById('togglePass').addEventListener('click', () => {
  const p = document.getElementById('password');
  const i = document.getElementById('eyeIcon');
  p.type = p.type === 'password' ? 'text' : 'password';
  i.className = p.type === 'password' ? 'bi bi-eye-fill' : 'bi bi-eye-slash-fill';
});

// Validasi form
document.getElementById('regForm').addEventListener('submit', function(e) {
  let ok = true;
  const show = (id, msg, err) => {
    const el = document.getElementById(id);
    el.textContent = msg;
    el.style.display = err ? 'block' : 'none';
    if (err) ok = false;
  };

  const nama    = document.getElementById('nama').value.trim();
  const uname   = document.getElementById('username').value.trim();
  const pass    = document.getElementById('password').value;
  const passConf= document.getElementById('password_confirm').value;
  const role    = document.querySelector('input[name="role"]:checked').value;

  show('errNama',    'Nama tidak boleh kosong.',          !nama);
  show('errUsername','Username minimal 4 karakter.',      uname.length < 4);
  show('errPass',    'Password minimal 6 karakter.',      pass.length < 6);
  show('errPassConf','Password dan konfirmasi tidak cocok.', pass !== passConf);

  if (!ok) e.preventDefault();
  else {
    document.getElementById('btnReg').disabled = true;
    document.getElementById('btnReg').innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
  }
});
</script>
</body>
</html>
