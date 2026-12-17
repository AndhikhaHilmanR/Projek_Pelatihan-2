<?php
session_start();
require_once "koneksi.php";
require_once "layout_admin.php";

$sql_pengguna = "SELECT id_pengguna, nama, email FROM pengguna ORDER BY id_pengguna ASC";
$res_pengguna = $conn->query($sql_pengguna);
$data_pengguna = $res_pengguna ? $res_pengguna->fetch_all(MYSQLI_ASSOC) : [];

$alert = $_SESSION['alert'] ?? null;
unset($_SESSION['alert']);

renderAdminStart(
    'Manajemen Data Pengguna',
    'pengguna',
    'Kelola daftar pengguna pada tabel pengguna'
);
?>

<section class="simaset-panel">
    <div class="p-3 p-md-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-primary bg-opacity-10 text-primary p-2 rounded-3">
                <i class="bi bi-people-fill fs-6"></i>
            </span>
            <div>
                <h2 class="h6 fw-bold mb-0">Data Pengguna</h2>
                <small class="text-muted">Daftar data pada tabel <code>pengguna</code></small>
            </div>
        </div>
        <a href="form_pengguna.php" class="btn btn-primary btn-sm px-3 py-2 text-nowrap">
            <i class="bi bi-plus-lg me-1"></i>Tambah Pengguna
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="text-nowrap" style="width: 60px;">No</th>
                    <th class="text-nowrap" style="width: 90px;">ID</th>
                    <th class="text-nowrap">Nama</th>
                    <th class="text-nowrap">Email</th>
                    <th class="text-nowrap text-end" style="width: 175px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($data_pengguna) > 0): ?>
                    <?php $no = 1; ?>
                    <?php foreach ($data_pengguna as $row): ?>
                        <tr>
                            <td class="text-muted"><?= $no++ ?></td>
                            <td class="fw-semibold text-muted">#<?= (int)$row['id_pengguna'] ?></td>
                            <td>
                                <div class="text-ellipsis-cell fw-medium" title="<?= htmlspecialchars($row['nama']) ?>">
                                    <?= htmlspecialchars($row['nama']) ?>
                                </div>
                            </td>
                            <td>
                                <div class="text-ellipsis-cell text-secondary" title="<?= htmlspecialchars($row['email']) ?>">
                                    <?= htmlspecialchars($row['email']) ?>
                                </div>
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="d-inline-flex gap-1">
                                    <a href="form_pengguna.php?id=<?= (int)$row['id_pengguna'] ?>" class="btn btn-warning btn-sm text-dark">
                                        <i class="bi bi-pencil-square me-1"></i>Edit
                                    </a>
                                    <button type="button" class="btn btn-danger btn-sm btn-hapus"
                                        data-url="proses_hapus.php?table=pengguna&id=<?= (int)$row['id_pengguna'] ?>"
                                        data-nama="<?= htmlspecialchars($row['nama'], ENT_QUOTES) ?>">
                                        <i class="bi bi-trash3 me-1"></i>Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4 bg-body-tertiary">Tidak ada data...</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php
renderAdminEnd($alert);
