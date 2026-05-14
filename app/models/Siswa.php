<?php

/**
 * ============================================================
 *  File    : app/models/Siswa.php
 *  Fungsi  : Model untuk manajemen data siswa
 * ============================================================
 */

class Siswa
{
    /**
     * Ambil semua data siswa dengan join kelas
     */
    public static function getAll(string $search = '', int $limit = 100): array
    {
        if ($search) {
            $query = "SELECT s.*, k.nama_kelas 
                      FROM siswa s 
                      LEFT JOIN kelas k ON s.kelas_id = k.id 
                      WHERE s.nama LIKE ? OR s.nis LIKE ?
                      ORDER BY s.nama ASC LIMIT ?";
            return db_fetch_all(db_query($query, "ssi", ["%$search%", "%$search%", $limit]));
        }

        $query = "SELECT s.*, k.nama_kelas 
                  FROM siswa s 
                  LEFT JOIN kelas k ON s.kelas_id = k.id 
                  ORDER BY s.nama ASC LIMIT ?";
        return db_fetch_all(db_query($query, "i", [$limit]));
    }

    /**
     * Ambil satu data siswa berdasarkan ID
     */
    public static function getById(int $id): ?array
    {
        $query = "SELECT s.*, k.nama_kelas, u.username, u.email 
                  FROM siswa s 
                  LEFT JOIN kelas k ON s.kelas_id = k.id 
                  LEFT JOIN users u ON s.user_id = u.id
                  WHERE s.id = ?";
        return db_fetch_one(db_query($query, "i", [$id]));
    }

    /**
     * Simpan data siswa baru
     */
    public static function create(array $data): bool
    {
        $query = "INSERT INTO siswa (nis, nama, jenis_kelamin, tempat_lahir, tanggal_lahir, alamat, no_telp, foto, kelas_id, user_id, status) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        return db_query($query, "ssssssssiis", [
            $data['nis'],
            $data['nama'],
            $data['jenis_kelamin'],
            $data['tempat_lahir'],
            $data['tanggal_lahir'],
            $data['alamat'],
            $data['no_telp'],
            $data['foto'],
            $data['kelas_id'],
            $data['user_id'],
            $data['status']
        ]) !== false;
    }

    /**
     * Update data siswa
     */
    public static function update(int $id, array $data): bool
    {
        $query = "UPDATE siswa SET 
                    nis = ?, nama = ?, jenis_kelamin = ?, 
                    tempat_lahir = ?, tanggal_lahir = ?, alamat = ?, 
                    no_telp = ?, foto = ?, kelas_id = ?, status = ?
                  WHERE id = ?";
        
        return db_query($query, "ssssssssisi", [
            $data['nis'],
            $data['nama'],
            $data['jenis_kelamin'],
            $data['tempat_lahir'],
            $data['tanggal_lahir'],
            $data['alamat'],
            $data['no_telp'],
            $data['foto'],
            $data['kelas_id'],
            $data['status'],
            $id
        ]) !== false;
    }

    /**
     * Hapus data siswa
     */
    public static function delete(int $id): bool
    {
        db_query("DELETE FROM siswa WHERE id = ?", "i", [$id]);
        return db_affected_rows() > 0;
    }
}
