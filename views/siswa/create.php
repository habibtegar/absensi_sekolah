<?php
/**
 * File: views/siswa/create.php
 */
?>
<?php 
$pageTitle = 'Tambah Siswa';
require_once VIEW_PATH . 'layouts/header.php'; 
?>
<body>
    <div class="overlay" id="overlay"></div>

    <?php require_once VIEW_PATH . 'layouts/sidebar.php'; ?>
    <?php 
    $breadcrumb = [
        ['label' => 'Siswa', 'url' => 'siswa'],
        ['label' => 'Tambah Siswa']
    ];
    require_once VIEW_PATH . 'layouts/navbar.php'; 
    ?>

    <div class="main" id="main">
        <div class="page">
            <div class="ph mb-4">
                <a href="<?= BASE_URL ?>/siswa" class="btn btn-link link-secondary p-0 mb-2 text-decoration-none small">
                    <i class="bi bi-arrow-left"></i> Kembali ke Daftar
                </a>
                <h1>Tambah Siswa</h1>
                <p>Input data siswa baru ke dalam sistem</p>
            </div>

            <form action="<?= BASE_URL ?>/siswa/simpan" method="POST" enctype="multipart/form-data">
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
                                        <input type="number" name="nis" class="form-control" placeholder="Contoh: 01" required min="1">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-bold small">Nama Lengkap <span class="text-danger">*</span></label>
                                        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap siswa" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">Jenis Kelamin <span class="text-danger">*</span></label>
                                        <select name="jenis_kelamin" class="form-select" required>
                                            <option value="" selected disabled>Pilih JK</option>
                                            <option value="L">Laki-laki</option>
                                            <option value="P">Perempuan</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">Status <span class="text-danger">*</span></label>
                                        <select name="status" class="form-select" required>
                                            <option value="aktif">Aktif</option>
                                            <option value="nonaktif">Non-Aktif</option>
                                            <option value="pindah">Pindah</option>
                                            <option value="lulus">Lulus</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">Tempat Lahir</label>
                                        <input type="text" name="tempat_lahir" class="form-control" placeholder="Contoh: Jakarta">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">Tanggal Lahir</label>
                                        <input type="date" name="tanggal_lahir" class="form-control">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-bold small">Alamat</label>
                                        <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat lengkap tempat tinggal"></textarea>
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
                                        <i class="bi bi-person-fill text-secondary fs-1"></i>
                                    </div>
                                    <label class="btn btn-sm btn-outline-primary" for="fotoInput">
                                        <i class="bi bi-upload me-1"></i> Pilih Foto
                                    </label>
                                    <input type="file" name="foto" id="fotoInput" class="d-none" accept="image/*">
                                    <div class="small text-muted mt-2">Maks. 2MB (JPG/PNG)</div>
                                </div>

                                <div class="mb-0">
                                    <label class="form-label fw-bold small">No. Telp (HP)</label>
                                    <input type="text" name="no_telp" class="form-control" placeholder="Contoh: 0812...">
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary py-2 fw-bold">
                                <i class="bi bi-save me-1"></i> Simpan Data Siswa
                            </button>
                            <a href="<?= BASE_URL ?>/siswa" class="btn btn-light py-2">Batal</a>
                        </div>
                    </div>
                </div>
            </form>
        </div><!-- /.page -->
    </div><!-- /.main -->

    <script>
        // Preview Foto
        document.getElementById('fotoInput')?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const previewBox = document.getElementById('previewBox');
                    if(previewBox) previewBox.innerHTML = `<img src="${event.target.result}" class="w-100 h-100 object-fit-cover">`;
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
    <?php require_once VIEW_PATH . 'layouts/footer.php'; ?>
