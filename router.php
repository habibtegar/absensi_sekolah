<?php
/**
 * File: router.php
 * Fungsi: Mengarahkan URL ke controller / view yang sesuai
 */

// Ambil & bersihkan path
$basePath    = '/absensi_sekolah';
$requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if (str_starts_with($requestPath, $basePath)) {
    $requestPath = substr($requestPath, strlen($basePath));
}

$requestPath = trim($requestPath, '/') ?: 'login';
$method      = $_SERVER['REQUEST_METHOD'];
$routeKey    = $method . ' ' . $requestPath;

// ============================================================
// ROUTING
// ============================================================
switch ($routeKey) {

    // AUTH
    case 'GET login':
        AuthController::showLogin();
        break;

    case 'POST login/proses':
        AuthController::processLogin();
        break;

    case 'GET login/proses':
        header("Location: " . BASE_URL . "/login?err=bot");
        exit;
        break;

    case 'GET logout':
        AuthController::logout();
        break;

    case 'GET profile':
        AuthController::profile();
        break;

    case 'POST profile/update':
        AuthController::updateProfile();
        break;

    case 'GET register':
        AuthController::showRegister();
        break;

    case 'POST register/proses':
        AuthController::processRegister();
        break;

    // DASHBOARD
    case 'GET dashboard/admin':
        require_once __DIR__ . '/views/dashboard/admin.php';
        break;

    case 'GET dashboard/guru':
        require_once __DIR__ . '/views/dashboard/guru.php';
        break;

    case 'GET dashboard/siswa':
        require_once __DIR__ . '/views/dashboard/siswa.php';
        break;

    // --- SISWA ---
    case 'GET siswa':
        SiswaController::index();
        break;

    case 'GET siswa/tambah':
        SiswaController::create();
        break;

    case 'POST siswa/simpan':
        SiswaController::store();
        break;

    case 'GET siswa/edit':
        SiswaController::edit();
        break;

    case 'POST siswa/update':
        SiswaController::update();
        break;

    case 'POST siswa/hapus':
        SiswaController::delete();
        break;

    // --- GURU ---
    case 'GET guru':
        GuruController::index();
        break;
    case 'GET guru/tambah':
        GuruController::create();
        break;
    case 'POST guru/simpan':
        GuruController::store();
        break;
    case 'GET guru/edit':
        GuruController::edit();
        break;
    case 'POST guru/update':
        GuruController::update();
        break;
    case 'POST guru/hapus':
        GuruController::delete();
        break;

    // --- KELAS ---
    case 'GET kelas':
        KelasController::index();
        break;
    case 'GET kelas/tambah':
        KelasController::create();
        break;
    case 'POST kelas/simpan':
        KelasController::store();
        break;
    case 'GET kelas/edit':
        KelasController::edit();
        break;
    case 'POST kelas/update':
        KelasController::update();
        break;
    case 'POST kelas/hapus':
        KelasController::delete();
        break;

    // --- MAPEL ---
    case 'GET mapel':
        MapelController::index();
        break;
    case 'GET mapel/tambah':
        MapelController::create();
        break;
    case 'POST mapel/simpan':
        MapelController::store();
        break;
    case 'GET mapel/edit':
        MapelController::edit();
        break;
    case 'POST mapel/update':
        MapelController::update();
        break;
    case 'POST mapel/hapus':
        MapelController::delete();
        break;

    // --- ABSENSI ---
    case 'GET absensi':
    case 'GET absensi/input':
        AbsensiController::input();
        break;

    case 'POST absensi/simpan':
        AbsensiController::store();
        break;

    case 'GET absensi/rekap':
        AbsensiController::rekap();
        break;

    case 'GET absensi/saya':
        require_once __DIR__ . '/views/absensi/saya.php';
        break;

    // --- LAPORAN ---
    case 'GET laporan':
        ReportController::index();
        break;

    // --- PENGGUNA ---
    case 'GET users':
        UserController::index();
        break;
    case 'POST users/toggle':
        UserController::toggleStatus();
        break;
    case 'POST users/hapus':
        UserController::delete();
        break;

    // 404
    default:
        http_response_code(404);
        echo "<div style='font-family:sans-serif;text-align:center;padding:4rem'>
                <h1>404 &mdash; Halaman Tidak Ditemukan</h1>
                <p>Path: <code>" . htmlspecialchars($requestPath, ENT_QUOTES) . "</code></p>
                <a href='" . BASE_URL . "/login'>Kembali ke Login</a>
              </div>";
        break;
}
