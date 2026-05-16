<?php
/**
 * File: views/guru/index.php
 */
$user = AuthController::user();
?>
<?php
$pageTitle = 'Data Guru';
require_once VIEW_PATH . 'layouts/header.php';
?>
<body>
    <div class="overlay" id="overlay"></div>

    <?php require_once VIEW_PATH . 'layouts/sidebar.php'; ?>
    <?php 
    $breadcrumb = [['label' => 'Guru']];
    require_once VIEW_PATH . 'layouts/navbar.php'; 
    ?>

    <div class="main" id="main">
        <div class="page">
            <div class="ph mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1>Data Guru</h1>
                        <p>Kelola data tenaga pengajar</p>
                    </div>
                    <?php if ($user['role'] === 'admin'): ?>
                    <a href="<?= BASE_URL ?>/guru/tambah" class="btn btn-primary d-flex align-items-center gap-2">
                        <i class="bi bi-plus-lg"></i> Tambah Guru
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Flash Message -->
            <?php if (isset($_SESSION['flash_message'])): ?>
                <div class="alert alert-<?= $_SESSION['flash_message']['type'] ?> alert-dismissible fade show mb-4" role="alert">
                    <?= $_SESSION['flash_message']['text'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['flash_message']); ?>
            <?php endif; ?>

            <div class="card">
                <div class="card-hd">
                    <h2 class="m-0"><i class="bi bi-person-badge-fill me-2"></i>Daftar Guru</h2>
                    <form action="<?= BASE_URL ?>/guru" method="GET" class="d-flex gap-2">
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari NIP/Nama..." value="<?= htmlspecialchars($search ?? '') ?>">
                        <button type="submit" class="btn btn-sm btn-outline-primary">Cari</button>
                    </form>
                </div>
                <div class="card-bd p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3" style="width: 50px;">Foto</th>
                                    <th class="py-3">NIP</th>
                                    <th class="py-3">Nama Guru</th>
                                    <th class="py-3">Username</th>
                                    <th class="py-3 text-center">JK</th>
                                    <th class="py-3 text-center">Status</th>
                                    <?php if ($user['role'] === 'admin'): ?>
                                    <th class="pe-4 py-3 text-end" style="width: 120px;">Aksi</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($guru)): ?>
                                <tr><td colspan="<?= $user['role'] === 'admin' ? 7 : 6 ?>" class="text-center py-5 text-muted">Belum ada data guru.</td></tr>
                                <?php else: foreach ($guru as $g): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="rounded-circle overflow-hidden bg-light border d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                            <?php if ($g['foto']): ?>
                                                <img src="<?= BASE_URL ?>/public/uploads/guru/<?= $g['foto'] ?>" class="w-100 h-100 object-fit-cover" alt="">
                                            <?php else: ?>
                                                <i class="bi bi-person text-secondary"></i>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td><span class="fw-bold"><?= $g['nip'] ?: '-' ?></span></td>
                                    <td><?= htmlspecialchars($g['nama']) ?></td>
                                    <td><span class="badge bg-light text-dark border"><i class="bi bi-person-fill me-1"></i><?= htmlspecialchars($g['username'] ?? 'Belum ada') ?></span></td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark border"><?= $g['jenis_kelamin'] ?></span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge <?= $g['status'] == 'aktif' ? 'bg-success-subtle text-success border-success-subtle' : 'bg-danger-subtle text-danger border-danger-subtle' ?> border rounded-pill px-2">
                                            <?= ucfirst($g['status']) ?>
                                        </span>
                                    </td>
                                    <?php if ($user['role'] === 'admin'): ?>
                                    <td class="pe-4 text-end">
                                        <div class="btn-group btn-group-sm">
                                            <a href="<?= BASE_URL ?>/guru/edit?id=<?= $g['id'] ?>" class="btn btn-outline-secondary"><i class="bi bi-pencil-square"></i></a>
                                            <button type="button" class="btn btn-outline-danger" onclick="confirmDelete(<?= $g['id'] ?>, '<?= addslashes($g['nama']) ?>')"><i class="bi bi-trash"></i></button>
                                        </div>
                                    </td>
                                    <?php endif; ?>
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
                    <h5 class="mb-2">Hapus Guru?</h5>
                    <p class="text-muted small mb-4">Hapus data <strong id="delName"></strong>?</p>
                    <form action="<?= BASE_URL ?>/guru/hapus" method="POST">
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
