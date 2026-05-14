<?php
/**
 * File: views/absensi/saya.php
 * Fungsi: Halaman riwayat absensi pribadi untuk siswa
 */
require_once __DIR__ . '/../../app/config/config.php';
require_once __DIR__ . '/../../app/config/database.php';
require_once __DIR__ . '/../../app/controllers/AuthController.php';

AuthController::requireLogin();
AuthController::requireRole(['siswa']);
$user = AuthController::user();

// Cari ID siswa dari user_id
$siswa = db_fetch_one(db_query("SELECT id FROM siswa WHERE user_id=?", "i", [$user['id']]));
$siswaId = $siswa['id'] ?? 0;

$bulan = $_GET['bulan'] ?? date('m');
$tahun = $_GET['tahun'] ?? date('Y');

// Ambil semua riwayat absensi siswa ini di bulan terpilih
$riwayat = db_fetch_all(db_query(
    "SELECT a.tanggal, a.status, a.keterangan
     FROM absensi a 
     WHERE a.siswa_id = ? AND MONTH(a.tanggal) = ? AND YEAR(a.tanggal) = ?
     ORDER BY a.tanggal DESC",
    "iss", [$siswaId, $bulan, $tahun]
));

$stLbl = ['H'=>'Hadir','S'=>'Sakit','I'=>'Izin','A'=>'Alpa'];
$bCls  = ['H'=>'bg-success-subtle text-success border-success-subtle', 'S'=>'bg-warning-subtle text-warning border-warning-subtle', 'I'=>'bg-info-subtle text-info border-info-subtle', 'A'=>'bg-danger-subtle text-danger border-danger-subtle'];
?>
<?php
$pageTitle = 'Kehadiran Saya';
require_once VIEW_PATH . 'layouts/header.php';
?>
<body>
    <div class="overlay" id="overlay"></div>

    <?php require_once VIEW_PATH . 'layouts/sidebar.php'; ?>
    <?php 
    $breadcrumb = [['label' => 'Riwayat Kehadiran']];
    require_once VIEW_PATH . 'layouts/navbar.php'; 
    ?>

    <div class="main" id="main">
        <div class="page">
            <div class="ph mb-4 text-center text-md-start">
                <h1>Riwayat Kehadiran Saya</h1>
                <p>Pantau data kehadiran Anda setiap bulannya</p>
            </div>

            <!-- Filter -->
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-bd p-3">
                    <form action="<?= BASE_URL ?>/absensi/saya" method="GET" class="row g-2 justify-content-center justify-content-md-start">
                        <div class="col-6 col-md-3">
                            <select name="bulan" class="form-select border-2" onchange="this.form.submit()">
                                <?php $blns = ['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'];
                                foreach($blns as $v=>$t): ?>
                                    <option value="<?=$v?>" <?=$bulan==$v?'selected':''?>><?=$t?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6 col-md-2">
                            <select name="tahun" class="form-select border-2" onchange="this.form.submit()">
                                <?php $y=date('Y'); for($i=$y;$i>=$y-1;$i--): ?>
                                    <option value="<?=$i?>" <?=$tahun==$i?'selected':''?>><?=$i?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Riwayat -->
            <div class="card border-0 shadow-sm">
                <div class="card-bd p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3">Tanggal</th>
                                    <th class="py-3 text-center">Status</th>
                                    <th class="pe-4 py-3">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($riwayat)): ?>
                                <tr><td colspan="3" class="text-center py-5 text-muted">Tidak ada data kehadiran pada periode ini.</td></tr>
                                <?php else: foreach ($riwayat as $r): $cls = $bCls[$r['status']] ?? 'bg-secondary'; ?>
                                <tr>
                                    <td class="ps-4"><?= date('d F Y', strtotime($r['tanggal'])) ?></td>
                                    <td class="text-center">
                                        <span class="badge <?= $cls ?> border rounded-pill px-3"><?= $stLbl[$r['status']] ?></span>
                                    </td>
                                    <td class="pe-4 italic small text-muted"><?= htmlspecialchars($r['keterangan'] ?: '-') ?></td>
                                </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <?php require_once VIEW_PATH . 'layouts/footer.php'; ?>
    </div>

    <script src="<?= BASE_URL ?>/public/js/main.js"></script>
