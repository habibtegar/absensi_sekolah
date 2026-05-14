<?php

/**
 * ============================================================
 *  File    : app/controllers/MapelController.php
 *  Fungsi  : Controller untuk manajemen data mata pelajaran
 * ============================================================
 */

require_once __DIR__ . '/../models/Mapel.php';

class MapelController
{
    public static function index(): void
    {
        AuthController::requireRole(['admin']);
        $mapel = Mapel::getAll();
        require_once __DIR__ . '/../../views/mapel/index.php';
    }

    public static function create(): void
    {
        AuthController::requireRole(['admin']);
        require_once __DIR__ . '/../../views/mapel/create.php';
    }

    public static function store(): void
    {
        AuthController::requireRole(['admin']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/mapel');
            exit;
        }

        $data = [
            'kode_mapel' => trim($_POST['kode_mapel']),
            'nama_mapel' => trim($_POST['nama_mapel']),
            'deskripsi'  => trim($_POST['deskripsi'])
        ];

        if (Mapel::create($data)) {
            $_SESSION['flash_message'] = ['type' => 'success', 'text' => 'Mata pelajaran berhasil ditambahkan.'];
        } else {
            $_SESSION['flash_message'] = ['type' => 'danger', 'text' => 'Gagal menambahkan mata pelajaran.'];
        }
        header('Location: ' . BASE_URL . '/mapel');
        exit;
    }

    public static function edit(): void
    {
        AuthController::requireRole(['admin']);
        $id = (int)($_GET['id'] ?? 0);
        $m = Mapel::getById($id);
        if (!$m) {
            header('Location: ' . BASE_URL . '/mapel');
            exit;
        }
        require_once __DIR__ . '/../../views/mapel/edit.php';
    }

    public static function update(): void
    {
        AuthController::requireRole(['admin']);
        $id = (int)($_POST['id'] ?? 0);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $id === 0) {
            header('Location: ' . BASE_URL . '/mapel');
            exit;
        }

        $data = [
            'kode_mapel' => trim($_POST['kode_mapel']),
            'nama_mapel' => trim($_POST['nama_mapel']),
            'deskripsi'  => trim($_POST['deskripsi'])
        ];

        if (Mapel::update($id, $data)) {
            $_SESSION['flash_message'] = ['type' => 'success', 'text' => 'Mata pelajaran berhasil diperbarui.'];
        }
        header('Location: ' . BASE_URL . '/mapel');
        exit;
    }

    public static function delete(): void
    {
        AuthController::requireRole(['admin']);
        $id = (int)($_POST['id'] ?? 0);
        if (Mapel::delete($id)) {
            $_SESSION['flash_message'] = ['type' => 'success', 'text' => 'Mata pelajaran berhasil dihapus.'];
        }
        header('Location: ' . BASE_URL . '/mapel');
        exit;
    }
}
