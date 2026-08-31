<?php

/**
 * ============================================================
 *  File    : app/controllers/AuthController.php
 *  Fungsi  : Menangani login, logout, dan validasi session
 * ============================================================
 */

require_once __DIR__ . '/../models/User.php';

class AuthController
{
    // ----------------------------------------------------------
    // Tampilkan halaman login
    // ----------------------------------------------------------
    public static function showLogin(): void
    {
        if (self::isLoggedIn()) {
            self::redirectToDashboard();
        }
        
        // Ambil daftar siswa untuk fitur login pencarian nama
        $listSiswa = db_fetch_all(db_query("SELECT id, nama, user_id, foto FROM siswa WHERE status='aktif' ORDER BY nama ASC"));

        
        require_once __DIR__ . '/../../views/auth/login.php';
    }

    // ----------------------------------------------------------
    // Tampilkan halaman register
    // ----------------------------------------------------------
    public static function showRegister(): void
    {
        if (self::isLoggedIn()) {
            self::redirectToDashboard();
        }
        // Ambil data kelas untuk pilihan registrasi siswa
        $listKelas = db_fetch_all(db_query("SELECT id, nama_kelas FROM kelas ORDER BY tingkat ASC, nama_kelas ASC"));
        require_once __DIR__ . '/../../views/auth/register.php';
    }

    // ----------------------------------------------------------
    // Proses form register (POST)
    // ----------------------------------------------------------
    public static function processRegister(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/register');
            exit;
        }

        $nama     = trim($_POST['nama']     ?? '');
        $username = trim($_POST['username'] ?? '');
        $email    = trim($_POST['email']    ?? '');
        $password = $_POST['password']         ?? '';
        $jk       = $_POST['jenis_kelamin'] ?? 'L';
        $passConf = $_POST['password_confirm'] ?? '';
        $role     = $_POST['role']             ?? 'siswa';
        $kelasId  = !empty($_POST['kelas_id']) ? (int)$_POST['kelas_id'] : null;

        // Validasi
        if (empty($nama) || empty($username) || empty($password)) {
            $_SESSION['reg_error'] = 'Nama, username, dan password wajib diisi.';
            header('Location: ' . BASE_URL . '/register');
            exit;
        }
        if (strlen($password) < 6) {
            $_SESSION['reg_error'] = 'Password minimal 6 karakter.';
            header('Location: ' . BASE_URL . '/register');
            exit;
        }
        if ($password !== $passConf) {
            $_SESSION['reg_error'] = 'Password dan konfirmasi tidak cocok.';
            header('Location: ' . BASE_URL . '/register');
            exit;
        }
        if (!in_array($role, ['admin','guru','siswa'], true)) {
            $role = 'siswa';
        }

        // Cek username sudah dipakai
        $existing = db_fetch_one(db_query(
            "SELECT id FROM users WHERE username=?", "s", [$username]
        ));
        if ($existing) {
            $_SESSION['reg_error'] = "Username '$username' sudah digunakan. Pilih username lain.";
            header('Location: ' . BASE_URL . '/register');
            exit;
        }

        // Cek email sudah dipakai (jika diisi)
        if (!empty($email)) {
            $existEmail = db_fetch_one(db_query(
                "SELECT id FROM users WHERE email=?", "s", [$email]
            ));
            if ($existEmail) {
                $_SESSION['reg_error'] = 'Email sudah terdaftar.';
                header('Location: ' . BASE_URL . '/register');
                exit;
            }
        }

        // Simpan user baru
        $hashedPass = password_hash($password, PASSWORD_BCRYPT);
        $emailVal   = !empty($email) ? $email : $username . '@sekolah.sch.id';

        $insertUser = db_query(
            "INSERT INTO users (nama, username, email, password, role, is_active)
             VALUES (?, ?, ?, ?, ?, 1)",
            "sssss",
            [$nama, $username, $emailVal, $hashedPass, $role]
        );

        if ($insertUser) {
            $newUserId = db_last_insert_id();
            
            // --- INTEGRASI TABEL ROLE ---
            if ($role === 'siswa') {
                // Ambil ID kelas pertama secara otomatis (10 PPLG 1)
                $firstKelas = db_fetch_one(db_query("SELECT id FROM kelas LIMIT 1"));
                $autoKelasId = $firstKelas['id'] ?? null;
                
                if (!$autoKelasId) {
                    $_SESSION['reg_error'] = 'Gagal registrasi: Data kelas belum tersedia di sistem.';
                    header('Location: ' . BASE_URL . '/register');
                    exit;
                }

                $nis = 'S' . date('Ymd') . rand(100, 999);
                db_query("INSERT INTO siswa (nama, nis, user_id, jenis_kelamin, kelas_id, status) VALUES (?, ?, ?, ?, ?, 'aktif')", "ssisi", [$nama, $nis, $newUserId, $jk, $autoKelasId]);
            } elseif ($role === 'guru') {
                $nip = 'G' . date('Ymd') . rand(100, 999);
                db_query("INSERT INTO guru (nama, nip, user_id, jenis_kelamin, status) VALUES (?, ?, ?, ?, 'aktif')", "ssis", [$nama, $nip, $newUserId, $jk]);
            }

            $_SESSION['reg_success'] = "Akun berhasil dibuat! Silakan login dengan username '$username'.";
        } else {
            $_SESSION['reg_error'] = 'Gagal menyimpan data ke database. Silakan coba lagi atau hubungi admin.';
        }

