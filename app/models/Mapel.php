<?php

/**
 * ============================================================
 *  File    : app/models/Mapel.php
 *  Fungsi  : Model untuk manajemen data mata pelajaran
 * ============================================================
 */

class Mapel
{
    public static function getAll(): array
    {
        $query = "SELECT * FROM mapel ORDER BY nama_mapel ASC";
        return db_fetch_all(db_query($query));
    }

    public static function getById(int $id): ?array
    {
        $query = "SELECT * FROM mapel WHERE id = ?";
        return db_fetch_one(db_query($query, "i", [$id]));
    }

    public static function create(array $data): bool
    {
        $query = "INSERT INTO mapel (kode_mapel, nama_mapel, deskripsi) VALUES (?, ?, ?)";
        db_query($query, "sss", [
            $data['kode_mapel'],
            $data['nama_mapel'],
            $data['deskripsi']
        ]);
        return db_affected_rows() > 0;
    }

    public static function update(int $id, array $data): bool
    {
        $query = "UPDATE mapel SET kode_mapel = ?, nama_mapel = ?, deskripsi = ? WHERE id = ?";
        db_query($query, "sssi", [
            $data['kode_mapel'],
            $data['nama_mapel'],
            $data['deskripsi'],
            $id
        ]);
        return db_affected_rows() >= 0;
    }

    public static function delete(int $id): bool
    {
        db_query("DELETE FROM mapel WHERE id = ?", "i", [$id]);
        return db_affected_rows() > 0;
    }
}
