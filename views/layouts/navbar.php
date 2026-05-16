<?php
/**
 * File: views/layouts/navbar.php
 * Fungsi: Topbar/navbar atas halaman dashboard
 *
 * Variabel yang bisa diset:
 *   $breadcrumb = [['label'=>'Home','url'=>'dashboard'], ['label'=>'Siswa']]
 */
$breadcrumb = $breadcrumb ?? [];
$user = AuthController::user();
?>

<!-- TOPBAR -->
<nav class="tb" id="tb">
  <button class="tb-toggle" id="togBtn" aria-label="Toggle sidebar" type="button"><i class="bi bi-list"></i></button>

  
  <span class="tb-title">
    <?php if (!empty($breadcrumb)): ?>
      <?= htmlspecialchars(end($breadcrumb)['label']) ?>
    <?php else: ?>
      Dashboard
    <?php endif; ?>
  </span>

  <div class="tb-right">
    <div class="tb-date d-none d-lg-flex">
      <i class="bi bi-calendar3"></i>
      <span><?= date('d M Y') ?></span>
    </div>

    <div class="dropdown">
      <button class="tb-user-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <div class="d-none d-md-block text-end me-2">
          <div class="tb-uname-top"><?= htmlspecialchars(explode(' ', $user['nama'])[0]) ?></div>
          <div style="font-size: 0.7rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase;"><?= $user['role'] ?></div>
        </div>
        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; font-weight: 700;">
          <?= strtoupper(substr($user['nama'], 0, 1)) ?>
        </div>
      </button>
      <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0" style="border-radius: 12px; min-width: 200px; padding: 0.75rem;">
        <li>
          <div class="px-3 py-2">
            <div class="fw-bold text-dark"><?= htmlspecialchars($user['nama']) ?></div>
            <div class="small text-muted"><?= ucfirst($user['role']) ?></div>
          </div>
        </li>
        <li><hr class="dropdown-divider opacity-50"></li>
        <li><a class="dropdown-item rounded-3 py-2 fw-600" href="<?= BASE_URL ?>/profile">
          <i class="bi bi-person-gear me-2"></i>Pengaturan Profil
        </a></li>
        <li><a class="dropdown-item rounded-3 py-2 text-danger fw-600" href="<?= BASE_URL ?>/logout" onclick="return confirm('Yakin logout?')">
          <i class="bi bi-door-open me-2"></i>Logout
        </a></li>
      </ul>
    </div>
  </div>
</nav>
<!-- END TOPBAR -->
