<?php
/**
 * File: views/laporan/index.php
 */
?>
<?php
$pageTitle = 'Laporan Absensi';
require_once VIEW_PATH . 'layouts/header.php';
?>
<body>
    <div class="overlay" id="overlay"></div>

    <?php require_once VIEW_PATH . 'layouts/sidebar.php'; ?>
    <?php 
    $breadcrumb = [['label' => 'Laporan']];
    require_once VIEW_PATH . 'layouts/navbar.php'; 
    ?>

    <div class="main" id="main">
        <div class="page">
            <div class="ph mb-4">
                <h1>Laporan Kehadiran</h1>
                <p>Rekapitulasi kehadiran siswa dalam rentang waktu tertentu</p>
            </div>

            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-bd p-3">
                    <form action="<?= BASE_URL ?>/laporan" method="GET" class="row g-3 align-items-end">
                        <input type="hidden" name="kelas_id" value="<?= $kelasId ?>">
                        <div class="col-12 col-md-5">
                            <label class="form-label small fw-bold">Dari Tanggal</label>
                            <input type="date" name="start_date" class="form-control shadow-none border-2" value="<?= $startDate ?>">
                        </div>
                        <div class="col-12 col-md-5">
                            <label class="form-label small fw-bold">Sampai Tanggal</label>
                            <input type="date" name="end_date" class="form-control shadow-none border-2" value="<?= $endDate ?>">
                        </div>
                        <div class="col-12 col-md-2">
                            <button type="submit" class="btn btn-primary w-100 fw-bold"><i class="bi bi-filter me-1"></i> Filter</button>
                        </div>
                        <div class="col-12 mt-2">
                             <div class="form-text small">Menampilkan laporan untuk: <strong><?= SCHOOL_NAME ?></strong></div>
                        </div>
                    </form>
                </div>
            </div>

            <?php if ($kelasId > 0): ?>
            <div class="card border-0 shadow-sm">
                <div class="card-hd d-flex justify-content-between align-items-center">
                    <h2 class="m-0"><i class="bi bi-file-earmark-spreadsheet me-2"></i>Hasil Laporan</h2>
                    <button class="btn btn-sm btn-success px-3" onclick="window.print()"><i class="bi bi-printer me-2"></i>Cetak Laporan</button>
                </div>
                <div class="card-bd p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3">NIS</th>
                                    <th class="py-3">Nama Siswa</th>
                                    <th class="py-3 text-center">H</th>
                                    <th class="py-3 text-center">S</th>
                                    <th class="py-3 text-center">I</th>
                                    <th class="py-3 text-center">A</th>
                                    <th class="pe-4 py-3 text-center">Persentase</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($reports)): ?>
                                <tr><td colspan="7" class="text-center py-5 text-muted">Data tidak ditemukan.</td></tr>
                                <?php else: foreach ($reports as $r): 
                                    $pct = $r['total'] > 0 ? round(($r['h'] / $r['total']) * 100) : 0;
                                ?>
                                <tr>
                                    <td class="ps-4"><?= $r['nis'] ?></td>
                                    <td class="fw-bold"><?= htmlspecialchars($r['nama']) ?></td>
                                    <td class="text-center"><?= $r['h'] ?></td>
                                    <td class="text-center"><?= $r['s'] ?></td>
                                    <td class="text-center"><?= $r['i'] ?></td>
                                    <td class="text-center"><?= $r['a'] ?></td>
                                    <td class="pe-4 text-center">
                                        <span class="badge <?= $pct >= 85 ? 'bg-success' : 'bg-warning' ?>"><?= $pct ?>%</span>
                                    </td>
                                </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-file-earmark-text fs-1 text-muted"></i>
                    <p class="mt-2 text-muted">Pilih kelas dan rentang tanggal untuk melihat laporan.</p>
                </div>
            <?php endif; ?>
        </div>
        <?php require_once VIEW_PATH . 'layouts/footer.php'; ?>
    </div>

    <script src="<?= BASE_URL ?>/public/js/main.js"></script>
