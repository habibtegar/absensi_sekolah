<?php
require_once 'app/config/database.php';
$kelas = db_fetch_all(db_query("SELECT * FROM kelas"));
echo "Daftar Kelas:\n";
print_r($kelas);

$siswa = db_fetch_all(db_query("SELECT nama, nis FROM siswa"));
echo "\nDaftar Siswa:\n";
print_r($siswa);
