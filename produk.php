<?php
session_start();
require_once "koneksi.php";
require_once "layout_admin.php";

$sql_produk = "SELECT id_produk, nama_produk, harga, stok FROM produk ORDER BY id_produk ASC";
$res_produk = $conn->query($sql_produk);
$data_produk = $res_produk ? $res_produk->fetch_all(MYSQLI_ASSOC) : [];

$alert = $_SESSION['alert'] ?? null;
unset($_SESSION['alert']);

renderAdminStart(
    'Manajemen Data Produk',
    'produk',
    'Kelola daftar produk, harga Rupiah, dan stok'
);
?>

<section class="simaset-panel">
    <div class="p-3 p-md-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-success bg-opacity-10 text-success p-2 rounded-3">
                <i class="bi bi-box-seam-fill fs-6"></i>
            </span>
            <div>
                <h2 class="h6 fw-bold mb-0">Data Produk</h2>
                <small class="text-muted">Daftar data pada tabel <code>produk</code></small>
            </div>
        </div>
        <a href="form_produk.php" class="btn btn-success btn-sm px-3 py-2 text-nowrap">
            <i class="bi bi-plus-lg me-1"></i>Tambah Produk
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="text-nowrap" style="width: 60px;">No</th>
                    <th class="text-nowrap" style="width: 90px;">ID</th>
                    <th class="text-nowrap">Nama Produk</th>
                    <th class="text-nowrap">Harga</th>
                    <th class="text-nowrap">Stok</th>
                    <th class="text-nowrap text-end" style="width: 175px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($data_produk) > 0): ?>
                    <?php $no = 1; ?>
                    <?php foreach ($data_produk as $row): ?>
                        <tr>
                            <td class="text-muted"><?= $no++ ?></td>
                            <td class="fw-semibold text-muted">#<?= (int)$row['id_produk'] ?></td>
                            <td>
                                <div class="text-ellipsis-cell fw-medium" title="<?= htmlspecialchars($row['nama_produk']) ?>">
                                    <?= htmlspecialchars($row['nama_produk']) ?>
                                </div>
                            </td>
                            <td class="text-nowrap fw-semibold">Rp<?= number_format((int)$row['harga'], 0, ',', '.') ?></td>
                            <td class="text-nowrap">
                                <span class="badge rounded-pill <?= (int)$row['stok'] > 0 ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' ?> px-2.5 py-1.5">
                                    <?= (int)$row['stok'] ?> unit
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="d-inline-flex gap-1">
                                    <a href="form_produk.php?id=<?= (int)$row['id_produk'] ?>" class="btn btn-warning btn-sm text-dark">
                                        <i class="bi bi-pencil-square me-1"></i>Edit
                                    </a>
                                    <button type="button" class="btn btn-danger btn-sm btn-hapus"
                                        data-url="proses_hapus.php?table=produk&id=<?= (int)$row['id_produk'] ?>"
                                        data-nama="<?= htmlspecialchars($row['nama_produk'], ENT_QUOTES) ?>">
                                        <i class="bi bi-trash3 me-1"></i>Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4 bg-body-tertiary">Tidak ada data...</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php
renderAdminEnd($alert);
