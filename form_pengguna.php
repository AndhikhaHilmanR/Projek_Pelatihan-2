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
            'text' => 'Parameter ID pengguna tidak valid.'
        ];
        header("Location: pengguna.php");
        exit;
    }
    $editId = $rawId;
}

$isEdit = ($editId !== null);
$errors = [];
$values = [
    'nama' => '',
    'email' => '',
];

if ($isEdit) {
    $stmt = $conn->prepare("SELECT id_pengguna, nama, email FROM pengguna WHERE id_pengguna = ?");
    $stmt->bind_param("i", $editId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$row) {
        $_SESSION['alert'] = [
            'icon' => 'error',
            'title' => 'Data Tidak Ditemukan',
            'text' => 'Data pengguna dengan ID tersebut tidak ditemukan.'
        ];
        header("Location: pengguna.php");
        exit;
    }

    $values['nama'] = $row['nama'];
    $values['email'] = $row['email'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['nama'] = trim($_POST['nama'] ?? '');
    $values['email'] = trim($_POST['email'] ?? '');

    if ($values['nama'] === '') {
        $errors[] = 'Nama wajib diisi.';
    }

    if ($values['email'] === '') {
        $errors[] = 'Email wajib diisi.';
    } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }

    if (empty($errors)) {
        try {
            if ($isEdit) {
                $stmt = $conn->prepare("UPDATE pengguna SET nama = ?, email = ? WHERE id_pengguna = ?");
                $stmt->bind_param("ssi", $values['nama'], $values['email'], $editId);
            } else {
                $stmt = $conn->prepare("INSERT INTO pengguna (nama, email) VALUES (?, ?)");
                $stmt->bind_param("ss", $values['nama'], $values['email']);
            }

            $stmt->execute();
            $stmt->close();

            $_SESSION['alert'] = [
                'icon' => 'success',
                'title' => $isEdit ? 'Berhasil Diperbarui!' : 'Berhasil Ditambahkan!',
                'text' => $isEdit
                    ? 'Data pengguna berhasil diperbarui.'
                    : 'Data pengguna baru berhasil ditambahkan.'
            ];
            header("Location: pengguna.php");
            exit;
        } catch (mysqli_sql_exception $e) {
            $errors[] = 'Gagal menyimpan data pengguna. Pastikan email belum digunakan.';
        }
    }
}

$formAction = 'form_pengguna.php' . ($isEdit ? '?id=' . $editId : '');

renderAdminStart(
    $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna',
    'pengguna',
    $isEdit ? 'Perbarui data pengguna pada tabel pengguna' : 'Tambahkan data pengguna baru'
);
?>

<section class="simaset-panel">
    <div class="p-3 p-md-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-primary bg-opacity-10 text-primary p-2 rounded-3">
                <i class="bi <?= $isEdit ? 'bi-pencil-square' : 'bi-person-plus-fill' ?> fs-6"></i>
            </span>
            <div>
                <h2 class="h6 fw-bold mb-0"><?= $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna' ?></h2>
                <small class="text-muted">Tabel <code>pengguna</code></small>
            </div>
        </div>
        <a href="pengguna.php" class="btn btn-outline-secondary btn-sm px-3 py-2 text-nowrap">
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
                <label for="nama" class="form-label fw-semibold">Nama</label>
                <input type="text" class="form-control" id="nama" name="nama"
                    value="<?= htmlspecialchars($values['nama']) ?>"
                    placeholder="Masukkan nama lengkap" maxlength="100" required>
            </div>

            <div class="col-12">
                <label for="email" class="form-label fw-semibold">Email</label>
                <input type="email" class="form-control" id="email" name="email"
                    value="<?= htmlspecialchars($values['email']) ?>"
                    placeholder="contoh@email.com" maxlength="100" required>
            </div>

            <div class="col-12 d-flex flex-wrap gap-2 pt-2">
                <button type="submit" class="btn btn-primary px-3">
                    <i class="bi bi-save me-1"></i><?= $isEdit ? 'Simpan Perubahan' : 'Simpan' ?>
                </button>
                <a href="pengguna.php" class="btn btn-outline-secondary px-3">Batal</a>
            </div>
        </form>
    </div>
</section>

<?php
renderAdminEnd();
