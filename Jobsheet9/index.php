<?php
session_start();
require_once __DIR__ . '/includes/koneksi.php';

$page_title = "Beranda";

try {
    $totalBuku = (int) $pdo->query("SELECT COUNT(*) FROM buku")->fetchColumn();
    $totalAnggota = (int) $pdo->query("SELECT COUNT(*) FROM anggota")->fetchColumn();
} catch (PDOException $e) {
    die("Gagal mengambil ringkasan data dari database.");
}

include __DIR__ . '/includes/header.php';
?>

<section>
    <h2>Selamat Datang di Sistem Perpustakaan Mini</h2>
    <p>Aplikasi sederhana untuk mengelola data buku dan anggota perpustakaan.</p>
</section>

<section>
    <h2>Ringkasan</h2>

    <article>
        <h3>Total Buku</h3>
        <p><?php echo $totalBuku; ?></p>
    </article>

    <article>
        <h3>Total Anggota</h3>
        <p><?php echo $totalAnggota; ?></p>
    </article>

    <article>
        <h3>Sedang Dipinjam</h3>
        <p>0</p>
    </article>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>