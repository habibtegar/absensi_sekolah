<?php
/**
 * File: views/mapel/create.php
 */
?>
<?php
$pageTitle = 'Tambah Mapel';
require_once VIEW_PATH . 'layouts/header.php';
?>
<body>
    <div class="overlay" id="overlay"></div>

    <?php require_once VIEW_PATH . 'layouts/sidebar.php'; ?>
    <?php 
    $breadcrumb = [['label' => 'Mapel', 'url' => 'mapel'], ['label' => 'Tambah']];
    require_once VIEW_PATH . 'layouts/navbar.php'; 
    ?>

    <div class="main" id="main">
        <div class="page">
            <div class="ph mb-4">
                <h1>Tambah Mata Pelajaran</h1>
                <p>Daftarkan mata pelajaran baru ke dalam sistem</p>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-bd p-4">
                    <form action="<?= BASE_URL ?>/mapel/simpan" method="POST">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Kode Mapel</label>
                                <input type="text" name="kode_mapel" class="form-control shadow-none" placeholder="Contoh: MTK10" required>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label small fw-bold">Nama Mata Pelajaran</label>
                                <input type="text" name="nama_mapel" class="form-control shadow-none" placeholder="Masukkan nama mapel lengkap" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Deskripsi</label>
                                <textarea name="deskripsi" class="form-control shadow-none" rows="4" placeholder="Keterangan singkat tentang mapel ini"></textarea>
                            </div>
                        </div>
                        <div class="text-end mt-4">
                            <hr>
                            <a href="<?= BASE_URL ?>/mapel" class="btn btn-light px-4">Batal</a>
                            <button type="submit" class="btn btn-primary px-5">Simpan Mapel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php require_once VIEW_PATH . 'layouts/footer.php'; ?>
    </div>

    <script src="<?= BASE_URL ?>/public/js/main.js"></script>
