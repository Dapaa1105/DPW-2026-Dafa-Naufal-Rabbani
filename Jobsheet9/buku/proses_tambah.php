<?php
session_start();
require_once __DIR__ . '/../includes/koneksi.php';

$judul = trim($_POST['judul'] ?? '');
$pengarang = trim($_POST['pengarang'] ?? '');
$tahun = trim($_POST['tahun'] ?? '');
$isbn = trim($_POST['isbn'] ?? '');
$stok = trim($_POST['stok'] ?? '');
$kategori = trim($_POST['kategori'] ?? '');

$errors = [];

if ($judul === '') {
    $errors[] = "Judul wajib diisi.";
}

if ($pengarang === '') {
    $errors[] = "Pengarang wajib diisi.";
}

if (!filter_var($tahun, FILTER_VALIDATE_INT) || $tahun < 1900 || $tahun > 2026) {
    $errors[] = "Tahun harus di antara 1900-2026.";
}

if (!filter_var($stok, FILTER_VALIDATE_INT) || $stok < 0) {
    $errors[] = "Stok tidak boleh negatif.";
}

if (!empty($errors)) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'pesan' => implode(' ', $errors)
    ];

    header('Location: tambah.php');
    exit;
}

try {
    $sql = "INSERT INTO buku (judul, pengarang, tahun, isbn, stok, kategori)
            VALUES (:judul, :pengarang, :tahun, :isbn, :stok, :kategori)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':judul' => $judul,
        ':pengarang' => $pengarang,
        ':tahun' => (int) $tahun,
        ':isbn' => $isbn,
        ':stok' => (int) $stok,
        ':kategori' => $kategori
    ]);

    $_SESSION['flash'] = [
        'type' => 'success',
        'pesan' => 'Buku berhasil ditambahkan.'
    ];

    header('Location: list.php');
    exit;

} catch (PDOException $e) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'pesan' => 'Gagal menambahkan buku ke database.'
    ];

    header('Location: tambah.php');
    exit;
}