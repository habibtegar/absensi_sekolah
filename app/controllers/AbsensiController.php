<?php

/**
 * ============================================================
 *  File    : app/controllers/AbsensiController.php
 *  Fungsi  : Controller untuk input & rekap absensi
 * ============================================================
 */

require_once __DIR__ . '/../models/Absensi.php';
require_once __DIR__ . '/../models/Siswa.php';

class AbsensiController
{
    /**
     * Halaman Input Absensi
     */
    public static function input(): void
    {
        AuthController::requireRole(['admin', 'guru']);
        $user = AuthController::user();

        $kelasId = (int)($_GET['kelas_id'] ?? 0);
        $tanggal = $_GET['tanggal'] ?? date('Y-m-d');

        // Ambil daftar kelas
        $listKelas = db_fetch_all(db_query("SELECT id, nama_kelas FROM kelas ORDER BY tingkat ASC, nama_kelas ASC"));

        if ($kelasId === 0 && !empty($listKelas)) {
            $kelasId = (int)$listKelas[0]['id'];
        }

        // Ambil daftar siswa dan status absensi jika kelas sudah dipilih
        $siswa = [];
        if ($kelasId > 0) {
            $siswa = Absensi::getRekap($kelasId, $tanggal);
        }

        require_once __DIR__ . '/../../views/absensi/input.php';
    }

    /**
     * Proses Simpan Absensi
     */
    public static function store(): void
    {
        AuthController::requireRole(['admin', 'guru']);
        $user = AuthController::user();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/absensi/input');
            exit;
        }

        $data = [
            'kelas_id'   => (int)$_POST['kelas_id'],
            'tanggal'    => $_POST['tanggal'],
            'created_by' => $user['id'],
            'siswa'      => $_POST['status'] ?? [],
            'keterangan' => $_POST['keterangan'] ?? []
        ];

        if (Absensi::saveBulk($data)) {
            $_SESSION['flash_message'] = ['type' => 'success', 'text' => 'Absensi harian berhasil disimpan.'];
        } else {
            $_SESSION['flash_message'] = ['type' => 'danger', 'text' => 'Gagal menyimpan absensi.'];
        }

        header('Location: ' . BASE_URL . '/absensi/input?kelas_id=' . $data['kelas_id'] . '&tanggal=' . $data['tanggal']);
        exit;
    }

    /**
     * Halaman Rekap Absensi
     */
    public static function rekap(): void
    {
        AuthController::requireRole(['admin', 'guru']);
        
        $kelasId = (int)($_GET['kelas_id'] ?? 0);
        $bulan   = $_GET['bulan'] ?? date('m');
        $tahun   = $_GET['tahun'] ?? date('Y');

        $listKelas = db_fetch_all(db_query("SELECT id, nama_kelas FROM kelas ORDER BY tingkat ASC, nama_kelas ASC"));

        $rekap = [];
        if ($kelasId > 0) {
            // Query rekap bulanan per siswa
            $sql = "SELECT s.id, s.nis, s.nama,
                    SUM(CASE WHEN a.status = 'H' THEN 1 ELSE 0 END) as h,
                    SUM(CASE WHEN a.status = 'S' THEN 1 ELSE 0 END) as s,
                    SUM(CASE WHEN a.status = 'I' THEN 1 ELSE 0 END) as i,
                    SUM(CASE WHEN a.status = 'A' THEN 1 ELSE 0 END) as a,
                    COUNT(a.id) as total
                    FROM siswa s
                    LEFT JOIN absensi a ON s.id = a.siswa_id AND MONTH(a.tanggal) = ? AND YEAR(a.tanggal) = ?
                    WHERE s.kelas_id = ?
                    GROUP BY s.id
                    ORDER BY s.nama ASC";
            $rekap = db_fetch_all(db_query($sql, "ssi", [$bulan, $tahun, $kelasId]));
        }

        require_once __DIR__ . '/../../views/absensi/rekap.php';
    }
}
