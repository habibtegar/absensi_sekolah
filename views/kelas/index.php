<?php
/**
 * File: views/kelas/index.php
 */
?>
<?php
$pageTitle = 'Data Kelas';
require_once VIEW_PATH . 'layouts/header.php';
?>
<body>
    <div class="overlay" id="overlay"></div>

    <?php require_once VIEW_PATH . 'layouts/sidebar.php'; ?>
    <?php 
    $breadcrumb = [['label' => 'Kelas']];
    require_once VIEW_PATH . 'layouts/navbar.php'; 
    ?>

    <div class="main" id="main">
        <div class="page">
            <div class="ph mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1>Data Kelas</h1>
                        <p>Manajemen data rombel dan wali kelas</p>
                    </div>
                    <a href="<?= BASE_URL ?>/kelas/tambah" class="btn btn-primary d-flex align-items-center gap-2">
                        <i class="bi bi-plus-lg"></i> Tambah Kelas
                    </a>
                </div>
            </div>

            <?php if (isset($_SESSION['flash_message'])): ?>
                <div class="alert alert-<?= $_SESSION['flash_message']['type'] ?> alert-dismissible fade show mb-4" role="alert">
                    <?= $_SESSION['flash_message']['text'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['flash_message']); ?>
            <?php endif; ?>

            <div class="card">
                <div class="card-hd">
                    <h2 class="m-0"><i class="bi bi-door-open-fill me-2"></i>Daftar Kelas</h2>
                </div>
                <div class="card-bd p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3">Nama Kelas</th>
                                    <th class="py-3">Tingkat</th>
                                    <th class="py-3">Jurusan</th>
                                    <th class="py-3">Tahun Ajaran</th>
                                    <th class="py-3">Wali Kelas</th>
                                    <th class="pe-4 py-3 text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($kelas)): ?>
                                <tr><td colspan="6" class="text-center py-5 text-muted">Belum ada data kelas.</td></tr>
                                <?php else: foreach ($kelas as $k): ?>
                                <tr>
                                    <td class="ps-4 fw-bold text-primary"><?= htmlspecialchars($k['nama_kelas']) ?></td>
                                    <td>Kelas <?= $k['tingkat'] ?></td>
                                    <td><?= htmlspecialchars($k['jurusan'] ?: '-') ?></td>
                                    <td><?= htmlspecialchars($k['tahun_ajaran']) ?></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-person-badge text-muted"></i>
                                            <?= htmlspecialchars($k['nama_wali'] ?: 'Belum diatur') ?>
                                        </div>
                                    </td>
                                    <td class="pe-4 text-end">
                                        <div class="btn-group btn-group-sm">
                                            <a href="<?= BASE_URL ?>/kelas/edit?id=<?= $k['id'] ?>" class="btn btn-outline-secondary"><i class="bi bi-pencil-square"></i></a>
                                            <button type="button" class="btn btn-outline-danger" onclick="confirmDelete(<?= $k['id'] ?>, '<?= addslashes($k['nama_kelas']) ?>')"><i class="bi bi-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <?php require_once VIEW_PATH . 'layouts/footer.php'; ?>
    </div>

    <!-- Modal Delete -->
    <div class="modal fade" id="modalDelete" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow">
                <div class="modal-body p-4 text-center">
                    <div class="text-danger mb-3"><i class="bi bi-exclamation-octagon fs-1"></i></div>
                    <h5 class="mb-2">Hapus Kelas?</h5>
                    <p class="text-muted small mb-4">Hapus data kelas <strong id="delName"></strong>?</p>
                    <form action="<?= BASE_URL ?>/kelas/hapus" method="POST">
                        <input type="hidden" name="id" id="delId">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-danger">Hapus</button>
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= BASE_URL ?>/public/js/main.js"></script>
    <script>
        function confirmDelete(id, name) {
            document.getElementById('delId').value = id;
            document.getElementById('delName').textContent = name;
            new bootstrap.Modal(document.getElementById('modalDelete')).show();
        }
    </script>
