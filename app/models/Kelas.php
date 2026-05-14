<?php

/**
 * ============================================================
 *  File    : app/models/Kelas.php
 *  Fungsi  : Model untuk manajemen data kelas
 * ============================================================
 */

class Kelas
{
    public static function getAll(): array
    {
        $query = "SELECT k.*, g.nama as nama_wali 
                  FROM kelas k 
                  LEFT JOIN guru g ON k.wali_kelas_id = g.id 
                  ORDER BY k.tingkat ASC, k.nama_kelas ASC";
        return db_fetch_all(db_query($query));
    }

    public static function getById(int $id): ?array
    {
        $query = "SELECT k.*, g.nama as nama_wali 
                  FROM kelas k 
                  LEFT JOIN guru g ON k.wali_kelas_id = g.id 
                  WHERE k.id = ?";
        return db_fetch_one(db_query($query, "i", [$id]));
    }

    public static function create(array $data): bool
    {
        $query = "INSERT INTO kelas (nama_kelas, tingkat, jurusan, tahun_ajaran, wali_kelas_id) 
                  VALUES (?, ?, ?, ?, ?)";
        db_query($query, "sissi", [
            $data['nama_kelas'],
            $data['tingkat'],
            $data['jurusan'],
            $data['tahun_ajaran'],
            $data['wali_kelas_id']
        ]);
        return db_affected_rows() > 0;
    }

    public static function update(int $id, array $data): bool
    {
        $query = "UPDATE kelas SET 
                    nama_kelas = ?, tingkat = ?, jurusan = ?, 
                    tahun_ajaran = ?, wali_kelas_id = ?
                  WHERE id = ?";
        db_query($query, "sissii", [
            $data['nama_kelas'],
            $data['tingkat'],
            $data['jurusan'],
            $data['tahun_ajaran'],
            $data['wali_kelas_id'],
            $id
        ]);
        return db_affected_rows() >= 0;
    }

    public static function delete(int $id): bool
    {
        db_query("DELETE FROM kelas WHERE id = ?", "i", [$id]);
        return db_affected_rows() > 0;
    }
}
