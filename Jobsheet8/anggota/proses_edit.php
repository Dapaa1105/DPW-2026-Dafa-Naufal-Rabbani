
<?php
session_start();
require_once __DIR__ . '/../includes/koneksi.php';

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

$nama = trim($_POST['nama'] ?? '');
$noAnggota = trim($_POST['no_anggota'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$noHp = trim($_POST['no_hp'] ?? '');

if (!$id || $id < 1 || $nama === '' || $noAnggota === '') {
    $_SESSION['flash'] = [
        'type' => 'error',
        'pesan' => 'Data anggota tidak valid.'
    ];

    header('Location: list.php');
    exit;
}

try {
    $sql = "UPDATE anggota
            SET nama = :nama,
                no_anggota = :no_anggota,
                alamat = :alamat,
                no_hp = :no_hp
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nama' => $nama,
        ':no_anggota' => $noAnggota,
        ':alamat' => $alamat,
        ':no_hp' => $noHp,
        ':id' => $id
    ]);

    $_SESSION['flash'] = [
        'type' => 'success',
        'pesan' => 'Data anggota berhasil diperbarui.'
    ];

} catch (PDOException $e) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'pesan' => 'Gagal memperbarui data anggota. Pastikan nomor anggota belum digunakan oleh anggota lain.'
    ];
}

header('Location: list.php');
exit;
