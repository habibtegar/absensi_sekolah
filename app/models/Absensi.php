<?php

/**
 * ============================================================
 *  File    : app/models/Absensi.php
 *  Fungsi  : Model untuk manajemen data absensi siswa
 * ============================================================
 */

class Absensi
{
    /**
     * Simpan atau Update absensi (Bulk)
     */
    public static function saveBulk(array $data): bool
    {
        $db = getDB();
        $db->begin_transaction();

        try {
            foreach ($data['siswa'] as $siswaId => $status) {
                $ket = $data['keterangan'][$siswaId] ?? null;
                
                // Cek apakah sudah ada absensi harian untuk siswa ini di tanggal ini
                $existing = db_fetch_one(db_query(
                    "SELECT id FROM absensi WHERE siswa_id=? AND kelas_id=? AND tanggal=?",
                    "iis", [$siswaId, $data['kelas_id'], $data['tanggal']]
                ));

                if ($existing) {
                    // Update
                    db_query(
                        "UPDATE absensi SET status=?, keterangan=?, created_by=? WHERE id=?",
                        "ssii", [$status, $ket, $data['created_by'], $existing['id']]
                    );
                } else {
                    // Insert Baru
                    db_query(
                        "INSERT INTO absensi (siswa_id, kelas_id, tanggal, status, keterangan, created_by)
                         VALUES (?, ?, ?, ?, ?, ?)",
                        "iisssi", [
                            $siswaId, $data['kelas_id'], $data['tanggal'], 
                            $status, $ket, $data['created_by']
                        ]
                    );
                }
            }
            $db->commit();
            return true;
        } catch (Exception $e) {
            $db->rollback();
            error_log("[ABSENSI ERROR] " . $e->getMessage());
            return false;
        }
    }

    /**
     * Ambil rekap absensi per kelas & tanggal
     */
    public static function getRekap(int $kelasId, string $tanggal): array
    {
        $sql = "SELECT s.id, s.nama, s.nis, a.status, a.keterangan 
                FROM siswa s 
                LEFT JOIN absensi a ON s.id = a.siswa_id AND a.tanggal = ?
                WHERE s.kelas_id = ? 
                ORDER BY s.nama ASC";
        
        return db_fetch_all(db_query($sql, "si", [$tanggal, $kelasId]));
    }

    /**
     * Statistik ringkasan hari ini untuk guru
     */
    public static function getSummaryToday(int $guruId): array
    {
        $today = date('Y-m-d');
        $sql = "SELECT status, COUNT(*) as jml 
                FROM absensi 
                WHERE guru_id = ? AND tanggal = ? 
                GROUP BY status";
        $res = db_fetch_all(db_query($sql, "is", [$guruId, $today]));
        
        $stats = ['H'=>0, 'S'=>0, 'I'=>0, 'A'=>0];
        foreach ($res as $r) $stats[$r['status']] = (int)$r['jml'];
        return $stats;
    }
}
