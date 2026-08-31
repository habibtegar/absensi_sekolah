<?php
require_once __DIR__ . '/../../app/config/config.php';
require_once __DIR__ . '/../../app/config/database.php';
require_once __DIR__ . '/../../app/controllers/AuthController.php';

AuthController::requireLogin();
AuthController::requireRole(['admin']);
$user = AuthController::user();

// Statistik
$totalSiswa = db_fetch_one(db_query("SELECT COUNT(*) AS t FROM siswa WHERE status='aktif'"))['t'] ?? 0;

$today = date('Y-m-d');
$abs = db_fetch_one(db_query(
    "SELECT SUM(status='H') h, SUM(status='S') s, SUM(status='I') i, SUM(status='A') a
     FROM absensi WHERE tanggal=?", "s", [$today]
)) ?? ['h'=>0,'s'=>0,'i'=>0,'a'=>0];

// Grafik 7 hari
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

$totalAbs = max(1, (int)$abs['h']+(int)$abs['s']+(int)$abs['i']+(int)$abs['a']);

// Siswa alpa terbanyak
$alpaTerbanyak = db_fetch_all(db_query(
    "SELECT s.nama, k.nama_kelas, COUNT(a.id) AS jml 
     FROM absensi a 
     JOIN siswa s ON a.siswa_id = s.id 
     JOIN kelas k ON a.kelas_id = k.id 
     WHERE a.status = 'A' AND MONTH(a.tanggal) = MONTH(CURDATE()) 
     GROUP BY a.siswa_id, s.nama, k.nama_kelas 
     ORDER BY jml DESC LIMIT 5"
));


// Absensi terbaru
$recent = db_fetch_all(db_query(
    "SELECT a.tanggal, a.status, s.nama nm, k.nama_kelas kls, m.nama_mapel mp
     FROM absensi a JOIN siswa s ON a.siswa_id=s.id JOIN kelas k ON a.kelas_id=k.id
     LEFT JOIN mapel m ON a.mapel_id=m.id
     ORDER BY a.created_at DESC LIMIT 7"
));

$statusMap = ['H'=>['Hadir','#10b981'],'S'=>['Sakit','#f59e0b'],'I'=>['Izin','#06b6d4'],'A'=>['Alpa','#ef4444']];
?>
<?php 
$pageTitle = 'Dashboard Admin';
require_once VIEW_PATH . 'layouts/header.php'; 
?>


<?php 
$breadcrumb = [];
require_once VIEW_PATH . 'layouts/sidebar.php'; 
require_once VIEW_PATH . 'layouts/navbar.php'; 
?>

<!-- MAIN -->
<div class="main" id="main">
<div class="page">

  <!-- PAGE HEADER -->
  <div class="ph mb-4">
    <h1>Dashboard Utama</h1>
    <p>Selamat datang kembali, <strong><?= htmlspecialchars($user['nama']) ?></strong>!</p>
  </div>

  <!-- STAT CARDS -->
  <div class="row g-4 mb-4">
    <?php $stats=[
      ['primary','bi-people-fill',$totalSiswa,'Siswa Aktif'],
      // Tambahkan stat lain jika ada
    ]; foreach($stats as [$cls,$ic,$val,$lbl]): ?>
    <div class="col-12 col-sm-6 col-xl-3">
      <div class="scard <?=$cls?>">
        <div class="sicon"><i class="bi <?=$ic?>"></i></div>
        <div>
          <div class="sval"><?= number_format($val) ?></div>
<div class="slbl" style="color:#000;"><?=$lbl?></div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- ABSENSI HARI INI -->
<div class="card mb-4 absensi-card" data-tilt>
    <div class="card-hd">
      <h2><i class="bi bi-calendar-check-fill"></i> Absensi Hari Ini — <?= date('d F Y') ?></h2>
      <a href="<?=BASE_URL?>/absensi/input" class="btn btn-sm" style="background:var(--primary);color:#fff;border-radius:8px;font-size:.78rem;padding:.35rem .8rem">
        <i class="bi bi-plus-lg me-1"></i>Input
      </a>
    </div>
    <div class="card-bd">
      <div class="row g-3">
        <?php
        $rekapCfg = [
            ['#10b981', 'bi-check-circle-fill', 'Hadir', $abs['h']],
            ['#f59e0b', 'bi-thermometer-half', 'Sakit', $abs['s']],
            ['#06b6d4', 'bi-envelope-fill', 'Izin', $abs['i']],
            ['#ef4444', 'bi-x-circle-fill', 'Alpa', $abs['a']]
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

  <!-- GRAFIK -->
  <div class="row g-3 mb-4">
    <div class="col-12">
      <div class="card">
        <div class="card-hd">
<h2><i class="bi bi-bar-chart-line-fill"></i> Tren Kehadiran (7 Hari Terakhir)</h2>
        </div>
        <div class="card-bd"><canvas id="ch" height="280"></canvas></div>
      </div>
    </div>
  </div>



    </div><!-- /.page -->
</div><!-- /.main -->


  <script>
    document.addEventListener('DOMContentLoaded', function() {
      new Chart(document.getElementById('ch'), {
        type: 'bar',
        data: {
          labels: <?= $gLabel ?>,
          datasets: [
            { label: 'Hadir', data: <?= $gHadir ?>, backgroundColor: 'rgba(16, 185, 129, 0.75)', borderRadius: 6 },
            { label: 'Sakit', data: <?= $gSakit ?>, backgroundColor: 'rgba(245, 158, 11, 0.75)', borderRadius: 6 },
            { label: 'Izin',  data: <?= $gIzin ?>,  backgroundColor: 'rgba(6, 182, 212, 0.75)',  borderRadius: 6 },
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
