<?php
/**
 * File: views/siswa/index.php
 */
$user = AuthController::user();
?>
<?php 
$pageTitle = 'Data Siswa';
require_once VIEW_PATH . 'layouts/header.php'; 
?>
<body>
    <div class="overlay" id="overlay"></div>
<body>
    <div class="overlay" id="overlay"></div>

    <?php require_once VIEW_PATH . 'layouts/sidebar.php'; ?>
    <?php 
    $breadcrumb = [['label' => 'Siswa']];
    require_once VIEW_PATH . 'layouts/navbar.php'; 
    ?>

    <div class="main" id="main">
        <div class="page">
            <div class="ph mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1>Data Siswa</h1>
                        <p>Kelola data seluruh siswa di sekolah</p>
                    </div>
                    <?php if ($user['role'] === 'admin'): ?>
                    <a href="<?= BASE_URL ?>/siswa/tambah" class="btn btn-primary d-flex align-items-center gap-2">
                        <i class="bi bi-plus-lg"></i> Tambah Siswa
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
                    <h2 class="m-0"><i class="bi bi-people-fill me-2"></i>Daftar Siswa</h2>
                            <form action="<?= BASE_URL ?>/siswa" method="GET" class="d-flex gap-2">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                            <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Cari No/Nama..." value="<?= htmlspecialchars($search ?? '') ?>">
                        </div>
                        <button type="submit" class="btn btn-sm btn-outline-primary">Cari</button>
                    </form>
                </div>
                <div class="card-bd p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3" style="width: 50px;">Foto</th>
                                    <th class="py-3">No. Absen</th>
                                    <th class="py-3">Nama Lengkap</th>
                                    <th class="py-3 text-center">JK</th>
                                    <th class="py-3 text-center">Status</th>
                                    <?php if ($user['role'] === 'admin'): ?>
                                    <th class="pe-4 py-3 text-end" style="width: 150px;">Aksi</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($siswa)): ?>
                                <tr>
                                    <td colspan="<?= $user['role'] === 'admin' ? 6 : 5 ?>" class="text-center py-5 text-muted">Belum ada data siswa.</td>
                                </tr>
                                <?php else: foreach ($siswa as $s): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="rounded-circle overflow-hidden bg-light border d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                            <?php if ($s['foto']): ?>
                                                <img src="<?= BASE_URL ?>/public/uploads/siswa/<?= $s['foto'] ?>" class="w-100 h-100 object-fit-cover" alt="">
                                            <?php else: ?>
                                                <i class="bi bi-person text-secondary"></i>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-bold fs-6 text-primary"><?= $s['nis'] ?></div>
                                    </td>
                                    <td><?= htmlspecialchars($s['nama']) ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark border"><?= $s['jenis_kelamin'] ?></span>
                                    </td>
                                    <td class="text-center">
                                        <?php 
                                        $sCls = [
                                            'aktif'    => 'bg-success-subtle text-success border-success-subtle',
                                            'nonaktif' => 'bg-danger-subtle text-danger border-danger-subtle',
                                            'lulus'    => 'bg-info-subtle text-info border-info-subtle',
                                            'pindah'   => 'bg-warning-subtle text-warning border-warning-subtle'
                                        ];
                                        $cls = $sCls[$s['status']] ?? 'bg-secondary-subtle';
                                        ?>
                                        <span class="badge <?= $cls ?> border rounded-pill px-2">
                                            <?= ucfirst($s['status']) ?>
                                        </span>
                                    </td>
                                    <?php if ($user['role'] === 'admin'): ?>
                                    <td class="pe-4 text-end">
                                        <div class="btn-group btn-group-sm">
                                            <a href="<?= BASE_URL ?>/siswa/edit?id=<?= $s['id'] ?>" class="btn btn-outline-secondary" title="Edit">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger" title="Hapus" 
                                                    onclick="confirmDelete(<?= $s['id'] ?>, '<?= addslashes($s['nama']) ?>')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <?php endif; ?>
                                </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 py-3 text-muted" style="font-size: 0.8rem;">
                    Menampilkan <?= count($siswa) ?> data siswa.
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
                    <h5 class="mb-2">Hapus Data?</h5>
                    <p class="text-muted small mb-4">Apakah Anda yakin ingin menghapus data <strong id="delName"></strong>? Tindakan ini tidak bisa dibatalkan.</p>
                    <form action="<?= BASE_URL ?>/siswa/hapus" method="POST">
                        <input type="hidden" name="id" id="delId">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-danger">Ya, Hapus Data</button>
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(id, name) {
            document.getElementById('delId').value = id;
            document.getElementById('delName').textContent = name;
            new bootstrap.Modal(document.getElementById('modalDelete')).show();
        }
    </script>
    <?php require_once VIEW_PATH . 'layouts/footer.php'; ?>
