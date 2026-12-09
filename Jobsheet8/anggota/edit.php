<?php
require_once __DIR__ . '/../includes/koneksi.php';

$page_title = "Edit Anggota";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("ID anggota tidak valid.");
}

$stmt = $pdo->prepare("SELECT * FROM anggota WHERE id = :id");
$stmt->execute([':id' => $id]);
$anggota = $stmt->fetch();

if (!$anggota) {
    die("Data anggota tidak ditemukan.");
}

include __DIR__ . '/../includes/header.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>

<section>
    <h2>Edit Anggota</h2>

    <?php if ($flash): ?>
        <p class="flash flash-<?php echo htmlspecialchars($flash['type']); ?>">
            <?php echo htmlspecialchars($flash['pesan']); ?>
        </p>
    <?php endif; ?>

    <form id="form-tambah" method="post" action="proses_edit.php">
        <input type="hidden" name="id" value="<?php echo (int) $anggota['id']; ?>">

        <p>
            <label for="nama">Nama</label><br>
            <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($anggota['nama']); ?>" required>
        </p>

        <p>
            <label for="no_anggota">No. Anggota</label><br>
            <input type="text" id="no_anggota" name="no_anggota"
                value="<?php echo htmlspecialchars($anggota['no_anggota']); ?>" required>
        </p>

        <p>
            <label for="alamat">Alamat</label><br>
            <input type="text" id="alamat" name="alamat"
                value="<?php echo htmlspecialchars($anggota['alamat'] ?? ''); ?>">
        </p>

        <p>
            <label for="no_hp">No. HP</label><br>
            <input type="text" id="no_hp" name="no_hp" value="<?php echo htmlspecialchars($anggota['no_hp'] ?? ''); ?>">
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