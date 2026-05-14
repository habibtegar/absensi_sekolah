<?php

/**
 * ============================================================
 *  File    : app/models/Guru.php
 *  Fungsi  : Model untuk manajemen data guru
 * ============================================================
 */

class Guru
{
    public static function getAll(string $search = ''): array
    {
        if ($search) {
            $query = "SELECT g.*, u.username, u.email 
                      FROM guru g 
                      LEFT JOIN users u ON g.user_id = u.id 
                      WHERE g.nama LIKE ? OR g.nip LIKE ? 
                      ORDER BY g.nama ASC";
            return db_fetch_all(db_query($query, "ss", ["%$search%", "%$search%"]));
        }

        $query = "SELECT g.*, u.username, u.email 
                  FROM guru g 
                  LEFT JOIN users u ON g.user_id = u.id 
                  ORDER BY g.nama ASC";
        return db_fetch_all(db_query($query));
    }

    public static function getById(int $id): ?array
    {
        $query = "SELECT g.*, u.username, u.email 
                  FROM guru g 
                  LEFT JOIN users u ON g.user_id = u.id 
                  WHERE g.id = ?";
        return db_fetch_one(db_query($query, "i", [$id]));
    }

    public static function create(array $data): bool
    {
        $query = "INSERT INTO guru (nip, nama, jenis_kelamin, tempat_lahir, tanggal_lahir, alamat, no_telp, foto, user_id, status) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        db_query($query, "ssssssssis", [
            $data['nip'],
            $data['nama'],
            $data['jenis_kelamin'],
            $data['tempat_lahir'],
            $data['tanggal_lahir'],
            $data['alamat'],
            $data['no_telp'],
            $data['foto'],
            $data['user_id'],
            $data['status']
        ]);

        return db_affected_rows() > 0;
    }

    public static function update(int $id, array $data): bool
    {
        $query = "UPDATE guru SET 
                    nip = ?, nama = ?, jenis_kelamin = ?, 
                    tempat_lahir = ?, tanggal_lahir = ?, alamat = ?, 
                    no_telp = ?, foto = ?, status = ?
                  WHERE id = ?";
        
        db_query($query, "sssssssssi", [
            $data['nip'],
            $data['nama'],
            $data['jenis_kelamin'],
            $data['tempat_lahir'],
            $data['tanggal_lahir'],
            $data['alamat'],
            $data['no_telp'],
            $data['foto'],
            $data['status'],
            $id
        ]);

        return db_affected_rows() >= 0;
    }

    public static function delete(int $id): bool
    {
        db_query("DELETE FROM guru WHERE id = ?", "i", [$id]);
        return db_affected_rows() > 0;
    }
}
