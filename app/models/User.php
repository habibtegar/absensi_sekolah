<?php

/**
 * ============================================================
 *  File    : app/models/User.php
 *  Fungsi  : Query database tabel users
 * ============================================================
 */

require_once __DIR__ . '/../config/database.php';

class User
{
    // ----------------------------------------------------------
    // Cari user berdasarkan username
    // ----------------------------------------------------------
    public static function findByUsername(string $username): ?array
    {
        $result = db_query(
            "SELECT * FROM users WHERE username = ? AND is_active = 1 LIMIT 1",
            "s",
            [$username]
        );
        return db_fetch_one($result);
    }

    // ----------------------------------------------------------
    // Cari user berdasarkan ID
    // ----------------------------------------------------------
    public static function findById(int $id): ?array
    {
        $result = db_query(
            "SELECT id, nama, username, email, role, foto, last_login FROM users WHERE id = ? LIMIT 1",
            "i",
            [$id]
        );
        return db_fetch_one($result);
    }

    // ----------------------------------------------------------
    // Verifikasi password
    // ----------------------------------------------------------
    public static function verifyPassword(string $inputPassword, string $hashedPassword): bool
    {
        return password_verify($inputPassword, $hashedPassword);
    }

    // ----------------------------------------------------------
    // Update waktu login terakhir
    // ----------------------------------------------------------
    public static function updateLastLogin(int $userId): void
    {
        db_query(
            "UPDATE users SET last_login = NOW() WHERE id = ?",
            "i",
            [$userId]
        );
    }

    // ----------------------------------------------------------
    // Ganti password (dipakai juga untuk reset)
    // ----------------------------------------------------------
    public static function updatePassword(int $userId, string $newPassword): bool
    {
        $hashed = password_hash($newPassword, PASSWORD_BCRYPT);
        db_query(
            "UPDATE users SET password = ? WHERE id = ?",
            "si",
            [$hashed, $userId]
        );
        return db_affected_rows() > 0;
    }
}
