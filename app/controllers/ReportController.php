<?php

/**
 * ============================================================
 *  File    : app/controllers/ReportController.php
 *  Fungsi  : Controller untuk laporan absensi
 * ============================================================
 */

class ReportController
{
    public static function index(): void
    {
        AuthController::requireRole(['admin', 'guru']);
        $kelasId = (int)($_GET['kelas_id'] ?? 0);
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate   = $_GET['end_date'] ?? date('Y-m-d');

        $listKelas = db_fetch_all(db_query("SELECT id, nama_kelas FROM kelas ORDER BY tingkat ASC, nama_kelas ASC"));

        if ($kelasId === 0 && !empty($listKelas)) {
            $kelasId = (int)$listKelas[0]['id'];
        }

        $reports = [];
        if ($kelasId > 0) {
            $sql = "SELECT s.nis, s.nama,
                    SUM(CASE WHEN a.status = 'H' THEN 1 ELSE 0 END) as h,
                    SUM(CASE WHEN a.status = 'S' THEN 1 ELSE 0 END) as s,
                    SUM(CASE WHEN a.status = 'I' THEN 1 ELSE 0 END) as i,
                    SUM(CASE WHEN a.status = 'A' THEN 1 ELSE 0 END) as a,
                    COUNT(a.id) as total
                    FROM siswa s
                    LEFT JOIN absensi a ON s.id = a.siswa_id AND a.tanggal BETWEEN ? AND ?
                    WHERE s.kelas_id = ?
                    GROUP BY s.id
                    ORDER BY s.nama ASC";
            $reports = db_fetch_all(db_query($sql, "ssi", [$startDate, $endDate, $kelasId]));
        }

        require_once __DIR__ . '/../../views/laporan/index.php';
    }
}
