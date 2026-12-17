<?php
session_start();
require_once "koneksi.php";
require_once "layout_admin.php";

$editId = null;
if (isset($_GET['id'])) {
    $rawId = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    if ($rawId === false || $rawId <= 0) {
        $_SESSION['alert'] = [
            'icon' => 'error',
            'title' => 'ID Tidak Valid',
            'text' => 'Parameter ID produk tidak valid.'
        ];
        header("Location: produk.php");
        exit;
    }
    $editId = $rawId;
}

$isEdit = ($editId !== null);
$errors = [];
$values = [
    'nama_produk' => '',
    'harga' => '',
    'stok' => '',
];

if ($isEdit) {
    $stmt = $conn->prepare("SELECT id_produk, nama_produk, harga, stok FROM produk WHERE id_produk = ?");
    $stmt->bind_param("i", $editId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$row) {
        $_SESSION['alert'] = [
            'icon' => 'error',
            'title' => 'Data Tidak Ditemukan',
            'text' => 'Data produk dengan ID tersebut tidak ditemukan.'
        ];
        header("Location: produk.php");
        exit;
    }

    $values['nama_produk'] = $row['nama_produk'];
    $values['harga'] = number_format((int)$row['harga'], 0, ',', '.');
    $values['stok'] = (string)$row['stok'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['nama_produk'] = trim($_POST['nama_produk'] ?? '');
    $values['harga'] = trim($_POST['harga'] ?? '');
    $values['stok'] = trim($_POST['stok'] ?? '');

    $hargaDigits = preg_replace('/\D+/', '', $values['harga']);
    $harga = $hargaDigits === '' ? null : (int)$hargaDigits;
    $stok = null;

    if ($values['nama_produk'] === '') {
        $errors[] = 'Nama produk wajib diisi.';
    }

    if ($hargaDigits === '') {
        $errors[] = 'Harga wajib diisi dengan angka.';
    }

    if ($values['stok'] === '') {
        $errors[] = 'Stok wajib diisi.';
    } elseif (!ctype_digit($values['stok'])) {
        $errors[] = 'Stok harus berupa angka bulat (0 atau lebih).';
    } else {
        $stok = (int)$values['stok'];
    }

    if (empty($errors)) {
        try {
            if ($isEdit) {
                $stmt = $conn->prepare("UPDATE produk SET nama_produk = ?, harga = ?, stok = ? WHERE id_produk = ?");
                $stmt->bind_param("siii", $values['nama_produk'], $harga, $stok, $editId);
            } else {
                $stmt = $conn->prepare("INSERT INTO produk (nama_produk, harga, stok) VALUES (?, ?, ?)");
                $stmt->bind_param("sii", $values['nama_produk'], $harga, $stok);
            }

            $stmt->execute();
            $stmt->close();

            $_SESSION['alert'] = [
                'icon' => 'success',
                'title' => $isEdit ? 'Berhasil Diperbarui!' : 'Berhasil Ditambahkan!',
                'text' => $isEdit
                    ? 'Data produk berhasil diperbarui.'
                    : 'Data produk baru berhasil ditambahkan.'
            ];
            header("Location: produk.php");
            exit;
        } catch (mysqli_sql_exception $e) {
            $errors[] = 'Gagal menyimpan data produk. Silakan coba lagi.';
        }
    }
}

$formAction = 'form_produk.php' . ($isEdit ? '?id=' . $editId : '');

renderAdminStart(
    $isEdit ? 'Edit Produk' : 'Tambah Produk',
    'produk',
    $isEdit ? 'Perbarui data produk pada tabel produk' : 'Tambahkan data produk baru'
);
?>

<section class="simaset-panel">
    <div class="p-3 p-md-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-success bg-opacity-10 text-success p-2 rounded-3">
                <i class="bi <?= $isEdit ? 'bi-pencil-square' : 'bi-box-seam-fill' ?> fs-6"></i>
            </span>
            <div>
                <h2 class="h6 fw-bold mb-0"><?= $isEdit ? 'Edit Produk' : 'Tambah Produk' ?></h2>
                <small class="text-muted">Tabel <code>produk</code></small>
            </div>
        </div>
        <a href="produk.php" class="btn btn-outline-secondary btn-sm px-3 py-2 text-nowrap">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <div class="p-3 p-md-4">
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger" role="alert">
                <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i>Periksa kembali input Anda:</div>
                <ul class="mb-0 ps-3">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= htmlspecialchars($formAction) ?>" class="row g-3">
            <div class="col-12">
                <label for="nama_produk" class="form-label fw-semibold">Nama Produk</label>
                <input type="text" class="form-control" id="nama_produk" name="nama_produk"
                    value="<?= htmlspecialchars($values['nama_produk']) ?>"
                    placeholder="Masukkan nama produk" maxlength="150" required>
            </div>

            <div class="col-12 col-md-6">
                <label for="harga" class="form-label fw-semibold">Harga</label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="text" class="form-control" id="harga" name="harga"
                        value="<?= htmlspecialchars($values['harga']) ?>"
                        placeholder="0" inputmode="numeric" autocomplete="off" required>
                </div>
                <div class="form-text">Gunakan pemisah ribuan titik (.), contoh: 1.250.000</div>
            </div>

            <div class="col-12 col-md-6">
                <label for="stok" class="form-label fw-semibold">Stok</label>
                <input type="number" class="form-control" id="stok" name="stok"
                    value="<?= htmlspecialchars($values['stok']) ?>"
                    placeholder="0" min="0" step="1" required>
            </div>

            <div class="col-12 d-flex flex-wrap gap-2 pt-2">
                <button type="submit" class="btn btn-success px-3">
                    <i class="bi bi-save me-1"></i><?= $isEdit ? 'Simpan Perubahan' : 'Simpan' ?>
                </button>
                <a href="produk.php" class="btn btn-outline-secondary px-3">Batal</a>
            </div>
        </form>
    </div>
</section>

<script>
    (function () {
        const hargaInput = document.getElementById('harga');
        if (!hargaInput) {
            return;
        }

        function formatRibuan(value) {
            const digits = value.replace(/\D/g, '');
            if (!digits) {
                return '';
            }
            return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        hargaInput.addEventListener('input', function () {
            const digitsBefore = this.value.slice(0, this.selectionStart).replace(/\D/g, '').length;
            this.value = formatRibuan(this.value);

            let pos = 0;
            let count = 0;
            while (pos < this.value.length && count < digitsBefore) {
                if (/\d/.test(this.value[pos])) {
                    count++;
                }
                pos++;
            }
            this.setSelectionRange(pos, pos);
        });
    })();
</script>

<?php
renderAdminEnd();
