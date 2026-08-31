<?php
/**
 * File: views/profile/index.php
 */
$fullUser = db_fetch_one(db_query("SELECT * FROM users WHERE id=?", "i", [$_SESSION['user_id']]));
?>
<?php
$pageTitle = 'Profil Saya';
require_once VIEW_PATH . 'layouts/header.php';
?>
    <?php require_once VIEW_PATH . 'layouts/sidebar.php'; ?>
    <?php 
    $breadcrumb = [['label' => 'Profil Saya']];
    require_once VIEW_PATH . 'layouts/navbar.php'; 
    ?>

    <div class="main" id="main">
        <div class="page">
            <div class="ph mb-4">
                <h1>Pengaturan Profil</h1>
                <p>Kelola informasi akun Anda</p>
            </div>

            <?php if (isset($_SESSION['flash_message'])): ?>
                <div class="alert alert-<?= $_SESSION['flash_message']['type'] ?> alert-dismissible fade show mb-4" role="alert">
                    <?= $_SESSION['flash_message']['text'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['flash_message']); ?>
            <?php endif; ?>

            <div class="row g-4">
                <div class="col-12 col-lg-4">
                    <div class="card border-0 shadow-sm text-center p-4">
                        <div class="mx-auto mb-3" style="width: 120px; height: 120px;">
                            <?php if ($fullUser['foto']): ?>
                                <img src="<?= BASE_URL ?>/public/uploads/siswa/<?= htmlspecialchars($fullUser['foto']) ?>" class="w-100 h-100 rounded-circle object-fit-cover shadow" alt="Foto Profil">
                            <?php else: ?>
                                <div class="w-100 h-100 rounded-circle bg-primary d-flex align-items-center justify-content-center text-white fs-1 shadow">
                                    <i class="bi bi-person-fill"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <h5 class="mb-1"><?= htmlspecialchars($fullUser['nama']) ?></h5>
                        <p class="text-muted small mb-3">@<?= htmlspecialchars($fullUser['username']) ?></p>
                        <span class="badge bg-primary-subtle text-primary border-primary-subtle border px-3 rounded-pill"><?= strtoupper($fullUser['role']) ?></span>
                        <hr class="my-4">
                        <div class="text-start small">
                            <?php if ($fullUser['role'] !== 'siswa'): ?>
                                <div class="mb-2"><strong>Email:</strong><br><?= htmlspecialchars($fullUser['email']) ?></div>
                            <?php endif; ?>
                            <div><strong>Dibuat pada:</strong><br><?= date('d M Y', strtotime($fullUser['created_at'])) ?></div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-hd bg-white border-bottom py-3">
                            <h5 class="m-0"><i class="bi bi-gear-fill me-2 text-primary"></i>Edit Informasi Profil</h5>
                        </div>
                        <div class="card-bd p-4">
                            <form action="<?= BASE_URL ?>/profile/update" method="POST" enctype="multipart/form-data">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Nama Lengkap</label>
                                        <input type="text" name="nama" class="form-control shadow-none" value="<?= htmlspecialchars($fullUser['nama']) ?>" required>
                                    </div>
                                    <?php if ($fullUser['role'] !== 'siswa'): ?>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold">Email</label>
                                            <input type="email" name="email" class="form-control shadow-none" value="<?= htmlspecialchars($fullUser['email']) ?>" required>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="col-12">
                                        <label class="form-label small fw-bold">Ganti Foto Profil</label>
                                        <input type="file" name="foto" class="form-control shadow-none" accept="image/*">
                                        <div class="form-text small">Format: JPG, PNG, WebP. Maks 2MB.</div>
                                    </div>
                                    <?php if ($fullUser['foto']): ?>
                                    <div class="col-12">
                                        <div class="form-check">
                                            <input class="form-check-input shadow-none" type="checkbox" name="hapus_foto" value="1" id="hapusFotoProfile">
                                            <label class="form-check-label small text-danger fw-bold" for="hapusFotoProfile">
                                                Hapus foto saat ini
                                            </label>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($fullUser['role'] !== 'siswa'): ?>
                                        <div class="col-12 mt-4">
                                            <h6 class="border-bottom pb-2 mb-3 text-muted">Ganti Password (Kosongkan jika tidak ingin diubah)</h6>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold">Password Baru</label>
                                            <input type="password" name="new_password" class="form-control shadow-none" placeholder="Min. 6 karakter">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold">Konfirmasi Password Baru</label>
                                            <input type="password" name="confirm_password" class="form-control shadow-none" placeholder="Ulangi password">
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="text-end mt-4">
                                    <button type="submit" class="btn btn-primary px-5 shadow-sm fw-bold">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require_once VIEW_PATH . 'layouts/footer.php'; ?>
