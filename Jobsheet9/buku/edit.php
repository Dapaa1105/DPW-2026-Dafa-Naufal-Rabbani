<?php
require_once __DIR__ . '/../includes/koneksi.php';

$page_title = "Edit Buku";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("ID buku tidak valid.");
}

$stmt = $pdo->prepare("SELECT * FROM buku WHERE id = :id");
$stmt->execute([':id' => $id]);
$buku = $stmt->fetch();

if (!$buku) {
    die("Data buku tidak ditemukan.");
}

include __DIR__ . '/../includes/header.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>

<section>
    <h2>Edit Buku</h2>

    <?php if ($flash): ?>
        <p class="flash flash-<?php echo htmlspecialchars($flash['type']); ?>">
            <?php echo htmlspecialchars($flash['pesan']); ?>
        </p>
    <?php endif; ?>

    <form id="form-tambah" method="post" action="proses_edit.php">
        <input type="hidden" name="id" value="<?php echo (int) $buku['id']; ?>">

        <p>
            <label for="judul">Judul</label><br>
            <input type="text" id="judul" name="judul" value="<?php echo htmlspecialchars($buku['judul']); ?>" required>
        </p>

        <p>
            <label for="pengarang">Pengarang</label><br>
            <input type="text" id="pengarang" name="pengarang"
                value="<?php echo htmlspecialchars($buku['pengarang']); ?>" required>
        </p>

        <p>
            <label for="tahun">Tahun Terbit</label><br>
            <input type="number" id="tahun" name="tahun" min="1900" max="2026"
                value="<?php echo htmlspecialchars($buku['tahun']); ?>" required>
        </p>

        <p>
            <label for="isbn">ISBN</label><br>
            <input type="text" id="isbn" name="isbn" value="<?php echo htmlspecialchars($buku['isbn'] ?? ''); ?>">
        </p>

        <p>
            <label for="stok">Stok</label><br>
            <input type="number" id="stok" name="stok" min="0" value="<?php echo htmlspecialchars($buku['stok']); ?>"
                required>
        </p>

        <p>
            <label for="kategori">Kategori</label><br>
            <select id="kategori" name="kategori">
                <?php
                $kategoriList = ['fiksi', 'non-fiksi', 'referensi'];
                foreach ($kategoriList as $kategori):
                    ?>
                    <option value="<?php echo $kategori; ?>" <?php echo ($buku['kategori'] === $kategori) ? 'selected' : ''; ?>>
                        <?php echo ucfirst($kategori); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
        <div class="form-actions">
            <button type="submit" class="btn-simpan">
                Simpan Perubahan
            </button>

            <a href="list.php" class="btn-batal">
                Batal
            </a>
        </div>
        </p>
    </form>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>