        header('Location: ' . BASE_URL . '/register');
        exit;
    }

    // ----------------------------------------------------------
    // Proses form login (POST)
    // ----------------------------------------------------------
    public static function processLogin(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        $loginType = $_POST['login_type'] ?? 'staff';

        if ($loginType === 'siswa') {
            // --- LOGIN SISWA VIA NAMA (TANPA PASSWORD) ---
            $userId = (int)($_POST['user_id'] ?? 0);
            if (!$userId) {
                self::redirectWithError('Data siswa tidak valid.');
            }

            $user = db_fetch_one(db_query("SELECT * FROM users WHERE id=?", "i", [$userId]));
            if (!$user || $user['role'] !== 'siswa') {
                self::redirectWithError('Akun siswa tidak ditemukan.');
            }


            if (!$user['is_active']) {
                self::redirectWithError('Akun Anda sedang dinonaktifkan.');
            }

            // Login berhasil
            self::createSession($user);
            User::updateLastLogin((int)$user['id']);
            self::redirectToDashboard();
        } else {
            // --- LOGIN ADMIN/GURU VIA USERNAME & PASSWORD ---
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $expectedRole = $loginType === 'guru' ? 'guru' : 'admin';


            if (empty($username) || empty($password)) {
                self::redirectWithError('Username dan password wajib diisi.');
            }

            $user = User::findByUsername($username);

            if (!$user || !password_verify($password, $user['password'])) {
                sleep(1); // Delay security
                self::redirectWithError('Username atau password salah.');
            }

            // Filter role sesuai tab login
            if ($user['role'] !== $expectedRole) {
                self::redirectWithError('Akun tidak sesuai role login yang dipilih.');
            }

            if (!$user['is_active']) {
                self::redirectWithError('Akun Anda sedang dinonaktifkan.');
            }


            // Login berhasil
            self::createSession($user);
            User::updateLastLogin((int)$user['id']);
            self::redirectToDashboard();
        }
    }

    // ----------------------------------------------------------
    // Logout: hancurkan session
    // ----------------------------------------------------------
    public static function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Hapus semua data session
        $_SESSION = [];

        // Hapus cookie session
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(), '', time() - 42000,
                $params["path"],   $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        session_destroy();
        header('Location: ' . BASE_URL . '/login');
        exit;
    }

    // ----------------------------------------------------------
    // Cek apakah user sudah login
    // ----------------------------------------------------------
    public static function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }

    // ----------------------------------------------------------
    // Wajib login — panggil di awal setiap halaman protected
    // ----------------------------------------------------------
    public static function requireLogin(): void
    {
        if (!self::isLoggedIn()) {
            $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
    }

    // ----------------------------------------------------------
    // Wajib role tertentu — panggil setelah requireLogin()
    // Contoh: AuthController::requireRole(['admin'])
    // ----------------------------------------------------------
    public static function requireRole(array $roles): void
    {
        self::requireLogin();
        $currentRole = $_SESSION['user_role'] ?? '';
        if (!in_array($currentRole, $roles, true)) {
            http_response_code(403);
            die('<h3>403 - Akses Ditolak. Anda tidak memiliki izin.</h3>');
        }
    }

    // ----------------------------------------------------------
    // Ambil data user aktif dari session
    // ----------------------------------------------------------
    public static function user(): array
    {
        return [
            'id'       => $_SESSION['user_id']    ?? null,
            'nama'     => $_SESSION['user_nama']   ?? '',
            'username' => $_SESSION['user_username']?? '',
            'role'     => $_SESSION['user_role']   ?? '',
            'foto'     => $_SESSION['user_foto']   ?? null,
        ];
    }

    /**
     * Halaman Profil
     */
    public static function profile(): void
    {
        self::requireLogin();
        $user = self::user();
        require_once __DIR__ . '/../../views/profile/index.php';
    }

    /**
     * Update Profil & Password
     */
    public static function updateProfile(): void
    {
        self::requireLogin();
        $userId = $_SESSION['user_id'];
        $currentUser = self::user();
        
        $nama    = trim($_POST['nama'] ?? '');
        $email   = trim($_POST['email'] ?? '');
        $newPass = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if ($currentUser['role'] === 'siswa') {
            $existingUser = db_fetch_one(db_query("SELECT email FROM users WHERE id = ?", "i", [$userId]));
            $email = $existingUser['email'] ?? '';
        }

        if (empty($nama) || ($currentUser['role'] !== 'siswa' && empty($email))) {
            $_SESSION['flash_message'] = ['type' => 'danger', 'text' => 'Nama dan Email wajib diisi.'];
            header('Location: ' . BASE_URL . '/profile');
            exit;
        }

        // --- HANDLE FOTO UPLOAD ---
        $fotoName = $_SESSION['user_foto'] ?? null;
        
        if (!empty($_POST['hapus_foto'])) {
            $uploadDir = BASE_PATH . 'public/uploads/siswa/';
            if ($fotoName && file_exists($uploadDir . $fotoName)) {
                @unlink($uploadDir . $fotoName);
            }
            $fotoName = null;
            $_SESSION['user_foto'] = null;
        } elseif (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
            $fileType = $_FILES['foto']['type'];
            
            if (in_array($fileType, $allowedTypes)) {
                $fileTmpPath = $_FILES['foto']['tmp_name'];
                $fileName = $_FILES['foto']['name'];
                $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                $newFileName = 'user_' . $userId . '_' . time() . '.' . $fileExtension;
                
                // Pastikan folder ada
                $uploadDir = BASE_PATH . 'public/uploads/siswa/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $destPath = $uploadDir . $newFileName;
                
                if (move_uploaded_file($fileTmpPath, $destPath)) {
                    // Hapus foto lama jika ada
                    if ($fotoName && file_exists($uploadDir . $fotoName)) {
                        @unlink($uploadDir . $fotoName);
                    }
                    $fotoName = $newFileName;
                    $_SESSION['user_foto'] = $fotoName;
                }
            } else {
                $_SESSION['flash_message'] = ['type' => 'danger', 'text' => 'Format foto tidak didukung (Gunakan JPG/PNG/WebP).'];
                header('Location: ' . BASE_URL . '/profile');
                exit;
            }
        }

        // Update basic info
        db_query("UPDATE users SET nama = ?, email = ?, foto = ? WHERE id = ?", "sssi", [$nama, $email, $fotoName, $userId]);

        // Jika user siswa, sinkronkan juga nama siswa di tabel siswa
        if ($currentUser['role'] === 'siswa') {
            db_query("UPDATE siswa SET nama = ? WHERE user_id = ?", "si", [$nama, $userId]);
        }
        
        // Update Session agar perubahan langsung terasa
        $_SESSION['user_nama'] = $nama;
        $_SESSION['user_foto'] = $fotoName;

        // Siswa tidak menggunakan password.
        if ($currentUser['role'] === 'siswa') {
            $_SESSION['flash_message'] = ['type' => 'success', 'text' => 'Profil berhasil diperbarui.'];
        } elseif (!empty($newPass)) {
            if (strlen($newPass) < 6) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'text' => 'Password baru minimal 6 karakter.'];
            } elseif ($newPass !== $confirm) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'text' => 'Konfirmasi password tidak cocok.'];
            } else {
                $hashed = password_hash($newPass, PASSWORD_BCRYPT);
                db_query("UPDATE users SET password = ? WHERE id = ?", "si", [$hashed, $userId]);
                $_SESSION['flash_message'] = ['type' => 'success', 'text' => 'Profil dan password berhasil diperbarui.'];
            }
        } else {
            $_SESSION['flash_message'] = ['type' => 'success', 'text' => 'Profil berhasil diperbarui.'];
        }

        header('Location: ' . BASE_URL . '/profile');
        exit;
    }

    // ==========================================================
    // PRIVATE HELPERS
    // ==========================================================

    // Buat session setelah login berhasil
    private static function createSession(array $user): void
    {
        // Regenerasi session ID (cegah session fixation attack)
        session_regenerate_id(true);

        $_SESSION['user_id']       = $user['id'];
        $_SESSION['user_nama']     = $user['nama'];
        $_SESSION['user_username'] = $user['username'];
        $_SESSION['user_role']     = $user['role'];
        $_SESSION['user_foto']     = $user['foto'];
        $_SESSION['login_time']    = time();
    }

    // Redirect ke dashboard sesuai role
    private static function redirectToDashboard(): void
    {
        $role = $_SESSION['user_role'] ?? 'siswa';
        $routes = [
            'admin' => BASE_URL . '/dashboard/admin',
            'guru'  => BASE_URL . '/dashboard/guru',
            'siswa' => BASE_URL . '/dashboard/siswa',
        ];
        $url = $routes[$role] ?? BASE_URL . '/dashboard';
        header("Location: $url");
        exit;
    }

    // Redirect kembali ke login dengan pesan error
    private static function redirectWithError(string $message): void
    {
        $_SESSION['login_error'] = $message;
        header('Location: ' . BASE_URL . '/login');
        exit;
    }
}
