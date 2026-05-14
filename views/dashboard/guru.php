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
            SUM(status='H') h, SUM(status='A') a
     FROM absensi WHERE tanggal >= DATE_SUB(CURDATE(), INTERVAL 29 DAY)
     GROUP BY tanggal ORDER BY tanggal ASC"
));
$gLabel = json_encode(array_column($grafik,'tgl'));
$gHadir = json_encode(array_column($grafik,'h'));
$gAlpa  = json_encode(array_column($grafik,'a'));

// Absensi terbaru (Global)
$recent = db_fetch_all(db_query(
    "SELECT a.tanggal, a.status, s.nama nm, k.nama_kelas kls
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
<body>
    <div class="overlay" id="overlay"></div>
<body>
<div class="overlay" id="overlay"></div>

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

  <div class="ph mb-4">
    <h1>👋 Halo, <?=htmlspecialchars(explode(' ',$user['nama'])[0])?>!</h1>
    <p><?=date('l, d F Y')?> &mdash; Panel Guru &mdash; <?=htmlspecialchars($guru['nama']??'-')?></p>
  </div>

  <!-- Statistik -->
  <div class="row g-4 mb-4">
    <div class="col-12 col-md-6 col-lg-4">
      <div class="scard primary">
        <div class="sicon"><i class="bi bi-people-fill"></i></div>
        <div>
          <div class="sval"><?= $totalSiswa ?></div>
          <div class="slbl">Siswa Aktif</div>
        </div>
      </div>
    </div>
  </div>



  <!-- Absensi hari ini -->
  <div class="card mb-4">
    <div class="card-hd">
      <h2><i class="bi bi-calendar-check-fill"></i> Statistik Kehadiran Hari Ini</h2>
      <a href="<?=BASE_URL?>/absensi/input" class="btn btn-sm" style="background:#6366f1;color:#fff;border-radius:8px;font-size:.78rem;padding:.35rem .8rem"><i class="bi bi-plus-lg me-1"></i>Input</a>
    </div>
    <div class="card-bd">
      <div class="row g-3">
        <?php $absCfg=[['ah','bi-check-circle-fill','Hadir',$absHariIni['h']],['as','bi-thermometer-half','Sakit',$absHariIni['s']],['ai','bi-envelope-fill','Izin',$absHariIni['i']],['aa','bi-x-circle-fill','Alpa',$absHariIni['a']]];
        foreach($absCfg as [$cls,$ic,$lbl,$val]): $pct=round((int)$val/$totalAbs*100); ?>
        <div class="col-6 col-md-3">
          <div class="abcard <?=$cls?>">
            <div><div class="num"><?=$val?></div><div class="lbl"><i class="bi <?=$ic?> me-1"></i><?=$lbl?></div></div>
            <div class="pct"><?=$pct?>%</div>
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
        <div class="card-hd"><h2><i class="bi bi-bar-chart-line-fill"></i> Tren Kehadiran (30 Hari Terakhir)</h2></div>
        <div class="card-bd"><canvas id="ch" height="280"></canvas></div>
      </div>
    </div>
  </div>
</div><!-- /.page -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      new Chart(document.getElementById('ch'), {
        type: 'bar',
        data: {
          labels: <?= $gLabel ?>,
          datasets: [
            { label: 'Hadir', data: <?= $gHadir ?>, backgroundColor: 'rgba(16, 185, 129, 0.75)', borderRadius: 6 },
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
