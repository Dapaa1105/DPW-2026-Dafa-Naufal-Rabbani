
<?php
session_start();
require_once __DIR__ . '/../includes/koneksi.php';

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

$judul = trim($_POST['judul'] ?? '');
$pengarang = trim($_POST['pengarang'] ?? '');
$tahun = trim($_POST['tahun'] ?? '');
$isbn = trim($_POST['isbn'] ?? '');
$stok = trim($_POST['stok'] ?? '');
$kategori = trim($_POST['kategori'] ?? '');

if (!$id || $id < 1 || $judul === '' || $pengarang === ''
    || !filter_var($tahun, FILTER_VALIDATE_INT)
    || $tahun < 1900 || $tahun > 2026
    || !filter_var($stok, FILTER_VALIDATE_INT) || $stok < 0) {

    $_SESSION['flash'] = [
        'type' => 'error',
        'pesan' => 'Data buku tidak valid.'
    ];

    header('Location: list.php');
    exit;
}

try {
    $sql = "UPDATE buku
            SET judul = :judul,
                pengarang = :pengarang,
                tahun = :tahun,
                isbn = :isbn,
                stok = :stok,
                kategori = :kategori
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':judul' => $judul,
        ':pengarang' => $pengarang,
        ':tahun' => (int) $tahun,
        ':isbn' => $isbn,
        ':stok' => (int) $stok,
        ':kategori' => $kategori,
        ':id' => $id
    ]);

    $_SESSION['flash'] = [
        'type' => 'success',
        'pesan' => 'Data buku berhasil diperbarui.'
    ];

} catch (PDOException $e) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'pesan' => 'Gagal memperbarui data buku.'
    ];
}

header('Location: list.php');
exit;
