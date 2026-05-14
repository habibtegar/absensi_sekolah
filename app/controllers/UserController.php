<?php

/**
 * ============================================================
 *  File    : app/controllers/UserController.php
 *  Fungsi  : Controller untuk manajemen pengguna (admin only)
 * ============================================================
 */

require_once __DIR__ . '/../models/User.php';

class UserController
{
    public static function index(): void
    {
        AuthController::requireRole(['admin']);
        $users = db_fetch_all(db_query("SELECT id, nama, username, email, role, is_active, last_login FROM users ORDER BY role ASC, nama ASC"));
        require_once __DIR__ . '/../../views/users/index.php';
    }

    public static function toggleStatus(): void
    {
        AuthController::requireRole(['admin']);
        $id = (int)($_POST['id'] ?? 0);
        $status = (int)($_POST['status'] ?? 0);
        
        db_query("UPDATE users SET is_active = ? WHERE id = ?", "ii", [$status, $id]);
        $_SESSION['flash_message'] = ['type' => 'success', 'text' => 'Status pengguna berhasil diperbarui.'];
        header('Location: ' . BASE_URL . '/users');
        exit;
    }

    public static function delete(): void
    {
        AuthController::requireRole(['admin']);
        $id = (int)($_POST['id'] ?? 0);
        
        // Jangan hapus diri sendiri
        if ($id === $_SESSION['user_id']) {
            $_SESSION['flash_message'] = ['type' => 'danger', 'text' => 'Anda tidak bisa menghapus akun sendiri!'];
        } else {
            db_query("DELETE FROM users WHERE id = ?", "i", [$id]);
            $_SESSION['flash_message'] = ['type' => 'success', 'text' => 'Pengguna berhasil dihapus.'];
        }
        header('Location: ' . BASE_URL . '/users');
        exit;
    }
}
