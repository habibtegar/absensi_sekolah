<?php
/**
 * File: views/absensi/input.php
 */
$user = AuthController::user();
?>
<?php 
$pageTitle = 'Input Absensi';
require_once VIEW_PATH . 'layouts/header.php'; 
?>
<style>
    .radio-status { display: flex; gap: 4px; justify-content: center; }
    .radio-status input { display: none; }
    .radio-status label {
        width: 32px; height: 32px; border-radius: 8px; border: 1px solid #e2e8f0;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.75rem; font-weight: 700; cursor: pointer; transition: 0.2s;
        color: #64748b; background: #fff;
    }
    .radio-status input[value="H"]:checked + label { background: #10b981; color: #fff; border-color: #10b981; }
    .radio-status input[value="S"]:checked + label { background: #f59e0b; color: #fff; border-color: #f59e0b; }
    .radio-status input[value="I"]:checked + label { background: #06b6d4; color: #fff; border-color: #06b6d4; }
    .radio-status input[value="A"]:checked + label { background: #ef4444; color: #fff; border-color: #ef4444; }
    
    .table-sticky thead { position: sticky; top: 0; z-index: 10; background: #f8fafc; }
</style>
<body>
    <div class="overlay" id="overlay"></div>

    <?php require_once VIEW_PATH . 'layouts/sidebar.php'; ?>
    <?php 
    $breadcrumb = [['label' => 'Absensi', 'url' => 'absensi'], ['label' => 'Input Kehadiran']];
    require_once VIEW_PATH . 'layouts/navbar.php'; 
    ?>

    <div class="main" id="main">
        <div class="page">
            <div class="ph mb-4">
                <h1>Input Absensi Siswa</h1>
                <p>Silakan pilih kelas dan tanggal untuk mengisi kehadiran</p>
            </div>

            <!-- Filter Panel -->
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-bd p-3">
                    <form action="<?= BASE_URL ?>/absensi/input" method="GET" class="row g-3 align-items-end">
                        <input type="hidden" name="kelas_id" value="<?= $kelasId ?>">
                        <div class="col-12 col-md-9">
                            <label class="form-label small fw-bold">Tanggal Absensi</label>
                            <input type="date" name="tanggal" class="form-control shadow-none border-2" value="<?= $tanggal ?>" onchange="this.form.submit()">
                            <div class="form-text small mt-1">Menginput absensi untuk: <strong><?= SCHOOL_NAME ?></strong></div>
                        </div>
                        <div class="col-12 col-md-3">
                            <button type="submit" class="btn btn-primary w-100 fw-bold"><i class="bi bi-search me-1"></i> Cari Tanggal</button>
                        </div>
                    </form>
                </div>
            </div>

            <?php if (isset($_SESSION['flash_message'])): ?>
                <div class="alert alert-<?= $_SESSION['flash_message']['type'] ?> alert-dismissible fade show mb-4" role="alert">
                    <?= $_SESSION['flash_message']['text'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['flash_message']); ?>
            <?php endif; ?>

            <?php if ($kelasId > 0): ?>
            <!-- Form Absensi -->
            <form action="<?= BASE_URL ?>/absensi/simpan" method="POST">
                <input type="hidden" name="kelas_id" value="<?= $kelasId ?>">
                <input type="hidden" name="tanggal" value="<?= $tanggal ?>">

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-hd d-flex justify-content-between align-items-center">
                        <h2 class="m-0"><i class="bi bi-card-checklist me-2"></i>Daftar Siswa</h2>
                        <div class="d-flex gap-2">
                             <button type="button" class="btn btn-sm btn-outline-success" onclick="checkAll('H')">Semua Hadir</button>
                        </div>
                    </div>
                    <div class="card-bd p-0">
                        <div class="table-responsive" style="max-height: 60vh;">
                            <table class="table table-hover align-middle mb-0 table-sticky">
                                <thead>
                                    <tr>
                                        <th class="ps-4 py-3" style="width: 60px;">No</th>
                                        <th class="py-3">Nama Siswa</th>
                                        <th class="py-3 text-center" style="width: 180px;">Status Kehadiran</th>
                                        <th class="pe-4 py-3" style="width: 250px;">Keterangan (Opsional)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($siswa)): ?>
                                    <tr><td colspan="4" class="text-center py-5 text-muted">Data siswa tidak ditemukan untuk kelas ini.</td></tr>
                                    <?php else: $no=1; foreach ($siswa as $s): ?>
                                    <tr>
                                        <td class="ps-4 text-muted small"><?= $no++ ?></td>
                                        <td>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($s['nama']) ?></div>
                                            <div class="text-muted" style="font-size: 0.75rem;"><?= $s['nis'] ?></div>
                                        </td>
                                        <td>
                                            <div class="radio-status">
                                                <input type="radio" name="status[<?= $s['id'] ?>]" id="h-<?= $s['id'] ?>" value="H" <?= $s['status'] == 'H' ? 'checked' : '' ?> required>
                                                <label for="h-<?= $s['id'] ?>" title="Hadir">H</label>
                                                
                                                <input type="radio" name="status[<?= $s['id'] ?>]" id="s-<?= $s['id'] ?>" value="S" <?= $s['status'] == 'S' ? 'checked' : '' ?>>
                                                <label for="s-<?= $s['id'] ?>" title="Sakit">S</label>
                                                
                                                <input type="radio" name="status[<?= $s['id'] ?>]" id="i-<?= $s['id'] ?>" value="I" <?= $s['status'] == 'I' ? 'checked' : '' ?>>
                                                <label for="i-<?= $s['id'] ?>" title="Izin">I</label>
                                                
                                                <input type="radio" name="status[<?= $s['id'] ?>]" id="a-<?= $s['id'] ?>" value="A" <?= $s['status'] == 'A' ? 'checked' : '' ?>>
                                                <label for="a-<?= $s['id'] ?>" title="Alpa">A</label>
                                            </div>
                                        </td>
                                        <td class="pe-4">
                                            <input type="text" name="keterangan[<?= $s['id'] ?>]" class="form-control form-control-sm bg-light border-0" placeholder="..." value="<?= htmlspecialchars($s['keterangan'] ?? '') ?>">
                                        </td>
                                    </tr>
                                    <?php endforeach; endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0 py-3 text-end pe-4">
                        <button type="submit" class="btn btn-primary px-5 py-2 fw-bold shadow-sm">
                            <i class="bi bi-save me-2"></i> Simpan Absensi
                        </button>
                    </div>
                </div>
            </form>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-info-circle fs-1 text-muted"></i>
                    <p class="mt-2 text-muted">Silakan pilih kelas terlebih dahulu untuk mengisi absensi.</p>
                </div>
            <?php endif; ?>
        </div>
    <script>
        function checkAll(status) {
            document.querySelectorAll(`input[value="${status}"]`).forEach(input => input.checked = true);
        }
    </script>
    <?php require_once VIEW_PATH . 'layouts/footer.php'; ?>
