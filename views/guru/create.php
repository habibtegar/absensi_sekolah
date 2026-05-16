<?php
/**
 * File: views/guru/create.php
 */
?>
<?php
$pageTitle = 'Tambah Guru';
require_once VIEW_PATH . 'layouts/header.php';
?>
<body>
    <div class="overlay" id="overlay"></div>

    <?php require_once VIEW_PATH . 'layouts/sidebar.php'; ?>
    <?php 
    $breadcrumb = [['label' => 'Guru', 'url' => 'guru'], ['label' => 'Tambah']];
    require_once VIEW_PATH . 'layouts/navbar.php'; 
    ?>

    <div class="main" id="main">
        <div class="page">
            <div class="ph mb-4">
                <h1>Tambah Guru</h1>
                <p>Masukkan data pengajar baru ke dalam sistem</p>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-bd p-4">
                    <form action="<?= BASE_URL ?>/guru/simpan" method="POST" enctype="multipart/form-data">
                        <div class="row g-4">
                            <div class="col-12 col-md-4 text-center">
                                <div class="mb-3">
                                    <img src="https://ui-avatars.com/api/?name=G&background=random&size=200" id="previewFoto" class="rounded-3 border shadow-sm w-100 h-auto object-fit-cover" style="aspect-ratio: 3/4;" alt="">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Foto Profil</label>
                                    <input type="file" name="foto" class="form-control form-control-sm" accept="image/*" onchange="previewImage(this)">
                                </div>
                            </div>
                            <div class="col-12 col-md-8">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">NIP</label>
                                        <input type="text" name="nip" class="form-control shadow-none" placeholder="Nomor Induk Pegawai" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Nama Lengkap</label>
                                        <input type="text" name="nama" class="form-control shadow-none" placeholder="Nama Lengkap & Gelar" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Jenis Kelamin</label>
                                        <select name="jenis_kelamin" class="form-select shadow-none" required>
                                            <option value="L">Laki-laki</option>
                                            <option value="P">Perempuan</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Status</label>
                                        <select name="status" class="form-select shadow-none">
                                            <option value="aktif">Aktif</option>
                                            <option value="nonaktif">Nonaktif</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Tempat Lahir</label>
                                        <input type="text" name="tempat_lahir" class="form-control shadow-none" placeholder="Kota Lahir">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Tanggal Lahir</label>
                                        <input type="date" name="tanggal_lahir" class="form-control shadow-none">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-bold">Nomor Telepon</label>
                                        <input type="text" name="no_telp" class="form-control shadow-none" placeholder="08xxxx">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-bold">Alamat Lengkap</label>
                                        <textarea name="alamat" class="form-control shadow-none" rows="3" placeholder="Alamat tinggal saat ini"></textarea>
                                    </div>
                                    <div class="col-12 mt-4">
                                        <h6 class="border-bottom pb-2 mb-3 text-muted">Informasi Akun Login (Opsional)</h6>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Username</label>
                                        <input type="text" name="username" class="form-control shadow-none" placeholder="Username untuk login">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Password</label>
                                        <input type="password" name="password" class="form-control shadow-none" placeholder="Password untuk login">
                                        <div class="form-text small">Jika dikosongkan, akan otomatis disamakan dengan NIP/Username.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-end mt-4">
                            <hr>
                            <a href="<?= BASE_URL ?>/guru" class="btn btn-light px-4">Batal</a>
                            <button type="submit" class="btn btn-primary px-5">Simpan Data</button>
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
