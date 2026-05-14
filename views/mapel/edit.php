<?php
/**
 * File: views/mapel/edit.php
 */
?>
<?php
$pageTitle = 'Edit Mapel';
require_once VIEW_PATH . 'layouts/header.php';
?>
<body>
    <div class="overlay" id="overlay"></div>

    <?php require_once VIEW_PATH . 'layouts/sidebar.php'; ?>
    <?php 
    $breadcrumb = [['label' => 'Mapel', 'url' => 'mapel'], ['label' => 'Edit']];
    require_once VIEW_PATH . 'layouts/navbar.php'; 
    ?>

    <div class="main" id="main">
        <div class="page">
            <div class="ph mb-4">
                <h1>Edit Mata Pelajaran</h1>
                <p>Perbarui informasi mata pelajaran <strong><?= htmlspecialchars($m['nama_mapel']) ?></strong></p>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-bd p-4">
                    <form action="<?= BASE_URL ?>/mapel/update" method="POST">
                        <input type="hidden" name="id" value="<?= $m['id'] ?>">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Kode Mapel</label>
                                <input type="text" name="kode_mapel" class="form-control shadow-none" value="<?= htmlspecialchars($m['kode_mapel']) ?>" required>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label small fw-bold">Nama Mata Pelajaran</label>
                                <input type="text" name="nama_mapel" class="form-control shadow-none" value="<?= htmlspecialchars($m['nama_mapel']) ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Deskripsi</label>
                                <textarea name="deskripsi" class="form-control shadow-none" rows="4"><?= htmlspecialchars($m['deskripsi']) ?></textarea>
                            </div>
                        </div>
                        <div class="text-end mt-4">
                            <hr>
                            <a href="<?= BASE_URL ?>/mapel" class="btn btn-light px-4">Batal</a>
                            <button type="submit" class="btn btn-primary px-5">Perbarui Mapel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php require_once VIEW_PATH . 'layouts/footer.php'; ?>
    </div>

    <script src="<?= BASE_URL ?>/public/js/main.js"></script>
