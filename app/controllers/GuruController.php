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

        $inputUsername = trim($_POST['username'] ?? '');
        $inputPassword = $_POST['password'] ?? '';

        if (empty($inputUsername)) {
            $inputUsername = strtolower(str_replace(' ', '', trim($_POST['nip'])));
        }
        if (empty($inputUsername)) {
            $inputUsername = 'guru_' . time();
        }

        try {
            // Check if username already exists
            $checkUser = db_fetch_one(db_query("SELECT id FROM users WHERE username = ?", "s", [$inputUsername]));
            if ($checkUser) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'text' => 'Gagal: Username sudah digunakan. Silakan gunakan NIP atau username lain.'];
                header('Location: ' . BASE_URL . '/guru/tambah');
                exit;
            }

            if (empty($inputPassword)) {
                $inputPassword = $inputUsername;
            }

            $newPasswordHash = password_hash($inputPassword, PASSWORD_DEFAULT);
            $email = $inputUsername . '@sekolah.sch.id';

            // Create User account first
            db_query("INSERT INTO users (nama, username, email, password, role, is_active) VALUES (?, ?, ?, ?, 'guru', 1)", "ssss", [trim($_POST['nama']), $inputUsername, $email, $newPasswordHash]);
            $newUserId = db_last_insert_id();

            $data = [
                'nip'           => trim($_POST['nip']),
                'nama'          => trim($_POST['nama']),
                'jenis_kelamin' => $_POST['jenis_kelamin'],
                'tempat_lahir'  => trim($_POST['tempat_lahir']),
                'tanggal_lahir' => $_POST['tanggal_lahir'],
                'alamat'        => trim($_POST['alamat']),
                'no_telp'       => trim($_POST['no_telp']),
                'status'        => $_POST['status'],
                'user_id'       => $newUserId,
                'foto'          => null
            ];

            if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
                $data['foto'] = self::uploadFoto($_FILES['foto']);
            }

            if (Guru::create($data)) {
                $_SESSION['flash_message'] = ['type' => 'success', 'text' => 'Data guru berhasil ditambahkan.'];
                header('Location: ' . BASE_URL . '/guru');
            } else {
                db_query("DELETE FROM users WHERE id = ?", "i", [$newUserId]);
                $_SESSION['flash_message'] = ['type' => 'danger', 'text' => 'Gagal menambahkan data guru.'];
                header('Location: ' . BASE_URL . '/guru/tambah');
            }
        } catch (Exception $e) {
            if (isset($newUserId)) {
                db_query("DELETE FROM users WHERE id = ?", "i", [$newUserId]);
            }
            $_SESSION['flash_message'] = ['type' => 'danger', 'text' => 'Terjadi kesalahan: ' . $e->getMessage()];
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

        if (!empty($_POST['hapus_foto'])) {
            if ($existing['foto']) {
                $oldPath = __DIR__ . '/../../public/uploads/guru/' . $existing['foto'];
                if (file_exists($oldPath)) @unlink($oldPath);
            }
            $data['foto'] = null;
        } elseif (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            if ($existing['foto']) {
                $oldPath = __DIR__ . '/../../public/uploads/guru/' . $existing['foto'];
                if (file_exists($oldPath)) @unlink($oldPath);
            }
            $data['foto'] = self::uploadFoto($_FILES['foto']);
        }

        // Handle Account Login Information
        $inputUsername = trim($_POST['username'] ?? '');
        $inputPassword = $_POST['password'] ?? '';

        if (!empty($inputUsername) || !empty($inputPassword)) {
            // Check if username is already taken by someone else
            if (!empty($inputUsername)) {
                $checkUser = db_fetch_one(db_query("SELECT id FROM users WHERE username = ? AND id != ?", "si", [$inputUsername, $existing['user_id'] ?? 0]));
                if ($checkUser) {
                    $_SESSION['flash_message'] = ['type' => 'danger', 'text' => 'Username sudah digunakan oleh akun lain.'];
                    header('Location: ' . BASE_URL . '/guru/edit?id=' . $id);
                    exit;
                }
            }

            if (!empty($existing['user_id'])) {
                // Update existing user account
                if (!empty($inputUsername)) {
                    db_query("UPDATE users SET username = ? WHERE id = ?", "si", [$inputUsername, $existing['user_id']]);
                }
                if (!empty($inputPassword)) {
                    $newPasswordHash = password_hash($inputPassword, PASSWORD_DEFAULT);
                    db_query("UPDATE users SET password = ? WHERE id = ?", "si", [$newPasswordHash, $existing['user_id']]);
                }
            } else {
                // Create new user account if one doesn't exist yet
                if (empty($inputUsername)) {
                    $inputUsername = strtolower(str_replace(' ', '', $data['nip']));
                }
                if (empty($inputUsername)) $inputUsername = 'guru_' . time();
                
                if (empty($inputPassword)) {
                    $inputPassword = $inputUsername; // fallback default password
                }
                
                $newPasswordHash = password_hash($inputPassword, PASSWORD_DEFAULT);
                $email = $inputUsername . '@sekolah.sch.id';
                
                db_query("INSERT INTO users (nama, username, email, password, role, is_active) VALUES (?, ?, ?, ?, 'guru', 1)", "ssss", [$data['nama'], $inputUsername, $email, $newPasswordHash]);
                $newUserId = db_last_insert_id();
                db_query("UPDATE guru SET user_id = ? WHERE id = ?", "ii", [$newUserId, $id]);
            }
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
