<?php
/**
 * File: views/siswa/edit.php
 */
?>
<?php
$pageTitle = 'Edit Siswa';
require_once VIEW_PATH . 'layouts/header.php';
?>
<body>
    <div class="overlay" id="overlay"></div>

    <?php require_once VIEW_PATH . 'layouts/sidebar.php'; ?>
    <?php 
    $breadcrumb = [
        ['label' => 'Siswa', 'url' => 'siswa'],
        ['label' => 'Edit Siswa']
    ];
    require_once VIEW_PATH . 'layouts/navbar.php'; 
    ?>

    <div class="main" id="main">
        <div class="page">
            <div class="ph mb-4">
                <a href="<?= BASE_URL ?>/siswa" class="btn btn-link link-secondary p-0 mb-2 text-decoration-none small">
                    <i class="bi bi-arrow-left"></i> Kembali ke Daftar
                </a>
                <h1>Edit Siswa</h1>
                <p>Ubah data siswa: <strong><?= htmlspecialchars($s['nama']) ?></strong></p>
            </div>

            <form action="<?= BASE_URL ?>/siswa/update" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $s['id'] ?>">
                
                <div class="row g-4">
                    <!-- Data Utama -->
                    <div class="col-12 col-lg-8">
                        <div class="card">
                            <div class="card-hd">
                                <h2 class="m-0"><i class="bi bi-person-lines-fill me-2"></i>Informasi Pribadi</h2>
                            </div>
                            <div class="card-bd">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label fw-bold small">No. Absen <span class="text-danger">*</span></label>
                                        <input type="number" name="nis" class="form-control" value="<?= htmlspecialchars($s['nis']) ?>" required min="1">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-bold small">Nama Lengkap <span class="text-danger">*</span></label>
                                        <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($s['nama']) ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">Jenis Kelamin <span class="text-danger">*</span></label>
                                        <select name="jenis_kelamin" class="form-select" required>
                                            <option value="L" <?= $s['jenis_kelamin'] === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                                            <option value="P" <?= $s['jenis_kelamin'] === 'P' ? 'selected' : '' ?>>Perempuan</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">Status <span class="text-danger">*</span></label>
                                        <select name="status" class="form-select" required>
                                            <option value="aktif" <?= $s['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                                            <option value="nonaktif" <?= $s['status'] === 'nonaktif' ? 'selected' : '' ?>>Non-Aktif</option>
                                            <option value="pindah" <?= $s['status'] === 'pindah' ? 'selected' : '' ?>>Pindah</option>
                                            <option value="lulus" <?= $s['status'] === 'lulus' ? 'selected' : '' ?>>Lulus</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">Tempat Lahir</label>
                                        <input type="text" name="tempat_lahir" class="form-control" value="<?= htmlspecialchars($s['tempat_lahir'] ?: '') ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">Tanggal Lahir</label>
                                        <input type="date" name="tanggal_lahir" class="form-control" value="<?= $s['tanggal_lahir'] ?>">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-bold small">Alamat</label>
                                        <textarea name="alamat" class="form-control" rows="3"><?= htmlspecialchars($s['alamat'] ?: '') ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar Form (Foto & Kelas) -->
                    <div class="col-12 col-lg-4">
                        <div class="card mb-4">
                            <div class="card-hd">
                                <h2 class="m-0"><i class="bi bi-camera-fill me-2"></i>Foto & Kelas</h2>
                            </div>
                            <div class="card-bd">
                                <div class="mb-3 text-center">
                                    <div class="mx-auto bg-light border rounded overflow-hidden d-flex align-items-center justify-content-center mb-2" style="width: 120px; height: 150px;" id="previewBox">
                                        <?php if ($s['foto']): ?>
                                            <img src="<?= BASE_URL ?>/public/uploads/siswa/<?= $s['foto'] ?>" class="w-100 h-100 object-fit-cover" alt=""/>
                                        <?php else: ?>
                                            <i class="bi bi-person-fill text-secondary fs-1"></i>
                                        <?php endif; ?>
                                    </div>

                                    <div class="d-flex gap-2 justify-content-center">
                                        <label class="btn btn-sm btn-outline-primary" for="fotoInput">
                                            <i class="bi bi-upload me-1"></i> Ubah Foto
                                        </label>
                                        <?php if (!empty($s['foto'])): ?>
                                            <button type="button" class="btn btn-sm btn-outline-danger" id="btnHapusFoto" 
                                                    onclick="return confirm('Hapus foto siswa ini?')">
                                                <i class="bi bi-trash me-1"></i> Hapus
                                            </button>
                                        <?php endif; ?>
                                    </div>

                                    <!-- flag untuk hapus foto tanpa harus upload foto baru -->
                                    <input type="hidden" name="hapus_foto" value="0" id="hapusFotoFlag">

                                    <input type="file" name="foto" id="fotoInput" class="d-none" accept="image/*">
                                </div>


                                <div class="mb-0">
                                    <label class="form-label fw-bold small">No. Telp (HP)</label>
                                    <input type="text" name="no_telp" class="form-control" value="<?= htmlspecialchars($s['no_telp'] ?: '') ?>">
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary py-2 fw-bold">
                                <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                            </button>
                            <a href="<?= BASE_URL ?>/siswa" class="btn btn-light py-2">Batal</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <?php require_once VIEW_PATH . 'layouts/footer.php'; ?>
    </div>

    <script src="<?= BASE_URL ?>/public/js/main.js"></script>
    <script>
        // Preview Foto
        const fotoInput = document.getElementById('fotoInput');
        const previewBox = document.getElementById('previewBox');
        const hapusFotoFlag = document.getElementById('hapusFotoFlag');

        fotoInput?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Kalau user upload foto baru, otomatis batal hapus
                if (hapusFotoFlag) hapusFotoFlag.value = '0';

                const reader = new FileReader();
                reader.onload = function(event) {
                    if (!previewBox) return;
                    previewBox.innerHTML = `<img src="${event.target.result}" class="w-100 h-100 object-fit-cover" alt=""/>`;
                }
                reader.readAsDataURL(file);
            }
        });

        // Hapus Foto (tanpa upload foto baru)
        const btnHapusFoto = document.getElementById('btnHapusFoto');
        btnHapusFoto?.addEventListener('click', function() {
            if (hapusFotoFlag) hapusFotoFlag.value = '1';
            if (previewBox) previewBox.innerHTML = '<i class="bi bi-person-fill text-secondary fs-1"></i>';
            // Kosongkan input file agar tidak mengirim file lama
            if (fotoInput) fotoInput.value = '';
        });
    </script>

