<?php

/**
 * ============================================================
 *  File    : app/controllers/SiswaController.php
 *  Fungsi  : Controller untuk manajemen data siswa
 * ============================================================
 */

require_once __DIR__ . '/../models/Siswa.php';

class SiswaController
{
    /**
     * Tampilkan daftar siswa
     */
    public static function index(): void
    {
        AuthController::requireRole(['admin', 'guru']);
        
        $search = $_GET['search'] ?? '';
        $siswa  = Siswa::getAll($search);
        
        require_once __DIR__ . '/../../views/siswa/index.php';
    }

    /**
     * Form tambah siswa
     */
    public static function create(): void
    {
        AuthController::requireRole(['admin']);
        require_once __DIR__ . '/../../views/siswa/create.php';
    }

    /**
     * Proses simpan siswa
     */
    public static function store(): void
    {
        AuthController::requireRole(['admin']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/siswa');
            exit;
        }

        // Ambil ID kelas pertama secara otomatis
        $firstKelas = db_fetch_one(db_query("SELECT id FROM kelas LIMIT 1"));
        $autoKelasId = $firstKelas['id'] ?? null;

        $data = [
            'nis'           => trim($_POST['nis']),
            'nama'          => trim($_POST['nama']),
            'jenis_kelamin' => $_POST['jenis_kelamin'],
            'tempat_lahir'  => trim($_POST['tempat_lahir']),
            'tanggal_lahir' => $_POST['tanggal_lahir'],
            'alamat'        => trim($_POST['alamat']),
            'no_telp'       => trim($_POST['no_telp']),
            'kelas_id'      => $autoKelasId,
            'status'        => $_POST['status'],
            'user_id'       => null,
            'foto'          => null
        ];

        // Buat akun user secara otomatis agar siswa bisa login (fitur klik nama)
        $username = 'siswa_' . $data['nis'] . '_' . uniqid();
        $password = password_hash(uniqid(), PASSWORD_DEFAULT);
        
        db_query(
            "INSERT INTO users (username, password, nama, role, is_active) VALUES (?, ?, ?, 'siswa', 1)",
            "sss", [$username, $password, $data['nama']]
        );
        $data['user_id'] = db_last_insert_id();

        // Handle Upload Foto
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $data['foto'] = self::uploadFoto($_FILES['foto']);
        }

        try {
            if (Siswa::create($data)) {
                $_SESSION['flash_message'] = ['type' => 'success', 'text' => 'Data siswa berhasil ditambahkan.'];
                header('Location: ' . BASE_URL . '/siswa');
            } else {
                $_SESSION['flash_message'] = ['type' => 'danger', 'text' => 'Gagal menambahkan data siswa.'];
                header('Location: ' . BASE_URL . '/siswa/tambah');
            }
        } catch (Exception $e) {
            $_SESSION['flash_message'] = ['type' => 'danger', 'text' => 'Error: ' . $e->getMessage()];
            header('Location: ' . BASE_URL . '/siswa/tambah');
        }
        exit;
    }

    /**
     * Form edit siswa
     */
    public static function edit(): void
    {
        AuthController::requireRole(['admin']);
        
        $id = (int) ($_GET['id'] ?? 0);
        $s  = Siswa::getById($id);

        if (!$s) {
            $_SESSION['flash_message'] = ['type' => 'danger', 'text' => 'Data siswa tidak ditemukan.'];
            header('Location: ' . BASE_URL . '/siswa');
            exit;
        }
        
        require_once __DIR__ . '/../../views/siswa/edit.php';
    }

    /**
     * Proses update siswa
     */
    public static function update(): void
    {
        AuthController::requireRole(['admin']);

        $id = (int) ($_POST['id'] ?? 0);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $id === 0) {
            header('Location: ' . BASE_URL . '/siswa');
            exit;
        }

        $existingSiswa = Siswa::getById($id);
        if (!$existingSiswa) {
            header('Location: ' . BASE_URL . '/siswa');
            exit;
        }

        // Ambil ID kelas pertama secara otomatis
        $firstKelas = db_fetch_one(db_query("SELECT id FROM kelas LIMIT 1"));
        $autoKelasId = $firstKelas['id'] ?? null;

        $data = [
            'nis'           => trim($_POST['nis']),
            'nama'          => trim($_POST['nama']),
            'jenis_kelamin' => $_POST['jenis_kelamin'],
            'tempat_lahir'  => trim($_POST['tempat_lahir']),
            'tanggal_lahir' => $_POST['tanggal_lahir'],
            'alamat'        => trim($_POST['alamat']),
            'no_telp'       => trim($_POST['no_telp']),
            'kelas_id'      => $autoKelasId,
            'status'        => $_POST['status'],
            'foto'          => $existingSiswa['foto']
        ];

        // Hapus Foto jika user menekan tombol hapus
        $hapusFoto = ($_POST['hapus_foto'] ?? '0') === '1';
        if ($hapusFoto) {
            if (!empty($existingSiswa['foto'])) {
                $oldPath = __DIR__ . '/../../public/uploads/siswa/' . $existingSiswa['foto'];
                if (file_exists($oldPath)) unlink($oldPath);
            }
            $data['foto'] = null;
        }

        // Handle Upload Foto Baru (jika ada)
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            // Hapus foto lama jika ada
            if ($existingSiswa['foto']) {
                $oldPath = __DIR__ . '/../../public/uploads/siswa/' . $existingSiswa['foto'];
                if (file_exists($oldPath)) unlink($oldPath);
            }
            $data['foto'] = self::uploadFoto($_FILES['foto']);
        }


        try {
            if (Siswa::update($id, $data)) {
                $_SESSION['flash_message'] = ['type' => 'success', 'text' => 'Data siswa berhasil diperbarui.'];
            } else {
                $_SESSION['flash_message'] = ['type' => 'info', 'text' => 'Tidak ada perubahan data yang disimpan.'];
            }
        } catch (Exception $e) {
            $_SESSION['flash_message'] = ['type' => 'danger', 'text' => 'Error: ' . $e->getMessage()];
        }

        header('Location: ' . BASE_URL . '/siswa');
        exit;
    }

    /**
     * Proses hapus siswa
     */
    public static function delete(): void
    {
        AuthController::requireRole(['admin']);

        $id = (int) ($_POST['id'] ?? 0);
        $s  = Siswa::getById($id);

        if ($s) {
            // Hapus foto
            if ($s['foto']) {
                $path = __DIR__ . '/../../public/uploads/siswa/' . $s['foto'];
                if (file_exists($path)) unlink($path);
            }
            
            Siswa::delete($id);
            $_SESSION['flash_message'] = ['type' => 'success', 'text' => 'Data siswa berhasil dihapus.'];
        }

        header('Location: ' . BASE_URL . '/siswa');
        exit;
    }

    /**
     * Helper untuk upload foto
     */
    private static function uploadFoto(array $file): ?string
    {
        $targetDir = __DIR__ . '/../../public/uploads/siswa/';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $fileName = 'siswa_' . time() . '_' . uniqid() . '.' . $ext;
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            return $fileName;
        }

        return null;
    }
}
