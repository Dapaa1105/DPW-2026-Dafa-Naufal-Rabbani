<?php
session_start();
require_once __DIR__ . '/../includes/koneksi.php';

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'pesan' => 'ID anggota tidak valid.'
    ];

    header('Location: list.php');
    exit;
}

try {
    $stmt = $pdo->prepare("DELETE FROM anggota WHERE id = :id");
    $stmt->execute([':id' => $id]);

    $_SESSION['flash'] = [
        'type' => $stmt->rowCount() > 0 ? 'success' : 'error',
        'pesan' => $stmt->rowCount() > 0
            ? 'Anggota berhasil dihapus.'
            : 'Data anggota tidak ditemukan.'
    ];

} catch (PDOException $e) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'pesan' => 'Gagal menghapus anggota dari database.'
    ];
}

header('Location: list.php');
exit;