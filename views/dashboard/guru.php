  <?php
require_once __DIR__ . '/../../app/config/config.php';
require_once __DIR__ . '/../../app/config/database.php';
require_once __DIR__ . '/../../app/controllers/AuthController.php';

AuthController::requireLogin();
AuthController::requireRole(['guru']);
$user = AuthController::user();

// Ambil data guru
$guru = db_fetch_one(db_query("SELECT * FROM guru WHERE user_id=?","i",[$user['id']]));
$guruId = $guru['id'] ?? 0;

// Statistik Global (Agar sama dengan Admin)
$totalSiswa = db_fetch_one(db_query("SELECT COUNT(*) AS t FROM siswa WHERE status='aktif'"))['t'] ?? 0;
$totalGuru  = db_fetch_one(db_query("SELECT COUNT(*) AS t FROM guru WHERE status='aktif'"))['t'] ?? 0;
$totalKelas = db_fetch_one(db_query("SELECT COUNT(*) AS t FROM kelas"))['t'] ?? 0;

// Kelas yang diajar guru ini
$kelasDiajar = db_fetch_all(db_query(
    "SELECT id, nama_kelas, tingkat FROM kelas ORDER BY tingkat ASC, nama_kelas ASC"
));

// Absensi hari ini (Global)
$today = date('Y-m-d');
$absHariIni = db_fetch_one(db_query(
    "SELECT SUM(status='H') h, SUM(status='S') s,
            SUM(status='I') i, SUM(status='A') a
     FROM absensi WHERE tanggal=?", "s", [$today]
)) ?? ['h'=>0,'s'=>0,'i'=>0,'a'=>0];

$grafik = db_fetch_all(db_query(
    "SELECT DATE_FORMAT(tanggal,'%d/%m') tgl,
            SUM(status='H') h,
            SUM(status='S') s,
            SUM(status='I') i,
            SUM(status='A') a
     FROM absensi WHERE tanggal >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
     GROUP BY tanggal ORDER BY tanggal ASC"
));
$gLabel = json_encode(array_column($grafik,'tgl'));
$gHadir = json_encode(array_column($grafik,'h'));
$gSakit = json_encode(array_column($grafik,'s'));
$gIzin  = json_encode(array_column($grafik,'i'));
$gAlpa  = json_encode(array_column($grafik,'a'));


// Absensi terbaru (Global)
$recent = db_fetch_all(db_query(
    "SELECT a.tanggal, a.status,
            s.nama nm, s.foto fot,
            k.nama_kelas kls
     FROM absensi a JOIN siswa s ON a.siswa_id=s.id
     JOIN kelas k ON a.kelas_id=k.id
     ORDER BY a.created_at DESC LIMIT 8"
));


$totalAbs = max(1,(int)$absHariIni['h']+(int)$absHariIni['s']+(int)$absHariIni['i']+(int)$absHariIni['a']);
$bCls = ['H'=>'bh','S'=>'bs','I'=>'bi2','A'=>'ba'];
$stLbl = ['H'=>'Hadir','S'=>'Sakit','I'=>'Izin','A'=>'Alpa'];
?>
<?php 
$pageTitle = 'Dashboard Guru';
require_once VIEW_PATH . 'layouts/header.php'; 
?>



<!-- SIDEBAR -->
<?php 
$activeMenu = 'dashboard';
require_once __DIR__ . '/../layouts/sidebar.php'; 
?>

<!-- NAVBAR -->
<?php 
$breadcrumb = [['label' => 'Dashboard Guru']];
require_once __DIR__ . '/../layouts/navbar.php'; 
?>

