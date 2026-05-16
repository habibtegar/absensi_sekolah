<?php
/**
 * File: views/dashboard/siswa.php
 */
require_once __DIR__ . '/../../app/config/config.php';
require_once __DIR__ . '/../../app/config/database.php';
require_once __DIR__ . '/../../app/controllers/AuthController.php';

AuthController::requireLogin();
AuthController::requireRole(['siswa']);
$user = AuthController::user();

// Ambil data detail siswa
$siswa = db_fetch_one(db_query(
    "SELECT s.*, k.nama_kelas 
     FROM siswa s 
     LEFT JOIN kelas k ON s.kelas_id = k.id 
     WHERE s.user_id = ?",
    "i", [$user['id']]
));
// fallback: jika foto tidak terambil dari query (misal kolom berbeda), coba ambil dari tabel user
if ($siswa && empty($siswa['foto'])) {
    $u = db_fetch_one(db_query(
        "SELECT foto FROM users WHERE id=?",
        "i",
        [$user['id']]
    ));
    if ($u && !empty($u['foto'])) {
        $siswa['foto'] = $u['foto'];
    }
}

$siswaId = $siswa['id'] ?? 0;

// Rekap bulan ini
$bulan = date('m'); 
$tahun = date('Y');
$rekap = db_fetch_one(db_query(
    "SELECT SUM(status='H') h, SUM(status='S') s, SUM(status='I') i, SUM(status='A') a, COUNT(*) total
     FROM absensi WHERE siswa_id=? AND MONTH(tanggal)=? AND YEAR(tanggal)=?",
    "iss", [$siswaId, $bulan, $tahun]
)) ?? ['h'=>0,'s'=>0,'i'=>0,'a'=>0,'total'=>0];

$pctHadir = $rekap['total'] > 0 ? round($rekap['h'] / $rekap['total'] * 100) : 0;

// Riwayat absensi terbaru
$riwayat = db_fetch_all(db_query(
    "SELECT a.tanggal, a.status, a.keterangan, m.nama_mapel
     FROM absensi a LEFT JOIN mapel m ON a.mapel_id=m.id
     WHERE a.siswa_id=? ORDER BY a.tanggal DESC, a.id DESC LIMIT 10",
    "i", [$siswaId]
));

