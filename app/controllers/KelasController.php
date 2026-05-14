<?php

/**
 * ============================================================
 *  File    : app/controllers/KelasController.php
 *  Fungsi  : Controller untuk manajemen data kelas
 * ============================================================
 */

require_once __DIR__ . '/../models/Kelas.php';
require_once __DIR__ . '/../models/Guru.php';

class KelasController
{
    public static function index(): void
    {
        AuthController::requireRole(['admin']);
        $kelas = Kelas::getAll();
        require_once __DIR__ . '/../../views/kelas/index.php';
    }

    public static function create(): void
    {
        AuthController::requireRole(['admin']);
        $guru = Guru::getAll(); // Untuk pilihan wali kelas
        require_once __DIR__ . '/../../views/kelas/create.php';
    }

    public static function store(): void
    {
        AuthController::requireRole(['admin']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/kelas');
            exit;
        }

        $data = [
            'nama_kelas'    => trim($_POST['nama_kelas']),
            'tingkat'       => (int)$_POST['tingkat'],
            'jurusan'       => trim($_POST['jurusan']),
            'tahun_ajaran'  => trim($_POST['tahun_ajaran']),
            'wali_kelas_id' => !empty($_POST['wali_kelas_id']) ? (int)$_POST['wali_kelas_id'] : null
        ];

        if (Kelas::create($data)) {
            $_SESSION['flash_message'] = ['type' => 'success', 'text' => 'Kelas berhasil ditambahkan.'];
        } else {
            $_SESSION['flash_message'] = ['type' => 'danger', 'text' => 'Gagal menambahkan kelas.'];
        }
        header('Location: ' . BASE_URL . '/kelas');
        exit;
    }

    public static function edit(): void
    {
        AuthController::requireRole(['admin']);
        $id = (int)($_GET['id'] ?? 0);
        $k = Kelas::getById($id);
        if (!$k) {
            header('Location: ' . BASE_URL . '/kelas');
            exit;
        }
        $guru = Guru::getAll();
        require_once __DIR__ . '/../../views/kelas/edit.php';
    }

    public static function update(): void
    {
        AuthController::requireRole(['admin']);
        $id = (int)($_POST['id'] ?? 0);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $id === 0) {
            header('Location: ' . BASE_URL . '/kelas');
            exit;
        }

        $data = [
            'nama_kelas'    => trim($_POST['nama_kelas']),
            'tingkat'       => (int)$_POST['tingkat'],
            'jurusan'       => trim($_POST['jurusan']),
            'tahun_ajaran'  => trim($_POST['tahun_ajaran']),
            'wali_kelas_id' => !empty($_POST['wali_kelas_id']) ? (int)$_POST['wali_kelas_id'] : null
        ];

        if (Kelas::update($id, $data)) {
            $_SESSION['flash_message'] = ['type' => 'success', 'text' => 'Kelas berhasil diperbarui.'];
        }
        header('Location: ' . BASE_URL . '/kelas');
        exit;
    }

    public static function delete(): void
    {
        AuthController::requireRole(['admin']);
        $id = (int)($_POST['id'] ?? 0);
        if (Kelas::delete($id)) {
            $_SESSION['flash_message'] = ['type' => 'success', 'text' => 'Kelas berhasil dihapus.'];
        }
        header('Location: ' . BASE_URL . '/kelas');
        exit;
    }
}
