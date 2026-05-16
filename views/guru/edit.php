<?php
/**
 * File: views/guru/edit.php
 */
?>
<?php
$pageTitle = 'Edit Guru';
require_once VIEW_PATH . 'layouts/header.php';
?>
<body>
    <div class="overlay" id="overlay"></div>

    <?php require_once VIEW_PATH . 'layouts/sidebar.php'; ?>
    <?php 
    $breadcrumb = [['label' => 'Guru', 'url' => 'guru'], ['label' => 'Edit']];
    require_once VIEW_PATH . 'layouts/navbar.php'; 
    ?>

    <div class="main" id="main">
        <div class="page">
            <div class="ph mb-4">
                <h1>Edit Data Guru</h1>
                <p>Perbarui informasi pengajar <strong><?= htmlspecialchars($g['nama']) ?></strong></p>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-bd p-4">
                    <form action="<?= BASE_URL ?>/guru/update" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?= $g['id'] ?>">
                        <div class="row g-4">
                            <div class="col-12 col-md-4 text-center">
                                <div class="mb-3">
                                    <img src="<?= $g['foto'] ? BASE_URL.'/public/uploads/guru/'.$g['foto'] : 'https://ui-avatars.com/api/?name='.urlencode($g['nama']).'&background=random&size=200' ?>" id="previewFoto" class="rounded-3 border shadow-sm w-100 h-auto object-fit-cover" style="aspect-ratio: 3/4;" alt="">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Ganti Foto</label>
                                    <input type="file" name="foto" class="form-control form-control-sm" accept="image/*" onchange="previewImage(this)">
                                </div>
                                <?php if ($g['foto']): ?>
                                <div class="mb-3 text-start">
                                    <div class="form-check">
                                        <input class="form-check-input shadow-none" type="checkbox" name="hapus_foto" value="1" id="hapusFoto">
                                        <label class="form-check-label small text-danger" for="hapusFoto">
                                            Hapus foto saat ini
                                        </label>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-12 col-md-8">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">NIP</label>
                                        <input type="text" name="nip" class="form-control shadow-none" value="<?= htmlspecialchars($g['nip']) ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Nama Lengkap</label>
                                        <input type="text" name="nama" class="form-control shadow-none" value="<?= htmlspecialchars($g['nama']) ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Jenis Kelamin</label>
                                        <select name="jenis_kelamin" class="form-select shadow-none" required>
                                            <option value="L" <?= $g['jenis_kelamin'] == 'L' ? 'selected' : '' ?>>Laki-laki</option>
                                            <option value="P" <?= $g['jenis_kelamin'] == 'P' ? 'selected' : '' ?>>Perempuan</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Status</label>
                                        <select name="status" class="form-select shadow-none">
                                            <option value="aktif" <?= $g['status'] == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                                            <option value="nonaktif" <?= $g['status'] == 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Tempat Lahir</label>
                                        <input type="text" name="tempat_lahir" class="form-control shadow-none" value="<?= htmlspecialchars($g['tempat_lahir']) ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Tanggal Lahir</label>
                                        <input type="date" name="tanggal_lahir" class="form-control shadow-none" value="<?= $g['tanggal_lahir'] ?>">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-bold">Nomor Telepon</label>
                                        <input type="text" name="no_telp" class="form-control shadow-none" value="<?= htmlspecialchars($g['no_telp']) ?>">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-bold">Alamat Lengkap</label>
                                        <textarea name="alamat" class="form-control shadow-none" rows="3"><?= htmlspecialchars($g['alamat']) ?></textarea>
                                    </div>
                                    <div class="col-12 mt-4">
                                        <h6 class="border-bottom pb-2 mb-3 text-muted">Informasi Akun Login (Opsional)</h6>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Username</label>
                                        <input type="text" name="username" class="form-control shadow-none" value="<?= htmlspecialchars($g['username'] ?? '') ?>" placeholder="Username untuk login">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Password Baru</label>
                                        <input type="password" name="password" class="form-control shadow-none" placeholder="Kosongkan jika tidak ingin mengubah">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-end mt-4">
                            <hr>
                            <a href="<?= BASE_URL ?>/guru" class="btn btn-light px-4">Batal</a>
                            <button type="submit" class="btn btn-primary px-5">Perbarui Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php require_once VIEW_PATH . 'layouts/footer.php'; ?>
    </div>

    <script src="<?= BASE_URL ?>/public/js/main.js"></script>
    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewFoto').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