$bCls = ['H'=>'bh','S'=>'bs','I'=>'bi2','A'=>'ba'];
$stLbl= ['H'=>'Hadir','S'=>'Sakit','I'=>'Izin','A'=>'Alpa'];
?>
<?php 
$pageTitle = 'Dashboard Siswa';
require_once VIEW_PATH . 'layouts/header.php'; 
?>
<style>

    .profile-card { 
        background: linear-gradient(135deg, #4f46e5, #8b5cf6); 
        border-radius: 24px; 
        padding: 2.25rem; 
        color: #fff; 
        position: relative; 
        overflow: hidden;
        box-shadow: 0 12px 24px -6px rgba(79, 70, 229, 0.4);
    }
    .profile-card::before { 
        content: ''; position: absolute; top: -10%; right: -10%; width: 200px; height: 200px; 
        border-radius: 50%; background: rgba(255,255,255,0.1); 
    }
    .profile-card .avatar { 
        width: 80px; height: 80px; border-radius: 20px; 
        background: rgba(255,255,255,0.2); backdrop-filter: blur(10px);
        display: flex; align-items: center; justify-content: center; 
        font-size: 2.5rem; margin-bottom: 1.25rem; 
        border: 1px solid rgba(255,255,255,0.3);
    }
    .profile-card .pname { font-size: 1.5rem; font-weight: 800; letter-spacing: -0.02em; line-height: 1.2; }
    .profile-card .psub { font-size: 0.875rem; opacity: 0.85; font-weight: 500; margin-top: 0.4rem; display: flex; align-items: center; gap: 0.5rem; }
    
    .rekap-item { 
        background: #fff; border: 1px solid var(--border-color); 
        border-radius: 20px; padding: 1.5rem; text-align: center; 
        transition: var(--transition); 
    }
    .rekap-item:hover { transform: translateY(-5px); box-shadow: var(--shadow-md); }
    .rekap-item .rnum { font-size: 2.25rem; font-weight: 800; line-height: 1; margin-bottom: 0.5rem; }
    .rekap-item .rlbl { font-size: 0.8rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; }
    
    .pct-ring { width: 140px; height: 140px; margin: 0 auto 1.5rem; position: relative; }
    .pct-ring svg { transform: rotate(-90deg); }
    .pct-ring .pct-val { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 1.75rem; font-weight: 800; color: var(--primary); }
</style>
<div class="overlay" id="overlay"></div>


    <!-- SIDEBAR -->
    <?php require_once VIEW_PATH . 'layouts/sidebar.php'; ?>

    <!-- NAVBAR -->
    <?php 
    $breadcrumb = [['label' => 'Dashboard']];
    require_once VIEW_PATH . 'layouts/navbar.php'; 
    ?>

    <div class="main" id="main">
        <div class="page">
            <div class="row g-4 mb-4">
                <!-- Profil card -->
                <div class="col-12 col-md-6 col-lg-5">
                    <div class="profile-card shadow-sm">
                        <div class="avatar">
                            <?php if (!empty($siswa['foto'])): ?>
                                <img src="<?= BASE_URL ?>/public/uploads/siswa/<?= htmlspecialchars($siswa['foto']) ?>" style="width:100%;height:100%;object-fit:cover;border-radius:20px;" alt="Foto Siswa"/>
                            <?php else: ?>
                                <i class="bi bi-person-fill"></i>
                            <?php endif; ?>
                        </div>

                        <div class="pname"><?= htmlspecialchars($siswa['nama'] ?? $user['nama']) ?></div>

                        <div class="psub"><i class="bi bi-hash me-1"></i> Absen: <?= htmlspecialchars($siswa['nis'] ?? '-') ?></div>
                        <div class="psub mt-1"><i class="bi bi-door-open me-1"></i> 10 PPLG 1</div>
                        <div class="psub mt-1"><i class="bi bi-calendar3 me-1"></i> <?= date('F Y') ?></div>
                    </div>
                </div>

                <!-- Persentase kehadiran -->
                <div class="col-12 col-md-6 col-lg-7">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-hd">
                            <h2 class="m-0"><i class="bi bi-graph-up-arrow me-2"></i>Kehadiran Bulan Ini</h2>
                        </div>
                        <div class="card-bd text-center">
                            <div class="pct-ring">
                                <svg width="120" height="120" viewBox="0 0 120 120">
                                    <circle cx="60" cy="60" r="50" fill="none" stroke="#e2e8f0" stroke-width="12"/>
                                    <circle cx="60" cy="60" r="50" fill="none" stroke="#6366f1" stroke-width="12"
                                        stroke-dasharray="<?= round($pctHadir * 3.14) ?> 314"
                                        stroke-linecap="round"/>
                                </svg>
                                <div class="pct-val"><?= $pctHadir ?>%</div>
                            </div>
                            <div style="font-size: 0.82rem; color: #64748b; font-weight: 600;">Persentase Kehadiran</div>
                            <div style="font-size: 0.75rem; color: #94a3b8; margin-top: 0.25rem;"><?= $rekap['total'] ?> total pertemuan</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rekap per status -->
            <div class="row g-3 mb-4">
                <?php
                $rekapCfg = [
                    ['#10b981', 'bi-check-circle-fill', 'Hadir', $rekap['h']],
                    ['#f59e0b', 'bi-thermometer-half', 'Sakit', $rekap['s']],
                    ['#06b6d4', 'bi-envelope-fill', 'Izin', $rekap['i']],
                    ['#ef4444', 'bi-x-circle-fill', 'Alpa', $rekap['a']]
                ];
                foreach ($rekapCfg as [$clr, $ic, $lbl, $val]): ?>
                <div class="col-6 col-md-3">
                    <div class="rekap-item shadow-sm">
                        <div class="rnum" style="color: <?= $clr ?>"><?= $val ?></div>
                        <div class="rlbl"><i class="bi <?= $ic ?> me-1"></i><?= $lbl ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Riwayat absensi -->
            <div class="card border-0 shadow-sm">
                <div class="card-hd">
                    <h2 class="m-0"><i class="bi bi-clock-history me-2"></i>Riwayat Absensi Terbaru</h2>
                    <a href="<?= BASE_URL ?>/absensi/saya" class="btn btn-sm btn-link text-decoration-none fw-bold p-0">Lihat Semua →</a>
                </div>
                <div class="card-bd p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.83rem;">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3">Tanggal</th>
                                    <th class="py-3">Keterangan</th>
                                    <th class="pe-4 py-3 text-center">Status</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($riwayat)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">Belum ada data absensi.</td>
                                </tr>
                                <?php else: foreach ($riwayat as $r): $bc = $bCls[$r['status']] ?? ''; $sl = $stLbl[$r['status']] ?? $r['status']; ?>
                                <tr>
                                    <td class="ps-4"><?= date('d M Y', strtotime($r['tanggal'])) ?></td>
                                    <td class="text-muted italic small"><?= htmlspecialchars($r['keterangan'] ?: '-') ?></td>

                                    <td class="pe-4 text-center">
                                        <span class="badge <?= $bc ?> rounded-pill px-3"><?= $sl ?></span>
                                    </td>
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

    <?php require_once VIEW_PATH . 'layouts/footer.php'; ?>
