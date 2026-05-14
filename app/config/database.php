<?php

/**
 * ============================================================
 *  SISTEM ABSENSI SEKOLAH
 *  File    : app/config/database.php
 *  Fungsi  : Koneksi ke database MySQL menggunakan MySQLi
 * ============================================================
 */

// ------------------------------------------------------------
// Konfigurasi Database
// ------------------------------------------------------------
define('DB_HOST',    'localhost');
define('DB_USER',    'root');
define('DB_PASS',    '');
define('DB_NAME',    'absensi_sekolah');
define('DB_CHARSET', 'utf8mb4');

// ------------------------------------------------------------
// Fungsi koneksi: getDB()
// Mengembalikan object mysqli yang sudah terkoneksi.
// Gunakan fungsi ini di seluruh aplikasi.
// ------------------------------------------------------------
function getDB(): mysqli
{
    static $conn = null; // Simpan koneksi agar tidak buka ulang (singleton)

    if ($conn === null) {
        // Buat koneksi baru
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        // Cek error koneksi
        if ($conn->connect_errno) {
            // Catat error ke log server (jangan tampil ke user)
            error_log('[DB ERROR] Koneksi gagal: ' . $conn->connect_error);

            // Tampilkan pesan ramah ke user
            http_response_code(500);
            die(json_encode([
                'status'  => 'error',
                'message' => 'Koneksi database gagal. Hubungi administrator.'
            ]));
        }

        // Set charset untuk mendukung karakter unicode & emoji
        if (!$conn->set_charset(DB_CHARSET)) {
            error_log('[DB ERROR] Set charset gagal: ' . $conn->error);
        }

        // Set timezone MySQL sesuai server PHP
        $conn->query("SET time_zone = '+07:00'");
    }

    return $conn;
}

// ------------------------------------------------------------
// Fungsi helper: db_query()
// Eksekusi query dengan prepared statement (cegah SQL Injection).
//
// @param string $sql    Query dengan placeholder (?)
// @param string $types  Tipe parameter: s=string, i=integer,
//                       d=double, b=blob
// @param array  $params Array nilai yang akan di-bind
// @return mysqli_result|bool
//
// Contoh penggunaan:
//   $result = db_query("SELECT * FROM siswa WHERE kelas_id = ?", "i", [1]);
//   $rows   = db_fetch_all($result);
// ------------------------------------------------------------
function db_query(string $sql, string $types = '', array $params = []): mysqli_result|bool
{
    $conn = getDB();
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        error_log('[DB ERROR] Prepare gagal: ' . $conn->error . ' | Query: ' . $sql);
        return false;
    }

    // Bind parameter jika ada
    if ($types && count($params) > 0) {
        $stmt->bind_param($types, ...$params);
    }

    // Eksekusi query
    if (!$stmt->execute()) {
        $error = $stmt->error;
        error_log('[DB ERROR] Execute gagal: ' . $error . ' | Query: ' . $sql);
        $stmt->close();
        throw new Exception("Database Error: " . $error);
    }

    // Ambil result set (untuk SELECT)
    $result = $stmt->get_result();
    $stmt->close();

    // Untuk INSERT/UPDATE/DELETE, get_result() return false → kembalikan true
    return ($result !== false) ? $result : true;
}

// ------------------------------------------------------------
// Fungsi helper: db_fetch_all()
// Ambil semua baris hasil query sebagai array associative.
// ------------------------------------------------------------
function db_fetch_all(mysqli_result|bool $result): array
{
    if (!$result || !($result instanceof mysqli_result)) {
        return [];
    }
    return $result->fetch_all(MYSQLI_ASSOC);
}

// ------------------------------------------------------------
// Fungsi helper: db_fetch_one()
// Ambil satu baris hasil query sebagai array associative.
// ------------------------------------------------------------
function db_fetch_one(mysqli_result|bool $result): ?array
{
    if (!$result || !($result instanceof mysqli_result)) {
        return null;
    }
    return $result->fetch_assoc() ?: null;
}

// ------------------------------------------------------------
// Fungsi helper: db_last_insert_id()
// Ambil ID terakhir yang di-insert.
// ------------------------------------------------------------
function db_last_insert_id(): int
{
    return (int) getDB()->insert_id;
}

// ------------------------------------------------------------
// Fungsi helper: db_affected_rows()
// Ambil jumlah baris yang terpengaruh oleh INSERT/UPDATE/DELETE.
// ------------------------------------------------------------
function db_affected_rows(): int
{
    return (int) getDB()->affected_rows;
}

// ------------------------------------------------------------
// Fungsi helper: db_escape()
// Escape string untuk query manual (jika tidak pakai prepared stmt).
// LEBIH DISARANKAN pakai db_query() + prepared statement.
// ------------------------------------------------------------
function db_escape(string $value): string
{
    return getDB()->real_escape_string($value);
}
