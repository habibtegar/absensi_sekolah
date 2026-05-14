<?php

/**
 * ============================================================
 *  File    : index.php
 *  Fungsi  : Entry point utama — semua request masuk ke sini
 * ============================================================
 */

// Load konfigurasi & database
// (session_start() dihandle di dalam config.php)
require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/config/database.php';

// Load semua controller yang dibutuhkan
require_once __DIR__ . '/app/controllers/AuthController.php';
require_once __DIR__ . '/app/controllers/SiswaController.php';
require_once __DIR__ . '/app/controllers/AbsensiController.php';
require_once __DIR__ . '/app/controllers/GuruController.php';
require_once __DIR__ . '/app/controllers/KelasController.php';
require_once __DIR__ . '/app/controllers/MapelController.php';
require_once __DIR__ . '/app/controllers/ReportController.php';
require_once __DIR__ . '/app/controllers/UserController.php';

// Arahkan ke router
require_once __DIR__ . '/router.php';
