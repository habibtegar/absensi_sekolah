<?php
require_once 'app/config/database.php';
// Drop unique index for NISN as it's no longer used and causes conflicts
try {
    db_query("ALTER TABLE siswa DROP INDEX uq_nisn");
    echo "Berhasil menghapus index unik NISN.\n";
} catch (Exception $e) {
    echo "Error atau index sudah dihapus: " . $e->getMessage() . "\n";
}
