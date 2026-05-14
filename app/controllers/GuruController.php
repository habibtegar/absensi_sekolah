<?php

/**
 * ============================================================
 *  File    : app/controllers/GuruController.php
 *  Fungsi  : Controller untuk manajemen data guru
 * ============================================================
 */

require_once __DIR__ . '/../models/Guru.php';

class GuruController
{
    public static function index(): void
    {
        AuthController::requireRole(['admin']);
        $search = $_GET['search'] ?? '';
        $guru = Guru::getAll($search);
        require_once __DIR__ . '/../../views/guru/index.php';
    }

    public static function create(): void
    {
        AuthController::requireRole(['admin']);
        require_once __DIR__ . '/../../views/guru/create.php';
    }

    public static function store(): void
    {
        AuthController::requireRole(['admin']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/guru');
            exit;
        }

        $data = [
            'nip'           => trim($_POST['nip']),
            'nama'          => trim($_POST['nama']),
            'jenis_kelamin' => $_POST['jenis_kelamin'],
            'tempat_lahir'  => trim($_POST['tempat_lahir']),
            'tanggal_lahir' => $_POST['tanggal_lahir'],
            'alamat'        => trim($_POST['alamat']),
            'no_telp'       => trim($_POST['no_telp']),
            'status'        => $_POST['status'],
            'user_id'       => null,
            'foto'          => null
        ];

        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $data['foto'] = self::uploadFoto($_FILES['foto']);
        }

        if (Guru::create($data)) {
            $_SESSION['flash_message'] = ['type' => 'success', 'text' => 'Data guru berhasil ditambahkan.'];
            header('Location: ' . BASE_URL . '/guru');
        } else {
            $_SESSION['flash_message'] = ['type' => 'danger', 'text' => 'Gagal menambahkan data guru.'];
            header('Location: ' . BASE_URL . '/guru/tambah');
        }
        exit;
    }

    public static function edit(): void
    {
        AuthController::requireRole(['admin']);
        $id = (int)($_GET['id'] ?? 0);
        $g = Guru::getById($id);
        if (!$g) {
            header('Location: ' . BASE_URL . '/guru');
            exit;
        }
        require_once __DIR__ . '/../../views/guru/edit.php';
    }

    public static function update(): void
    {
        AuthController::requireRole(['admin']);
        $id = (int)($_POST['id'] ?? 0);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $id === 0) {
            header('Location: ' . BASE_URL . '/guru');
            exit;
        }

        $existing = Guru::getById($id);
        $data = [
            'nip'           => trim($_POST['nip']),
            'nama'          => trim($_POST['nama']),
            'jenis_kelamin' => $_POST['jenis_kelamin'],
            'tempat_lahir'  => trim($_POST['tempat_lahir']),
            'tanggal_lahir' => $_POST['tanggal_lahir'],
            'alamat'        => trim($_POST['alamat']),
            'no_telp'       => trim($_POST['no_telp']),
            'status'        => $_POST['status'],
            'foto'          => $existing['foto']
        ];

        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            if ($existing['foto']) {
                $oldPath = __DIR__ . '/../../public/uploads/guru/' . $existing['foto'];
                if (file_exists($oldPath)) unlink($oldPath);
            }
            $data['foto'] = self::uploadFoto($_FILES['foto']);
        }

        if (Guru::update($id, $data)) {
            $_SESSION['flash_message'] = ['type' => 'success', 'text' => 'Data guru berhasil diperbarui.'];
        }
        header('Location: ' . BASE_URL . '/guru');
        exit;
    }

    public static function delete(): void
    {
        AuthController::requireRole(['admin']);
        $id = (int)($_POST['id'] ?? 0);
        $g = Guru::getById($id);
        if ($g) {
            if ($g['foto']) {
                $path = __DIR__ . '/../../public/uploads/guru/' . $g['foto'];
                if (file_exists($path)) unlink($path);
            }
            Guru::delete($id);
            $_SESSION['flash_message'] = ['type' => 'success', 'text' => 'Data guru berhasil dihapus.'];
        }
        header('Location: ' . BASE_URL . '/guru');
        exit;
    }

    private static function uploadFoto(array $file): ?string
    {
        $targetDir = __DIR__ . '/../../public/uploads/guru/';
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $fileName = 'guru_' . time() . '_' . uniqid() . '.' . $ext;
        if (move_uploaded_file($file['tmp_name'], $targetDir . $fileName)) return $fileName;
        return null;
    }
}
