<?php
/**
 * File: views/layouts/sidebar.php
 * Fungsi: Sidebar navigasi — menu berubah sesuai role user
 */
require_once __DIR__ . '/../../app/controllers/AuthController.php';
AuthController::requireLogin();
$user = AuthController::user();
$role = $user['role'];

// Tentukan halaman aktif berdasarkan URL
$currentPath = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

function isActive(string $path): string {
    global $currentPath;
    // Bersihkan base path agar tidak mengganggu pencocokan (kasus: absensi_sekolah mengandung kata 'absensi')
    $cleanPath = str_replace('absensi_sekolah/', '', $currentPath);
    $cleanPath = trim($cleanPath, '/');
    $targetPath = trim($path, '/');
    
    // Jika path target kosong (dashboard), cek eksak
    if ($targetPath === 'dashboard/admin' || $targetPath === 'dashboard/guru' || $targetPath === 'dashboard/siswa') {
        return ($cleanPath === $targetPath) ? 'active' : '';
    }
    
    // Untuk menu lain, cek apakah cleanPath diawali dengan targetPath (misal: siswa/edit tetap aktifkan menu siswa)
    return (str_starts_with($cleanPath, $targetPath)) ? 'active' : '';
}

// Menu per role
$menus = [
    'admin' => [
        ['icon'=>'bi-speedometer2',   'label'=>'Dashboard',      'url'=>'dashboard/admin'],
        ['icon'=>'bi-person-badge',   'label'=>'Data Guru',      'url'=>'guru'],
        ['icon'=>'bi-people-fill',    'label'=>'Data Siswa',     'url'=>'siswa'],
        ['icon'=>'bi-calendar-check', 'label'=>'Absensi',        'url'=>'absensi'],
        ['icon'=>'bi-file-earmark-bar-graph','label'=>'Laporan', 'url'=>'laporan'],
        ['icon'=>'bi-person-gear',    'label'=>'Pengguna',       'url'=>'users'],
    ],
    'guru' => [
        ['icon'=>'bi-speedometer2',   'label'=>'Dashboard',  'url'=>'dashboard/guru'],
        ['icon'=>'bi-people-fill',    'label'=>'Data Siswa', 'url'=>'siswa'],
        ['icon'=>'bi-file-earmark-bar-graph','label'=>'Laporan','url'=>'laporan'],
    ],

    'siswa' => [
        ['icon'=>'bi-speedometer2',   'label'=>'Dashboard',      'url'=>'dashboard/siswa'],
        ['icon'=>'bi-calendar2-check','label'=>'Kehadiran Saya', 'url'=>'absensi/saya'],
    ],
];
$currentMenu = $menus[$role] ?? $menus['siswa'];
?>

<!-- SIDEBAR OVERLAY -->
<div class="overlay" id="overlay"></div>

<!-- SIDEBAR -->
<nav id="sb" class="sb">
  <!-- Logo -->
  <div class="sb-brand">
    <div class="sb-logo">
      <img src="<?= BASE_URL ?>/public/img/logo.png" alt="<?= APP_NAME ?>" class="sb-logo-img">
    </div>
    <div class="sb-brand-txt">
      <span class="t1"><?= APP_NAME ?></span>
      <span class="t2"><?= SCHOOL_NAME ?></span>
    </div>
  </div>

  <div class="sb-section">Menu Navigasi</div>

  <!-- Menu navigasi -->
  <ul class="sb-nav">
    <?php foreach ($currentMenu as $menu): ?>
      <li>
        <a
          href="<?= BASE_URL ?>/<?= $menu['url'] ?>"
          class="<?= isActive($menu['url']) ?>"
        >
          <i class="bi <?= $menu['icon'] ?>"></i>
          <span><?= $menu['label'] ?></span>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>

  <!-- Info user di bawah -->
  <div class="sb-user">
    <div style="flex:1; min-width:0;">
      <div class="sb-uname"><?= htmlspecialchars($user['nama']) ?></div>
      <span class="sb-urole"><?= ucfirst($role) ?></span>
    </div>
    <a href="<?= BASE_URL ?>/logout" class="sb-logout" title="Logout" onclick="return confirm('Yakin logout?')">
      <i class="bi bi-door-open"></i>
    </a>
  </div>
</nav>
<!-- END SIDEBAR -->
