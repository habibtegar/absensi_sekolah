<?php
/**
 * File: views/users/index.php
 */
?>
<?php
$pageTitle = 'Manajemen Pengguna';
require_once VIEW_PATH . 'layouts/header.php';
?>
<body>
    <div class="overlay" id="overlay"></div>

    <?php require_once VIEW_PATH . 'layouts/sidebar.php'; ?>
    <?php 
    $breadcrumb = [['label' => 'Pengguna']];
    require_once VIEW_PATH . 'layouts/navbar.php'; 
    ?>

    <div class="main" id="main">
        <div class="page">
            <div class="ph mb-4">
                <h1>Manajemen Pengguna</h1>
                <p>Kelola hak akses dan status akun pengguna sistem</p>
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
                    <h2 class="m-0"><i class="bi bi-people-fill me-2"></i>Daftar Akun</h2>
                </div>
                <div class="card-bd p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3">Nama Pengguna</th>
                                    <th class="py-3">Username / Email</th>
                                    <th class="py-3 text-center">Role</th>
                                    <th class="py-3 text-center">Status</th>
                                    <th class="py-3">Login Terakhir</th>
                                    <th class="pe-4 py-3 text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $u): ?>
                                <tr>
                                    <td class="ps-4 fw-bold"><?= htmlspecialchars($u['nama']) ?></td>
                                    <td>
                                        <div class="small fw-bold">@<?= htmlspecialchars($u['username']) ?></div>
                                        <div class="small text-muted"><?= htmlspecialchars($u['email']) ?></div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark border"><?= strtoupper($u['role']) ?></span>
                                    </td>
                                    <td class="text-center">
                                        <form action="<?= BASE_URL ?>/users/toggle" method="POST" class="d-inline">
                                            <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                            <input type="hidden" name="status" value="<?= $u['is_active'] ? 0 : 1 ?>">
                                            <button type="submit" class="btn btn-sm <?= $u['is_active'] ? 'btn-success' : 'btn-danger' ?> rounded-pill" style="font-size: 0.7rem; min-width: 60px;">
                                                <?= $u['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                                            </button>
                                        </form>
                                    </td>
                                    <td class="small text-muted"><?= $u['last_login'] ?: 'Belum pernah' ?></td>
                                    <td class="pe-4 text-end">
                                        <?php if ($u['id'] !== $_SESSION['user_id']): ?>
                                        <button class="btn btn-sm btn-outline-danger" onclick="confirmDelete(<?= $u['id'] ?>, '<?= $u['username'] ?>')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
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
                    <h5 class="mb-2">Hapus Akun?</h5>
                    <p class="text-muted small mb-4">Hapus akun <strong id="delName"></strong>?</p>
                    <form action="<?= BASE_URL ?>/users/hapus" method="POST">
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
