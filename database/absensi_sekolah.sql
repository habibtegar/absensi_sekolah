-- ============================================================
--  SISTEM ABSENSI SEKOLAH
--  File    : absensi_sekolah.sql
--  Versi   : 1.0
--  Dibuat  : 2026-05-14
--  Deskripsi: Schema database lengkap + data awal
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+07:00";
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

-- ------------------------------------------------------------
-- Buat & Pilih Database
-- ------------------------------------------------------------
CREATE DATABASE IF NOT EXISTS `absensi_sekolah`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `absensi_sekolah`;

-- ============================================================
-- TABEL 1: users
-- Menyimpan akun login semua role (admin, guru, siswa)
-- ============================================================
CREATE TABLE `users` (
  `id`         INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `nama`       VARCHAR(100)    NOT NULL,
  `username`   VARCHAR(50)     NOT NULL,
  `email`      VARCHAR(100)    NOT NULL,
  `password`   VARCHAR(255)    NOT NULL COMMENT 'Gunakan password_hash() PHP',
  `role`       ENUM('admin','guru','siswa') NOT NULL DEFAULT 'siswa',
  `is_active`  TINYINT(1)      NOT NULL DEFAULT 1 COMMENT '1=aktif, 0=nonaktif',
  `foto`       VARCHAR(255)    DEFAULT NULL,
  `last_login` DATETIME        DEFAULT NULL,
  `created_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_username` (`username`),
  UNIQUE KEY `uq_email`    (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABEL 2: mapel (Mata Pelajaran)
-- ============================================================
CREATE TABLE `mapel` (
  `id`          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `kode_mapel`  VARCHAR(10)   NOT NULL,
  `nama_mapel`  VARCHAR(100)  NOT NULL,
  `deskripsi`   TEXT          DEFAULT NULL,
  `created_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_kode_mapel` (`kode_mapel`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABEL 3: guru
-- Data pribadi guru, berelasi ke users
-- ============================================================
CREATE TABLE `guru` (
  `id`              INT UNSIGNED   NOT NULL AUTO_INCREMENT,
  `nip`             VARCHAR(30)    DEFAULT NULL,
  `nama`            VARCHAR(100)   NOT NULL,
  `jenis_kelamin`   ENUM('L','P')  NOT NULL,
  `tempat_lahir`    VARCHAR(50)    DEFAULT NULL,
  `tanggal_lahir`   DATE           DEFAULT NULL,
  `alamat`          TEXT           DEFAULT NULL,
  `no_telp`         VARCHAR(20)    DEFAULT NULL,
  `foto`            VARCHAR(255)   DEFAULT NULL,
  `status`          ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `user_id`         INT UNSIGNED   DEFAULT NULL COMMENT 'FK ke users (jika guru punya akun login)',
  `created_at`      TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`      TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_nip`     (`nip`),
  UNIQUE KEY `uq_user_id` (`user_id`),
  CONSTRAINT `fk_guru_user`
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABEL 4: kelas
-- Data kelas, berelasi ke guru (wali kelas)
-- ============================================================
CREATE TABLE `kelas` (
  `id`            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `nama_kelas`    VARCHAR(20)   NOT NULL COMMENT 'Contoh: X IPA 1',
  `tingkat`       TINYINT       NOT NULL COMMENT 'Contoh: 10, 11, 12',
  `jurusan`       VARCHAR(50)   DEFAULT NULL COMMENT 'Contoh: IPA, IPS, TKJ',
  `tahun_ajaran`  VARCHAR(10)   NOT NULL COMMENT 'Contoh: 2025/2026',
  `wali_kelas_id` INT UNSIGNED  DEFAULT NULL,
  `created_at`    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_kelas_wali`
    FOREIGN KEY (`wali_kelas_id`) REFERENCES `guru`(`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABEL 5: siswa
-- Data pribadi siswa, berelasi ke kelas dan users
-- ============================================================
CREATE TABLE `siswa` (
  `id`             INT UNSIGNED   NOT NULL AUTO_INCREMENT,
  `nis`            VARCHAR(20)    NOT NULL COMMENT 'Nomor Induk Siswa',
  `nisn`           VARCHAR(20)    DEFAULT NULL COMMENT 'Nomor Induk Siswa Nasional',
  `nama`           VARCHAR(100)   NOT NULL,
  `jenis_kelamin`  ENUM('L','P')  NOT NULL,
  `tempat_lahir`   VARCHAR(50)    DEFAULT NULL,
  `tanggal_lahir`  DATE           DEFAULT NULL,
  `alamat`         TEXT           DEFAULT NULL,
  `no_telp`        VARCHAR(20)    DEFAULT NULL COMMENT 'No. HP orang tua/siswa',
  `foto`           VARCHAR(255)   DEFAULT NULL,
  `kelas_id`       INT UNSIGNED   DEFAULT NULL,
  `user_id`        INT UNSIGNED   DEFAULT NULL COMMENT 'FK ke users (akun login siswa)',
  `status`         ENUM('aktif','nonaktif','lulus','pindah') NOT NULL DEFAULT 'aktif',
  `created_at`     TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`     TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_nis`        (`nis`),
  UNIQUE KEY `uq_nisn`       (`nisn`),
  UNIQUE KEY `uq_siswa_user` (`user_id`),
  KEY `idx_kelas_id`        (`kelas_id`),
  CONSTRAINT `fk_siswa_kelas`
    FOREIGN KEY (`kelas_id`) REFERENCES `kelas`(`id`)
    ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_siswa_user`
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABEL 6: guru_mapel (Junction Table)
-- Relasi many-to-many: guru mengajar banyak mapel
-- ============================================================
CREATE TABLE `guru_mapel` (
  `id`        INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `guru_id`   INT UNSIGNED NOT NULL,
  `mapel_id`  INT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_guru_mapel` (`guru_id`, `mapel_id`),
  CONSTRAINT `fk_gm_guru`
    FOREIGN KEY (`guru_id`) REFERENCES `guru`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_gm_mapel`
    FOREIGN KEY (`mapel_id`) REFERENCES `mapel`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABEL 7: jadwal
-- Jadwal pelajaran per kelas
-- ============================================================
CREATE TABLE `jadwal` (
  `id`          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `kelas_id`    INT UNSIGNED  NOT NULL,
  `mapel_id`    INT UNSIGNED  NOT NULL,
  `guru_id`     INT UNSIGNED  NOT NULL,
  `hari`        ENUM('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') NOT NULL,
  `jam_ke`      TINYINT       NOT NULL COMMENT 'Jam pelajaran ke-1 s/d ke-10',
  `jam_mulai`   TIME          NOT NULL,
  `jam_selesai` TIME          NOT NULL,
  `created_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_jadwal_kelas` (`kelas_id`),
  CONSTRAINT `fk_jadwal_kelas`
    FOREIGN KEY (`kelas_id`) REFERENCES `kelas`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_jadwal_mapel`
    FOREIGN KEY (`mapel_id`) REFERENCES `mapel`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_jadwal_guru`
    FOREIGN KEY (`guru_id`) REFERENCES `guru`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABEL 8: absensi (Tabel Utama)
-- Rekap kehadiran siswa per mapel per hari
-- ============================================================
CREATE TABLE `absensi` (
  `id`          INT UNSIGNED   NOT NULL AUTO_INCREMENT,
  `siswa_id`    INT UNSIGNED   NOT NULL,
  `kelas_id`    INT UNSIGNED   NOT NULL,
  `mapel_id`    INT UNSIGNED   DEFAULT NULL,
  `guru_id`     INT UNSIGNED   DEFAULT NULL,
  `tanggal`     DATE           NOT NULL,
  `jam_ke`      TINYINT        DEFAULT NULL COMMENT 'Jam pelajaran ke berapa',
  `status`      ENUM('H','S','I','A') NOT NULL
                  COMMENT 'H=Hadir, S=Sakit, I=Izin, A=Alpa/Alpha',
  `keterangan`  TEXT           DEFAULT NULL,
  `created_by`  INT UNSIGNED   NOT NULL COMMENT 'user_id guru yang input',
  `created_at`  TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_absensi` (`siswa_id`, `kelas_id`, `mapel_id`, `tanggal`, `jam_ke`)
    COMMENT 'Cegah duplikasi absensi pada satu pelajaran di hari yang sama',
  KEY `idx_absensi_tanggal`   (`tanggal`),
  KEY `idx_absensi_siswa`     (`siswa_id`),
  KEY `idx_absensi_kelas`     (`kelas_id`),
  CONSTRAINT `fk_absensi_siswa`
    FOREIGN KEY (`siswa_id`) REFERENCES `siswa`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_absensi_kelas`
    FOREIGN KEY (`kelas_id`) REFERENCES `kelas`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_absensi_mapel`
    FOREIGN KEY (`mapel_id`) REFERENCES `mapel`(`id`)
    ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_absensi_guru`
    FOREIGN KEY (`guru_id`) REFERENCES `guru`(`id`)
    ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_absensi_created_by`
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- DATA AWAL (SEEDER)
-- ============================================================

-- ------------------------------------------------------------
-- Users: Admin default
-- Password: admin123  →  Di-hash dengan PHP password_hash()
-- Hash di bawah ini valid untuk: password_hash('admin123', PASSWORD_BCRYPT)
-- GANTI password setelah pertama kali login!
-- ------------------------------------------------------------
INSERT INTO `users` (`nama`, `username`, `email`, `password`, `role`, `is_active`) VALUES
('Administrator',  'admin',       'admin@sekolah.sch.id',       '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin',  1),
('Budi Santoso',   'guru.budi',   'budi@sekolah.sch.id',         '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guru',   1),
('Siti Rahayu',    'guru.siti',   'siti@sekolah.sch.id',         '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guru',   1),
('Andi Pratama',   'siswa.andi',  'andi@siswa.sekolah.sch.id',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa',  1),
('Dewi Lestari',   'siswa.dewi',  'dewi@siswa.sekolah.sch.id',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa',  1),
('Rizky Firmansyah','siswa.rizky','rizky@siswa.sekolah.sch.id',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa',  1);

-- Catatan: hash di atas adalah bcrypt dari string 'password' (Laravel default dummy).
-- Untuk production, generate ulang hash dengan:
-- echo password_hash('admin123', PASSWORD_BCRYPT);

-- ------------------------------------------------------------
-- Mata Pelajaran
-- ------------------------------------------------------------
INSERT INTO `mapel` (`kode_mapel`, `nama_mapel`, `deskripsi`) VALUES
('MTK',    'Matematika',                'Ilmu pasti dan logika'),
('B.IND',  'Bahasa Indonesia',          'Bahasa dan sastra Indonesia'),
('B.ING',  'Bahasa Inggris',            'Bahasa internasional'),
('FIS',    'Fisika',                    'Ilmu alam - fisika'),
('KIM',    'Kimia',                     'Ilmu alam - kimia'),
('BIO',    'Biologi',                   'Ilmu makhluk hidup'),
('SEJ',    'Sejarah',                   'Sejarah Indonesia dan dunia'),
('GEO',    'Geografi',                  'Ilmu kebumian dan geografi'),
('EKO',    'Ekonomi',                   'Ilmu ekonomi dan akuntansi'),
('PKN',    'Pendidikan Kewarganegaraan','Civic education'),
('PJOK',   'PJOK',                      'Pendidikan Jasmani, Olahraga & Kesehatan'),
('SBD',    'Seni Budaya',               'Seni dan budaya daerah'),
('TIK',    'Informatika',               'Teknologi informasi dan komunikasi');

-- ------------------------------------------------------------
-- Guru
-- ------------------------------------------------------------
INSERT INTO `guru` (`nip`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `no_telp`, `status`, `user_id`) VALUES
('198501012010011001', 'Budi Santoso',    'L', 'Bandung',   '1985-01-01', 'Jl. Merdeka No.10, Bandung',     '081234567890', 'aktif', 2),
('199002202015012001', 'Siti Rahayu',     'P', 'Surabaya',  '1990-02-20', 'Jl. Sudirman No.5, Surabaya',    '081298765432', 'aktif', 3),
('198803152012011002', 'Agus Salim',      'L', 'Yogyakarta','1988-03-15', 'Jl. Malioboro No.1, Yogyakarta', '082112345678', 'aktif', NULL),
('199112102018012003', 'Rina Wulandari',  'P', 'Semarang',  '1991-12-10', 'Jl. Pandanaran No.3, Semarang',  '085678901234', 'aktif', NULL);

-- ------------------------------------------------------------
-- Kelas
-- ------------------------------------------------------------
INSERT INTO `kelas` (`nama_kelas`, `tingkat`, `jurusan`, `tahun_ajaran`, `wali_kelas_id`) VALUES
('X IPA 1',   10, 'IPA',  '2025/2026', 1),
('X IPA 2',   10, 'IPA',  '2025/2026', 2),
('X IPS 1',   10, 'IPS',  '2025/2026', 3),
('XI IPA 1',  11, 'IPA',  '2025/2026', 4),
('XI IPS 1',  11, 'IPS',  '2025/2026', 1),
('XII IPA 1', 12, 'IPA',  '2025/2026', 2);

-- ------------------------------------------------------------
-- Siswa
-- ------------------------------------------------------------
INSERT INTO `siswa` (`nis`, `nisn`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `no_telp`, `kelas_id`, `user_id`, `status`) VALUES
('2024001', '0012345678', 'Andi Pratama',    'L', 'Jakarta',   '2008-05-10', 'Jl. Kenangan No.1',   '085600000001', 1, 4, 'aktif'),
('2024002', '0012345679', 'Dewi Lestari',    'P', 'Bekasi',    '2008-07-22', 'Jl. Mawar No.4',      '085600000002', 1, 5, 'aktif'),
('2024003', '0012345680', 'Rizky Firmansyah','L', 'Bogor',     '2008-03-15', 'Jl. Anggrek No.7',    '085600000003', 1, 6, 'aktif'),
('2024004', '0012345681', 'Nurul Hasanah',   'P', 'Depok',     '2008-11-30', 'Jl. Melati No.2',     '085600000004', 1, NULL, 'aktif'),
('2024005', '0012345682', 'Fajar Ramadhan',  'L', 'Bandung',   '2008-08-01', 'Jl. Cendana No.3',    '085600000005', 2, NULL, 'aktif'),
('2024006', '0012345683', 'Ayu Puspita',     'P', 'Surabaya',  '2009-01-17', 'Jl. Flamboyan No.9',  '085600000006', 2, NULL, 'aktif'),
('2023001', '0011234567', 'Reza Maulana',    'L', 'Medan',     '2007-06-25', 'Jl. Dago No.15',      '085600000007', 4, NULL, 'aktif'),
('2023002', '0011234568', 'Fika Amelia',     'P', 'Makassar',  '2007-09-14', 'Jl. Pelangi No.6',    '085600000008', 4, NULL, 'aktif');

-- ------------------------------------------------------------
-- Guru Mapel (Assign mata pelajaran ke guru)
-- ------------------------------------------------------------
INSERT INTO `guru_mapel` (`guru_id`, `mapel_id`) VALUES
(1, 1),  -- Budi Santoso → Matematika
(1, 4),  -- Budi Santoso → Fisika
(2, 2),  -- Siti Rahayu  → Bahasa Indonesia
(2, 3),  -- Siti Rahayu  → Bahasa Inggris
(3, 9),  -- Agus Salim   → Ekonomi
(3, 10), -- Agus Salim   → PKN
(4, 5),  -- Rina Wulandari → Kimia
(4, 6);  -- Rina Wulandari → Biologi

-- ------------------------------------------------------------
-- Jadwal Pelajaran (Contoh kelas X IPA 1)
-- ------------------------------------------------------------
INSERT INTO `jadwal` (`kelas_id`, `mapel_id`, `guru_id`, `hari`, `jam_ke`, `jam_mulai`, `jam_selesai`) VALUES
(1, 1, 1, 'Senin',   1, '07:00', '07:45'),
(1, 1, 1, 'Senin',   2, '07:45', '08:30'),
(1, 2, 2, 'Senin',   3, '08:30', '09:15'),
(1, 2, 2, 'Senin',   4, '09:15', '10:00'),
(1, 4, 1, 'Selasa',  1, '07:00', '07:45'),
(1, 4, 1, 'Selasa',  2, '07:45', '08:30'),
(1, 3, 2, 'Rabu',    1, '07:00', '07:45'),
(1, 3, 2, 'Rabu',    2, '07:45', '08:30'),
(1, 5, 4, 'Kamis',   1, '07:00', '07:45'),
(1, 6, 4, 'Jumat',   1, '07:00', '07:45');

-- ------------------------------------------------------------
-- Absensi (Data contoh beberapa hari)
-- ------------------------------------------------------------
INSERT INTO `absensi` (`siswa_id`, `kelas_id`, `mapel_id`, `guru_id`, `tanggal`, `jam_ke`, `status`, `keterangan`, `created_by`) VALUES
-- Senin 2026-05-11 | Mapel MTK (jam 1-2), B.IND (jam 3-4)
(1, 1, 1, 1, '2026-05-11', 1, 'H', NULL, 2),
(2, 1, 1, 1, '2026-05-11', 1, 'H', NULL, 2),
(3, 1, 1, 1, '2026-05-11', 1, 'S', 'Demam', 2),
(4, 1, 1, 1, '2026-05-11', 1, 'H', NULL, 2),
(1, 1, 2, 2, '2026-05-11', 3, 'H', NULL, 3),
(2, 1, 2, 2, '2026-05-11', 3, 'I', 'Keperluan keluarga', 3),
(3, 1, 2, 2, '2026-05-11', 3, 'S', 'Demam', 3),
(4, 1, 2, 2, '2026-05-11', 3, 'H', NULL, 3),
-- Selasa 2026-05-12 | Mapel FIS (jam 1-2)
(1, 1, 4, 1, '2026-05-12', 1, 'H', NULL, 2),
(2, 1, 4, 1, '2026-05-12', 1, 'H', NULL, 2),
(3, 1, 4, 1, '2026-05-12', 1, 'H', NULL, 2),
(4, 1, 4, 1, '2026-05-12', 1, 'A', NULL, 2),
-- Rabu 2026-05-13 | Mapel B.ING (jam 1-2)
(1, 1, 3, 2, '2026-05-13', 1, 'H', NULL, 3),
(2, 1, 3, 2, '2026-05-13', 1, 'H', NULL, 3),
(3, 1, 3, 2, '2026-05-13', 1, 'H', NULL, 3),
(4, 1, 3, 2, '2026-05-13', 1, 'H', NULL, 3);

-- ============================================================
-- VIEWS (Opsional - untuk kemudahan query laporan)
-- ============================================================

-- View: Rekap absensi per siswa per bulan
CREATE OR REPLACE VIEW `v_rekap_absensi` AS
SELECT
  s.id           AS siswa_id,
  s.nis,
  s.nama         AS nama_siswa,
  k.nama_kelas,
  MONTH(a.tanggal) AS bulan,
  YEAR(a.tanggal)  AS tahun,
  SUM(CASE WHEN a.status = 'H' THEN 1 ELSE 0 END) AS hadir,
  SUM(CASE WHEN a.status = 'S' THEN 1 ELSE 0 END) AS sakit,
  SUM(CASE WHEN a.status = 'I' THEN 1 ELSE 0 END) AS izin,
  SUM(CASE WHEN a.status = 'A' THEN 1 ELSE 0 END) AS alpa,
  COUNT(a.id)                                       AS total_pertemuan,
  ROUND(
    SUM(CASE WHEN a.status = 'H' THEN 1 ELSE 0 END) / COUNT(a.id) * 100, 2
  ) AS persen_hadir
FROM `absensi` a
JOIN `siswa` s ON a.siswa_id = s.id
JOIN `kelas` k ON a.kelas_id = k.id
GROUP BY s.id, MONTH(a.tanggal), YEAR(a.tanggal);

-- View: Detail absensi harian per kelas
CREATE OR REPLACE VIEW `v_absensi_harian` AS
SELECT
  a.id,
  a.tanggal,
  a.jam_ke,
  a.status,
  a.keterangan,
  s.nis,
  s.nama         AS nama_siswa,
  s.jenis_kelamin,
  k.nama_kelas,
  m.nama_mapel,
  g.nama         AS nama_guru,
  u.nama         AS input_oleh
FROM `absensi` a
JOIN `siswa`   s ON a.siswa_id   = s.id
JOIN `kelas`   k ON a.kelas_id   = k.id
LEFT JOIN `mapel`  m ON a.mapel_id   = m.id
LEFT JOIN `guru`   g ON a.guru_id    = g.id
LEFT JOIN `users`  u ON a.created_by = u.id
ORDER BY a.tanggal DESC, k.nama_kelas, a.jam_ke, s.nama;

COMMIT;

-- ============================================================
-- INFORMASI AKUN DEFAULT
-- ============================================================
-- +------------------+---------------+-------------+
-- | Nama             | Username      | Password    |
-- +------------------+---------------+-------------+
-- | Administrator    | admin         | password    |
-- | Budi Santoso     | guru.budi     | password    |
-- | Siti Rahayu      | guru.siti     | password    |
-- | Andi Pratama     | siswa.andi    | password    |
-- | Dewi Lestari     | siswa.dewi    | password    |
-- | Rizky Firmansyah | siswa.rizky   | password    |
-- +------------------+---------------+-------------+
-- !! WAJIB ganti password setelah import !!
-- ============================================================
