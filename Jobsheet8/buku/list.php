<?php
session_start();
require_once __DIR__ . '/../includes/koneksi.php';

$page_title = "Daftar Buku";

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

try {
    $stmt = $pdo->query("SELECT * FROM buku ORDER BY id DESC");
    $daftarBuku = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Gagal mengambil data buku dari database.");
}

include __DIR__ . '/../includes/header.php';
?>

<section>
    <h2>Daftar Buku</h2>

    <?php if ($flash): ?>
        <p class="flash flash-<?php echo htmlspecialchars($flash['type']); ?>">
            <?php echo htmlspecialchars($flash['pesan']); ?>
        </p>
    <?php endif; ?>

    <div class="search-box">
        <label for="search-input">Cari Judul Buku</label>
        <input type="text" id="search-input" placeholder="Ketik judul buku...">
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Pengarang</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($daftarBuku)): ?>
                    <tr>
                        <td colspan="5">
                            Belum ada data buku. Silakan tambah lewat menu "Tambah Buku".
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftarBuku as $buku): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($buku['judul']); ?></td>
                            <td><?php echo htmlspecialchars($buku['pengarang']); ?></td>
                            <td><?php echo htmlspecialchars($buku['tahun']); ?></td>
                            <td><?php echo htmlspecialchars($buku['stok']); ?></td>
                            <td class="aksi">
                                <a href="edit.php?id=<?php echo (int) $buku['id']; ?>" class="btn-edit">Edit</a>

                                <form method="post" action="proses_hapus.php"
                                    onsubmit="return confirm('Yakin ingin menghapus buku ini?');">
                                    <input type="hidden" name="id" value="<?php echo (int) $buku['id']; ?>">
                                    <button type="submit" class="btn-hapus">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>