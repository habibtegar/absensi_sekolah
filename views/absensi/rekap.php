<?php
/**
 * File: views/absensi/rekap.php
 */
?>
<?php
$pageTitle = 'Rekap Absensi';
require_once VIEW_PATH . 'layouts/header.php';
?>
<body>
    <div class="overlay" id="overlay"></div>

    <?php require_once VIEW_PATH . 'layouts/sidebar.php'; ?>
    <?php 
    $breadcrumb = [['label' => 'Absensi', 'url' => 'absensi'], ['label' => 'Rekap Bulanan']];
    require_once VIEW_PATH . 'layouts/navbar.php'; 
    ?>

    <div class="main" id="main">
        <div class="page">
            <div class="ph mb-4">
                <h1>Rekap Absensi Siswa</h1>
                <p>Laporan kehadiran siswa per kelas dalam periode bulanan</p>
            </div>

            <!-- Filter Rekap -->
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-bd p-3">
                    <form action="<?= BASE_URL ?>/absensi/rekap" method="GET" class="row g-3 align-items-end">
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-bold">Pilih Kelas</label>
                            <select name="kelas_id" class="form-select shadow-none border-2">
                                <option value="">-- Pilih Kelas --</option>
                                <?php foreach ($listKelas as $k): ?>
                                    <option value="<?= $k['id'] ?>" <?= $kelasId == $k['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($k['nama_kelas']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label small fw-bold">Bulan</label>
                            <select name="bulan" class="form-select shadow-none border-2">
                                <?php 
                                $blns = [
                                    '01'=>'Januari', '02'=>'Februari', '03'=>'Maret', '04'=>'April', 
                                    '05'=>'Mei', '06'=>'Juni', '07'=>'Juli', '08'=>'Agustus', 
                                    '09'=>'September', '10'=>'Oktober', '11'=>'November', '12'=>'Desember'
                                ];
                                foreach($blns as $val => $txt): ?>
                                    <option value="<?= $val ?>" <?= $bulan == $val ? 'selected' : '' ?>><?= $txt ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6 col-md-2">
                            <label class="form-label small fw-bold">Tahun</label>
                            <select name="tahun" class="form-select shadow-none border-2">
                                <?php $y = date('Y'); for($i=$y; $i>=$y-2; $i--): ?>
                                    <option value="<?= $i ?>" <?= $tahun == $i ? 'selected' : '' ?>><?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <button type="submit" class="btn btn-primary w-100 fw-bold"><i class="bi bi-search me-1"></i> Lihat Rekap</button>
                        </div>
                    </form>
                </div>
            </div>

            <?php if ($kelasId > 0): ?>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-hd d-flex justify-content-between align-items-center">
                    <h2 class="m-0"><i class="bi bi-file-earmark-bar-graph me-2"></i>Data Kehadiran</h2>
                    <button class="btn btn-sm btn-outline-secondary" onclick="window.print()"><i class="bi bi-printer me-1"></i> Cetak</button>
                </div>
                <div class="card-bd p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3" style="width: 50px;">No</th>
                                    <th class="py-3">Siswa</th>
                                    <th class="py-3 text-center" style="width: 80px; background: #ecfdf5;">H</th>
                                    <th class="py-3 text-center" style="width: 80px; background: #fffbeb;">S</th>
                                    <th class="py-3 text-center" style="width: 80px; background: #ecfeff;">I</th>
                                    <th class="py-3 text-center" style="width: 80px; background: #fef2f2;">A</th>
                                    <th class="pe-4 py-3 text-end" style="width: 150px;">Persentase</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($rekap)): ?>
                                <tr><td colspan="7" class="text-center py-5 text-muted">Data rekap tidak ditemukan.</td></tr>
                                <?php else: $no=1; foreach ($rekap as $r): 
                                    $pct = $r['total'] > 0 ? round($r['h'] / $r['total'] * 100) : 0;
                                    $pCls = $pct >= 90 ? 'bg-success' : ($pct >= 75 ? 'bg-warning' : 'bg-danger');
                                ?>
                                <tr>
                                    <td class="ps-4 text-muted small"><?= $no++ ?></td>
                                    <td>
                                        <div class="fw-bold"><?= htmlspecialchars($r['nama']) ?></div>
                                        <div class="text-muted" style="font-size: 0.72rem;"><?= $r['nis'] ?></div>
                                    </td>
                                    <td class="text-center fw-bold" style="color: #059669;"><?= $r['h'] ?></td>
                                    <td class="text-center fw-bold" style="color: #d97706;"><?= $r['s'] ?></td>
                                    <td class="text-center fw-bold" style="color: #0891b2;"><?= $r['i'] ?></td>
                                    <td class="text-center fw-bold" style="color: #dc2626;"><?= $r['a'] ?></td>
                                    <td class="pe-4 text-end">
                                        <div class="d-flex align-items-center justify-content-end gap-2">
                                            <div class="progress flex-grow-1" style="height: 6px; width: 60px;">
                                                <div class="progress-bar <?= $pCls ?>" style="width: <?= $pct ?>%"></div>
                                            </div>
                                            <span class="fw-bold"><?= $pct ?>%</span>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 py-3 text-muted" style="font-size: 0.78rem;">
                    <i class="bi bi-info-circle me-1"></i> <strong>Keterangan:</strong> H = Hadir, S = Sakit, I = Izin, A = Alpa. Persentase dihitung berdasarkan jumlah kehadiran dibandingkan total pertemuan yang sudah diisi.
                </div>
            </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-graph-up fs-1 text-muted"></i>
                    <p class="mt-2 text-muted">Silakan pilih kelas dan periode untuk melihat rekap.</p>
                </div>
            <?php endif; ?>
        </div>
        <?php require_once VIEW_PATH . 'layouts/footer.php'; ?>
    </div>

    <script src="<?= BASE_URL ?>/public/js/main.js"></script>
