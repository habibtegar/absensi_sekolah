<?php
require_once 'app/config/database.php';
require_once 'app/models/Siswa.php';

$data = [
    'nis'           => '99',
    'nama'          => 'Test Debug',
    'jenis_kelamin' => 'L',
    'tempat_lahir'  => 'Test',
    'tanggal_lahir' => '2000-01-01',
    'alamat'        => 'Test',
    'no_telp'       => '0812',
    'foto'          => null,
    'kelas_id'      => 1,
    'user_id'       => null,
    'status'        => 'aktif'
];

try {
    $res = Siswa::create($data);
    if ($res) {
        echo "Insert Berhasil!\n";
    } else {
        echo "Insert Gagal (tapi tidak ada exception)\n";
    }
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