<div class="main" id="main">
<div class="page">

  <!-- PAGE HEADER -->
  <div class="ph mb-4">
    <h1>Halo, <?=htmlspecialchars(explode(' ',$user['nama'])[0])?>!</h1>
    <p><?=date('l, d F Y')?> &mdash; Panel Guru &mdash; <?=htmlspecialchars($guru['nama']??'-')?></p>
  </div>

  <!-- Statistik -->
  <div class="row g-4 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
      <div class="scard primary">
        <div class="sicon"><i class="bi bi-people-fill"></i></div>
        <div>
          <div class="sval"><?= $totalSiswa ?></div>
          <div class="slbl" style="color:#000;">Siswa Aktif</div>
        </div>
      </div>
    </div>
  </div>



  <!-- Absensi hari ini -->
  <div class="card mb-4 absensi-card" data-tilt>
    <div class="card-hd">
      <h2><i class="bi bi-calendar-check-fill"></i> Statistik Kehadiran Hari Ini</h2>

    </div>
    <div class="card-bd">
      <div class="row g-3">
        <?php
        $rekapCfg = [
            ['#10b981', 'bi-check-circle-fill', 'Hadir', $absHariIni['h']],
            ['#f59e0b', 'bi-thermometer-half', 'Sakit', $absHariIni['s']],
            ['#06b6d4', 'bi-envelope-fill', 'Izin', $absHariIni['i']],
            ['#ef4444', 'bi-x-circle-fill', 'Alpa', $absHariIni['a']]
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
    </div>
  </div>

  <!-- Grafik -->
  <div class="row g-3">
    <div class="col-12">
      <div class="card">
<div class="card-hd"><h2><i class="bi bi-bar-chart-line-fill"></i> Tren Kehadiran (7 Hari Terakhir)</h2></div>
        <div class="card-bd"><canvas id="ch" height="280"></canvas></div>
      </div>
    </div>
  </div>
  <!-- DATA SISWA (foto) -->
  <?php
    $dataSiswaTerbaru = db_fetch_all(db_query(
        "SELECT id, nis, nama, foto, kelas_id
        FROM siswa
        WHERE status='aktif'
        ORDER BY CAST(nis AS UNSIGNED) ASC
        LIMIT 200"


    ));
  ?>

  <style>
    .siswa-card{
      transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
      will-change: transform;
    }
    .siswa-card:hover{
      transform: translateY(-6px) scale(1.02);
      box-shadow: 0 14px 30px rgba(99,102,241,0.22);
      border-color: rgba(99,102,241,0.45) !important;
    }
  </style>
  <div class="card mb-4">

    <div class="card-hd">
      <h2><i class="bi bi-people-fill me-2"></i>Data Siswa</h2>
      <div class="text-muted" style="font-size:0.85rem;">Menampilkan siswa aktif dengan foto</div>
    </div>
    <div class="card-bd">
      <div class="row g-3">
        <?php if (empty($dataSiswaTerbaru)): ?>
          <div class="col-12 text-center py-4 text-muted">Belum ada data siswa.</div>
        <?php else: foreach ($dataSiswaTerbaru as $s): ?>
          <div class="col-6 col-md-4 col-lg-3">
            <div class="border rounded-4 p-3 h-100 siswa-card" style="background:#fff;">

              <div style="width:72px;height:72px;border-radius:50%;overflow:hidden;margin:0 auto 0.5rem;border:1px solid var(--border-color);background:#f1f5f9;">
                <?php if (!empty($s['foto'])): ?>
                  <img src="<?= BASE_URL ?>/public/uploads/siswa/<?= htmlspecialchars($s['foto']) ?>" style="width:100%;height:100%;object-fit:cover;" alt="Foto Siswa" />
                <?php else: ?>
                  <div class="w-100 h-100 d-flex align-items-center justify-content-center text-secondary" style="font-size: 2rem; font-weight: 700; text-transform: uppercase;">
                    <?= htmlspecialchars(substr($s['nama'] ?? '?', 0, 1)) ?>
                  </div>
                <?php endif; ?>
              </div>
              <div class="text-center fw-bold" style="font-size:0.95rem;line-height:1.2;"><?= htmlspecialchars($s['nama'] ?? '-') ?></div>
              <div class="text-center text-muted" style="font-size:0.8rem;">Absen: <?= htmlspecialchars($s['nis'] ?? '-') ?></div>

            </div>
          </div>
        <?php endforeach; endif; ?>
      </div>
    </div>
  </div>

</div><!-- /.page -->
</div><!-- /.main -->

  <script>
    // 3D tilt for Absensi Hari Ini cards (Hadir/Sakit/Izin/Alpa)

    document.addEventListener('DOMContentLoaded', function() {
      new Chart(document.getElementById('ch'), {
        type: 'bar',
        data: {
          labels: <?= $gLabel ?>,
          datasets: [
            { label: 'Hadir', data: <?= $gHadir ?>, backgroundColor: 'rgba(16, 185, 129, 0.75)', borderRadius: 6 },
            { label: 'Sakit', data: <?= $gSakit ?>, backgroundColor: 'rgba(245, 158, 11, 0.75)', borderRadius: 6 },
            { label: 'Izin',  data: <?= $gIzin ?>, backgroundColor: 'rgba(6, 182, 212, 0.75)', borderRadius: 6 },
            { label: 'Alpa',  data: <?= $gAlpa ?>,  backgroundColor: 'rgba(239, 68, 68, 0.75)',  borderRadius: 6 }
          ]
        },

        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { position: 'bottom' } },
          scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } }, x: { grid: { display: false } } }
        }
      });
    });
  </script>
  <?php require_once VIEW_PATH . 'layouts/footer.php'; ?>
