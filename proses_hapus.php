<?php
session_start();
require_once "koneksi.php";

$table = $_GET['table'] ?? '';
$id = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : false;

$redirectMap = [
    'pengguna' => 'pengguna.php',
    'produk'   => 'produk.php',
];
$redirectUrl = $redirectMap[$table] ?? 'index.php';

if (!in_array($table, ['pengguna', 'produk'], true) || $id === false || $id <= 0) {
    $_SESSION['alert'] = [
        'icon' => 'error',
        'title' => 'Permintaan Tidak Valid',
        'text' => 'Parameter tabel atau ID tidak valid.'
    ];
    header("Location: " . $redirectUrl);
    exit;
}

if ($table === 'pengguna') {
    $stmt = $conn->prepare("DELETE FROM pengguna WHERE id_pengguna = ?");
} else {
    $stmt = $conn->prepare("DELETE FROM produk WHERE id_produk = ?");
}

$stmt->bind_param("i", $id);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    $_SESSION['alert'] = [
        'icon' => 'success',
        'title' => 'Terhapus!',
        'text' => 'Data berhasil dihapus dari database.'
    ];
} else {
    $_SESSION['alert'] = [
        'icon' => 'error',
        'title' => 'Gagal Menghapus',
        'text' => 'Data tidak ditemukan atau sudah terhapus.'
    ];
}

header("Location: " . $redirectUrl);
exit;