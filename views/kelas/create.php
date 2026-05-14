<?php
/**
 * File: views/kelas/create.php
 */
?>
<?php 
$pageTitle = 'Tambah Kelas';
require_once VIEW_PATH . 'layouts/header.php'; 
?>
<body>
    <div class="overlay" id="overlay"></div>

    <?php require_once VIEW_PATH . 'layouts/sidebar.php'; ?>
    <?php 
    $breadcrumb = [['label' => 'Kelas', 'url' => 'kelas'], ['label' => 'Tambah']];
    require_once VIEW_PATH . 'layouts/navbar.php'; 
    ?>

    <div class="main" id="main">
        <div class="page">
            <div class="ph mb-4">
                <h1>Tambah Kelas</h1>
                <p>Buat kelompok belajar/rombongan belajar baru</p>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-bd p-4">
                    <form action="<?= BASE_URL ?>/kelas/simpan" method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Nama Kelas</label>
                                <input type="text" name="nama_kelas" class="form-control shadow-none" placeholder="Contoh: X IPA 1" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Tingkat</label>
                                <select name="tingkat" class="form-select shadow-none" required>
                                    <option value="10">10</option>
                                    <option value="11">11</option>
                                    <option value="12">12</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Jurusan</label>
                                <input type="text" name="jurusan" class="form-control shadow-none" placeholder="Contoh: IPA, IPS, TKJ, dll">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Tahun Ajaran</label>
                                <input type="text" name="tahun_ajaran" class="form-control shadow-none" value="<?= date('Y').'/'.(date('Y')+1) ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Wali Kelas</label>
                                <select name="wali_kelas_id" class="form-select shadow-none">
                                    <option value="">-- Pilih Wali Kelas --</option>
                                    <?php foreach ($guru as $g): ?>
                                        <option value="<?= $g['id'] ?>"><?= htmlspecialchars($g['nama']) ?> (<?= $g['nip'] ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="text-end mt-4">
                            <hr>
                            <a href="<?= BASE_URL ?>/kelas" class="btn btn-light px-4">Batal</a>
                            <button type="submit" class="btn btn-primary px-5">Simpan Kelas</button>
                        </div>
                    </form>
                </div>
            </div>
        </div><!-- /.page -->
    </div><!-- /.main -->

        <?php require_once VIEW_PATH . 'layouts/footer.php'; ?>
    </div>
